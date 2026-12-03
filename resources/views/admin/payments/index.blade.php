@extends('layouts.app')

@section('title', 'Payments ledger')

@section('content')
<div class="page-head">
    <div>
        <h1>Payments ledger</h1>
        <p class="page-sub">Confirm manual bank transfers, refund paid orders, export the filtered ledger. Stripe payments arrive webhook-confirmed.</p>
    </div>
    <a href="{{ route('admin.payments.export', request()->only('status')) }}" class="btn btn-secondary"><svg class="icon"><use href="#i-download"/></svg> Export CSV</a>
</div>

<div class="grid grid-2 gap-4 mb-6" style="max-width:640px">
    <x-stat-card label="Confirmed (filtered)" :value="money($totals['paid'])" icon="check-circle" tone="success"/>
    <x-stat-card label="Pending (filtered)" :value="money($totals['pending'])" icon="clock" tone="warning"/>
</div>

<div class="card mb-6">
    <form method="GET" action="{{ route('admin.payments.index') }}" class="table-toolbar" style="margin:16px">
        <input class="input" name="q" value="{{ request('q') }}" placeholder="Invoice, payer name or email…" style="max-width:280px">
        <select class="select" name="status" style="max-width:160px">
            <option value="">All statuses</option>
            @foreach(['pending', 'paid', 'failed', 'refunded'] as $value)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ ucfirst($value) }}</option>
            @endforeach
        </select>
        <select class="select" name="method" style="max-width:160px">
            <option value="">All methods</option>
            <option value="stripe" @selected(request('method') === 'stripe')>Stripe</option>
            <option value="manual" @selected(request('method') === 'manual')>Bank transfer</option>
        </select>
        <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-filter"/></svg> Filter</button>
        @if(request()->hasAny(['q', 'status', 'method']))
            <a class="btn btn-ghost" href="{{ route('admin.payments.index') }}">Reset</a>
        @endif
    </form>
</div>

<div class="table-wrap card">
    <table class="table">
        <thead>
            <tr>
                <th>Invoice</th><th>Payer</th><th>Course</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th><th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td class="mono text-xs">{{ $payment->invoice_number }}</td>
                    <td>
                        <div class="cell-title">{{ $payment->payer_name ?: '—' }}</div>
                        <div class="cell-sub">{{ $payment->payer_email }}</div>
                    </td>
                    <td><span class="truncate" style="display:block;max-width:200px">{{ $payment->course?->title ?? '—' }}</span></td>
                    <td class="fw-7">{{ money($payment->amount, $payment->currency) }}</td>
                    <td><span class="badge">{{ $payment->method === 'stripe' ? 'Stripe' : 'Bank' }}</span></td>
                    <td><x-status-badge :status="$payment->status"/></td>
                    <td class="text-xs text-muted">{{ ($payment->paid_at ?? $payment->created_at)->format('M j, Y') }}</td>
                    <td class="text-right">
                        <div class="btn-group" style="justify-content:flex-end">
                            @if($payment->status === 'pending' && $payment->method === 'manual')
                                <button class="btn btn-success btn-sm" data-modal="#confirmPay{{ $payment->id }}">
                                    <svg class="icon icon-sm"><use href="#i-check"/></svg> Confirm
                                </button>

                                <dialog class="modal" id="confirmPay{{ $payment->id }}">
                                    <form method="POST" action="{{ route('admin.payments.confirm', $payment) }}">
                                        @csrf
                                        <div class="modal-card">
                                            <div class="modal-head">
                                                <h3>Confirm payment</h3>
                                                <button type="button" class="icon-btn" data-modal-close><svg class="icon"><use href="#i-x"/></svg></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-sm text-muted">
                                                    Confirm <strong>{{ money($payment->amount, $payment->currency) }}</strong>
                                                    ({{ $payment->invoice_number }}) from <strong>{{ $payment->payer_name ?: $payment->payer_email }}</strong>?
                                                    This grants course access immediately and notifies the payer.
                                                </p>
                                                <div class="form-group mt-3">
                                                    <label class="label" for="confirm-note-{{ $payment->id }}">Note <span class="text-muted text-xs">(optional — e.g. bank reference)</span></label>
                                                    <input class="input" id="confirm-note-{{ $payment->id }}" name="note" maxlength="500" placeholder="e.g. Transfer ref 88213 received 3 Dec">
                                                </div>
                                            </div>
                                            <div class="modal-foot">
                                                <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                                                <button class="btn btn-success" type="submit"><svg class="icon"><use href="#i-check"/></svg> Confirm &amp; grant access</button>
                                            </div>
                                        </div>
                                    </form>
                                </dialog>
                            @endif

                            @if($payment->status === 'paid')
                                <button class="btn btn-danger btn-sm" data-modal="#refundPay{{ $payment->id }}">Refund</button>

                                <dialog class="modal" id="refundPay{{ $payment->id }}">
                                    <form method="POST" action="{{ route('admin.payments.refund', $payment) }}">
                                        @csrf
                                        <div class="modal-card">
                                            <div class="modal-head">
                                                <h3>Refund payment</h3>
                                                <button type="button" class="icon-btn" data-modal-close><svg class="icon"><use href="#i-x"/></svg></button>
                                            </div>
                                            <div class="modal-body">
                            <div class="alert alert-warning" style="margin-bottom:14px">
                                <svg class="icon"><use href="#i-alert"/></svg>
                                <span>This refunds {{ money($payment->amount, $payment->currency) }}, marks the enrollment as refunded, notifies the payer by in-app alert and email, and is audit-logged. Already-issued certificates are not changed — revoke them separately from the certificate registry if needed.</span>
                            </div>
                                                <div class="form-group">
                                                    <label class="label" for="refund-reason-{{ $payment->id }}">Reason <span class="req">*</span></label>
                                                    <textarea class="textarea" id="refund-reason-{{ $payment->id }}" name="reason" rows="3" maxlength="500" required
                                                              placeholder="Required for the audit trail — e.g. duplicate payment, course withdrawn…"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-foot">
                                                <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                                                <button class="btn btn-danger" type="submit"><svg class="icon"><use href="#i-rotate-ccw"/></svg> Refund {{ money($payment->amount, $payment->currency) }}</button>
                                            </div>
                                        </div>
                                    </form>
                                </dialog>
                            @endif

                            @if($payment->transaction_id)
                                <span class="hint mono" style="align-self:center" title="Gateway transaction">{{ Str::limit($payment->transaction_id, 14) }}</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted" style="padding:40px">No payments match your filters.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $payments->links() }}
</div>
@endsection