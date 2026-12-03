@extends('layouts.app')

@section('title', 'Earnings')

@section('content')
<div class="page-head">
    <div>
        <h1>Earnings</h1>
        <p class="page-sub">Real payment records only — figures update when an administrator confirms a payment.</p>
    </div>
    @if($payments->total() > 0)
        <a href="{{ route('instructor.earnings.export') }}" class="btn btn-secondary"><svg class="icon"><use href="#i-download"/></svg> Export CSV</a>
    @endif
</div>

<div class="grid grid-4 gap-4 mb-8">
    <x-stat-card label="Confirmed revenue" :value="money($totals['paid'])" icon="trending-up" tone="success" hint="Paid payments"/>
    <x-stat-card label="Pending confirmation" :value="money($totals['pending'])" icon="clock" tone="warning" hint="Manual payments awaiting admin"/>
    <x-stat-card label="Refunded" :value="money($totals['refunded'])" icon="rotate-ccw" tone="danger"/>
    <x-stat-card label="Payment records" :value="number_format($payments->total())" icon="credit-card" tone="info"/>
</div>

<div class="tabs">
    <a class="tab {{ !request('status') ? 'active' : '' }}" href="{{ route('instructor.earnings.index') }}">All</a>
    @foreach(['paid' => 'Paid', 'pending' => 'Pending', 'refunded' => 'Refunded', 'failed' => 'Failed'] as $value => $label)
        <a class="tab {{ request('status') === $value ? 'active' : '' }}" href="{{ route('instructor.earnings.index', ['status' => $value]) }}">{{ $label }}</a>
    @endforeach
</div>

<div class="table-wrap card">
    <table class="table">
        <thead>
            <tr>
                <th>Invoice</th><th>Course</th><th>Payer</th><th>Method</th><th>Amount</th><th>Status</th><th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td class="mono text-xs">{{ $payment->invoice_number }}</td>
                    <td><span class="truncate" style="display:block;max-width:220px">{{ $payment->course->title }}</span></td>
                    <td>{{ $payment->payer_name ?: ($payment->user?->name ?? '—') }}</td>
                    <td><span class="badge">{{ strtoupper($payment->method) }}</span></td>
                    <td class="fw-7">{{ money($payment->amount) }}</td>
                    <td><x-status-badge :status="$payment->status"/></td>
                    <td>{{ ($payment->paid_at ?? $payment->created_at)->format('M j, Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted" style="padding:40px">No payments match this filter yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $payments->links() }}
</div>

<div class="alert alert-info mt-6">
    <svg class="icon"><use href="#i-info"/></svg>
    <span>Card payments via Stripe are confirmed automatically after signature-verified webhook delivery. Bank-transfer payments stay <strong>pending</strong> until the platform team confirms receipt.</span>
</div>
@endsection