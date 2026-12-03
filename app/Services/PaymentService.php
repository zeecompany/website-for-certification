<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Payment;
use App\Models\User;
use App\Support\Notifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentService
{
    public function __construct(
        private readonly EnrollmentService $enrollments,
        private readonly AuditService $audit,
    ) {
    }

    public function isStripeEnabled(): bool
    {
        return filled(config('services.stripe.secret'));
    }

    /**
     * Create a pending payment for a course.
     *
     * SECURITY: amount and currency are always read from the course
     * record on the server — never from the HTTP request (the legacy
     * StripePaymentController trusted a client-supplied courseAmount,
     * which allowed price tampering).
     */
    public function initiate(User $user, Course $course): Payment
    {
        return Payment::create([
            'invoice_number' => Payment::nextInvoiceNumber(),
            'user_id' => $user->id,
            'course_id' => $course->id,
            'payer_name' => $user->name,
            'payer_email' => $user->email,
            'amount' => $course->price,
            'currency' => setting('currency', config('wazifiq.currency')),
            'method' => $this->isStripeEnabled() ? Payment::METHOD_STRIPE : Payment::METHOD_MANUAL,
            'status' => Payment::STATUS_PENDING,
        ]);
    }

    /**
     * Create a Stripe Checkout session and return its URL, or null when
     * Stripe is not configured (the caller then falls back to the manual
     * bank-transfer flow).
     */
    public function createCheckoutUrl(Payment $payment): ?string
    {
        if (! $this->isStripeEnabled()) {
            return null;
        }

        $course = $payment->course;

        $client = new \Stripe\StripeClient(config('services.stripe.secret'));

        $session = $client->checkout->sessions->create([
            'mode' => 'payment',
            'client_reference_id' => (string) $payment->id,
            'customer_email' => $payment->payer_email,
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => strtolower($payment->currency),
                    'unit_amount' => (int) round((float) $payment->amount * 100),
                    'product_data' => [
                        'name' => $course?->title ?? 'Wazifiq course',
                        'description' => 'Course enrollment — '.$payment->invoice_number,
                    ],
                ],
            ]],
            'success_url' => route('checkout.success', ['payment' => $payment->id]).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel', ['payment' => $payment->id]),
            'metadata' => ['payment_id' => (string) $payment->id],
        ]);

        $payment->update(['transaction_id' => $session->id]);

        return $session->url;
    }

    /**
     * Handle a verified Stripe webhook event. Idempotent: replayed
     * events for an already-paid payment are ignored.
     */
    public function handleStripeEvent(object $event): void
    {
        $type = $event->type ?? '';

        if ($type !== 'checkout.session.completed') {
            return;
        }

        $session = $event->data->object;
        $paymentId = $session->metadata->payment_id ?? $session->client_reference_id;

        if (! $paymentId) {
            Log::warning('Wazifiq: Stripe event without payment reference.', ['event' => $type]);

            return;
        }

        $payment = Payment::find($paymentId);

        if ($payment === null || $payment->isPaid()) {
            return;
        }

        // Sanity-check the paid amount against the stored (server-side)
        // amount before granting access.
        $paidAmount = round(((int) $session->amount_total) / 100, 2);
        if (abs($paidAmount - (float) $payment->amount) > 0.01) {
            Log::warning('Wazifiq: Stripe amount mismatch — payment not confirmed.', [
                'payment_id' => $payment->id,
                'expected' => $payment->amount,
                'received' => $paidAmount,
            ]);

            return;
        }

        DB::transaction(function () use ($payment, $session) {
            $payment->update([
                'status' => Payment::STATUS_PAID,
                'paid_at' => now(),
                'transaction_id' => $session->id,
            ]);

            $this->grantAccess($payment, 'Stripe checkout');
        });
    }

    /**
     * Administrator records a manual (bank transfer) payment as paid.
     * Audited, notifies the payer and grants access.
     */
    public function recordManual(Payment $payment, User $admin, ?string $note = null): void
    {
        DB::transaction(function () use ($payment, $admin, $note) {
            $old = $payment->only(['status']);

            $payment->update([
                'status' => Payment::STATUS_PAID,
                'paid_at' => now(),
                'recorded_by' => $admin->id,
                'notes' => $note !== null && $note !== '' ? $note : $payment->notes,
            ]);

            $this->audit->log(
                'payment.recorded',
                "Manual payment {$payment->invoice_number} ({$payment->invoice_number}) marked paid by administrator.",
                $payment,
                $old,
                $payment->only(['status', 'recorded_by']),
            );

            $this->grantAccess($payment, 'manual confirmation');
        });
    }

    /**
     * Administrator marks a payment refunded; enrollment access is
     * revoked (status refunded) and the payer notified. Audited.
     */
    public function markRefunded(Payment $payment, User $admin, string $reason): void
    {
        DB::transaction(function () use ($payment, $admin, $reason) {
            $old = $payment->only(['status']);

            $payment->update([
                'status' => Payment::STATUS_REFUNDED,
                'notes' => trim(($payment->notes ?? '')."\nRefund reason: ".$reason),
            ]);

            $enrollment = $payment->course_id !== null && $payment->user_id !== null
                ? \App\Models\Enrollment::where('course_id', $payment->course_id)
                    ->where('user_id', $payment->user_id)
                    ->first()
                : null;

            if ($enrollment !== null) {
                $enrollment->update(['status' => \App\Models\Enrollment::STATUS_REFUNDED]);
            }

            $this->audit->log(
                'payment.refunded',
                "Payment {$payment->invoice_number} refunded: {$reason}",
                $payment,
                $old,
                $payment->only(['status']),
            );

            Notifier::push(
                $payment->user_id ?? $admin->id,
                'payment-refunded',
                'Payment refunded',
                "Your payment {$payment->invoice_number} was refunded. Reason: {$reason}",
            );

            if ($payment->user_id !== null) {
                Mail::to($payment->payer_email)->send(new \App\Mail\PaymentRefundedMail($payment, $reason));
            }
        });
    }

    /** Grant course access when a payment becomes paid (idempotent). */
    private function grantAccess(Payment $payment, string $via): void
    {
        if ($payment->course_id === null || $payment->user_id === null) {
            return;
        }

        $user = User::find($payment->user_id);
        $course = Course::find($payment->course_id);

        if ($user === null || $course === null) {
            return;
        }

        $this->enrollments->enroll($user, $course);

        Notifier::push(
            $user,
            'payment-confirmed',
            'Payment confirmed',
            "Payment {$payment->invoice_number} confirmed via {$via}. Your access to “{$course->title}” is active.",
            route('student.learning.show', $course),
        );

        Mail::to($payment->payer_email)->send(new \App\Mail\PaymentConfirmedMail($payment));
    }
}