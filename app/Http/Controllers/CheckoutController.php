<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Payment;
use App\Services\EnrollmentService;
use App\Services\PaymentService;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly PaymentService $payments,
        private readonly EnrollmentService $enrollments,
    ) {
    }

    /**
     * Start checkout for a course.
     *
     *  - free course        → enrolled immediately;
     *  - Stripe configured  → pending payment + redirect to Stripe Checkout;
     *  - Stripe absent      → pending payment + manual (bank transfer)
     *                         instructions; an admin confirms the transfer.
     *
     * The amount is always taken from the course record server-side.
     */
    public function start(Request $request, Course $course): RedirectResponse|\Illuminate\Http\Response
    {
        abort_unless($course->isPublished(), 404);

        $user = $request->user();

        if ($this->alreadyEnrolled($user, $course)) {
            return redirect()->route('student.learning.show', $course)->with('info', 'You are already enrolled in this course.');
        }

        if ($course->isFree()) {
            $this->enrollments->enroll($user, $course);

            return redirect()
                ->route('student.learning.show', $course)
                ->with('success', 'You are enrolled! Start learning any time.');
        }

        $payment = $this->payments->initiate($user, $course);

        $checkoutUrl = $this->payments->createCheckoutUrl($payment);

        if ($checkoutUrl !== null) {
            return redirect()->away($checkoutUrl);
        }

        return redirect()->route('checkout.manual', $payment);
    }

    /**
     * Manual payment information page (bank transfer details from
     * platform settings) with an "I have sent the payment" action.
     */
    public function manual(Request $request, Payment $payment): View|RedirectResponse
    {
        $this->authorizePaymentOwner($request, $payment);

        abort_unless($payment->status === Payment::STATUS_PENDING, 404);

        return view('public.checkout.manual', compact('payment'));
    }

    /**
     * The payer declares a bank transfer was sent. This does NOT mark
     * anything paid — it records the intent, notifies administrators and
     * leaves the payment pending until an admin verifies and confirms it.
     */
    public function manualNotice(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizePaymentOwner($request, $payment);

        abort_unless($payment->status === Payment::STATUS_PENDING, 404);

        $payment->update([
            'method' => Payment::METHOD_MANUAL,
            'notes' => trim(($payment->notes ?? '')."\n[".$request->user()->name.' ('.$request->ip().')] declared transfer sent at '.now()),
        ]);

        foreach (\App\Models\User::where('role', \App\Models\User::ROLE_ADMIN)->get() as $admin) {
            Notifier::push(
                $admin,
                'payment-notice',
                'Manual payment declared',
                "{$payment->payer_name} declared a transfer for {$payment->invoice_number} ({$payment->currency} ".number_format((float) $payment->amount, 2)."). Verify and confirm it.",
                route('admin.payments.index', ['status' => Payment::STATUS_PENDING]),
            );
        }

        return back()->with('success', 'Thanks — our team will verify your transfer and activate your access. You will receive an email confirmation.');
    }

    /**
     * Return URL after Stripe Checkout. When Stripe is configured, the
     * session is re-verified server-side before anything is shown; the
     * authoritative confirmation still comes from the webhook.
     */
    public function success(Request $request, Payment $payment): View|RedirectResponse
    {
        $this->authorizePaymentOwner($request, $payment);

        if (! $payment->isPaid() && $payment->method === Payment::METHOD_STRIPE && filled($payment->transaction_id) && $this->payments->isStripeEnabled()) {
            try {
                $client = new \Stripe\StripeClient(config('services.stripe.secret'));
                $session = $client->checkout->sessions->retrieve($payment->transaction_id);

                if (($session->payment_status ?? null) === 'paid') {
                    $this->payments->handleStripeEvent((object) [
                        'type' => 'checkout.session.completed',
                        'data' => (object) ['object' => $session],
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('Wazifiq: could not re-verify Stripe session.', ['error' => $e->getMessage()]);
            }
        }

        $payment->refresh();

        return view('public.checkout.success', compact('payment'));
    }

    public function cancel(Payment $payment): RedirectResponse
    {
        $this->authorizePaymentOwner(request(), $payment);

        return redirect()
            ->route('courses.show', $payment->course?->slug)
            ->with('info', 'Checkout cancelled — no payment was taken.');
    }

    private function alreadyEnrolled($user, Course $course): bool
    {
        return $course->enrollments()->where('user_id', $user->id)->exists();
    }

    private function authorizePaymentOwner(Request $request, Payment $payment): void
    {
        $user = $request->user();

        abort_unless(
            $user !== null && ($user->id === $payment->user_id || $user->isAdmin()),
            403,
        );
    }
}