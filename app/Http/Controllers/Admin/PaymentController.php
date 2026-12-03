<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\AuditService;
use App\Services\PaymentService;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PermissionService $permissions,
        private readonly PaymentService $payments,
        private readonly AuditService $audit,
    ) {
    }

    /** Payment ledger: filters, search, totals, CSV export. */
    public function index(Request $request): View
    {
        abort_unless($this->permissions->canUser($request->user(), 'payment.view.any'), 403);

        $query = Payment::with(['course', 'user'])->latest();

        if ($request->filled('status') && in_array($request->query('status'), ['pending', 'paid', 'failed', 'refunded'], true)) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('method') && in_array($request->query('method'), ['stripe', 'manual'], true)) {
            $query->where('method', $request->query('method'));
        }

        if ($request->filled('q')) {
            $like = '%'.$request->query('q').'%';
            $query->where(fn ($q) => $q->where('invoice_number', 'like', $like)
                ->orWhere('payer_email', 'like', $like)
                ->orWhere('payer_name', 'like', $like));
        }

        $payments = $query->paginate(15)->withQueryString();

        $totals = [
            'paid' => (float) (clone $query)->where('status', Payment::STATUS_PAID)->sum('amount'),
            'pending' => (float) (clone $query)->where('status', Payment::STATUS_PENDING)->sum('amount'),
        ];

        return view('admin.payments.index', compact('payments', 'totals'));
    }

    /**
     * Confirm a manual (bank transfer) payment. Runs through
     * PaymentService: audited, payer notified, enrollment granted.
     */
    public function confirm(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'payment.record'), 403);

        abort_unless($payment->status === Payment::STATUS_PENDING, 404, 'Only pending payments can be confirmed.');

        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $this->payments->recordManual($payment, $request->user(), $data['note'] ?? null);

        return back()->with('success', "Payment {$payment->invoice_number} confirmed and access granted.");
    }

    /** Refund a paid payment (mandatory reason; audited). */
    public function refund(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'payment.refund'), 403);

        abort_unless($payment->status === Payment::STATUS_PAID, 404, 'Only paid payments can be refunded.');

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'reason.required' => 'A refund reason is required for the audit trail.',
        ]);

        $this->payments->markRefunded($payment, $request->user(), $data['reason']);

        return back()->with('success', 'Payment refunded and access revoked.');
    }

    /** CSV export of the currently filtered ledger. */
    public function export(Request $request)
    {
        abort_unless($this->permissions->canUser($request->user(), 'payment.view.any'), 403);

        $query = Payment::query();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $payments = $query->with('course')->latest()->get();

        $callback = function () use ($payments) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Invoice', 'Date', 'Payer', 'Email', 'Course', 'Amount', 'Currency', 'Method', 'Status', 'Paid at', 'Transaction']);

            foreach ($payments as $p) {
                fputcsv($out, [
                    $p->invoice_number,
                    (string) $p->created_at,
                    $p->payer_name,
                    $p->payer_email,
                    $p->course?->title,
                    $p->amount,
                    $p->currency,
                    $p->method,
                    $p->status,
                    (string) $p->paid_at,
                    (string) $p->transaction_id,
                ]);
            }

            fclose($out);
        };

        return Response::streamDownload($callback, 'wazifiq-payments-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}