@extends('layouts.public')

@section('title', 'Complete your payment — '.$siteName)

@section('content')
<section class="section" style="padding-top:56px">
    <div class="container" style="max-width:960px">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Home</a><span class="sep">/</span>
            <a href="{{ route('courses.show', $payment->course?->slug) }}">{{ $payment->course?->title ?? 'Course' }}</a><span class="sep">/</span>
            <span class="current">Payment</span>
        </nav>

        <div class="checkout-grid">
            <div class="card card-pad">
                <h1 style="font-size:1.4rem">Bank transfer instructions</h1>
                <p class="text-muted text-sm">
                    Online card payments are not enabled on this platform yet. Transfer the exact amount below,
                    then tell us you have sent it — an administrator will verify the transfer and activate your
                    access. You will receive an email confirmation.
                </p>

                <div class="bank-box mt-4">
                    @if(setting('bank_name') || setting('bank_account'))
                        <div class="mb-3">
                            <div class="k">Bank</div>
                            <div class="v" style="font-family:var(--font-body)">{{ setting('bank_name', '—') }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="k">Account / IBAN</div>
                            <div class="v">{{ setting('bank_account', '—') }}</div>
                        </div>
                    @else
                        <div class="alert alert-warning" style="margin-bottom:14px">
                            <svg class="icon"><use href="#i-alert"/></svg>
                            <span>Bank details have not been configured yet. Our team has been notified and will email you the transfer instructions shortly.</span>
                        </div>
                    @endif
                    <div class="mb-3">
                        <div class="k">Reference (mandatory — put it in the transfer description)</div>
                        <div class="v">{{ $payment->invoice_number }}</div>
                    </div>
                    <div>
                        <div class="k">Amount</div>
                        <div class="v">{{ $payment->currency }} {{ number_format((float) $payment->amount, 2) }}</div>
                    </div>
                </div>

                @if(setting('payment_instructions'))
                    <p class="hint mt-4">{{ setting('payment_instructions') }}</p>
                @endif

                <form method="POST" action="{{ route('checkout.manual.notice', $payment) }}" class="mt-6">
                    @csrf
                    <button class="btn btn-primary btn-lg" type="submit" data-confirm="Confirm that you have sent the transfer for {{ $payment->invoice_number }}?">
                        <svg class="icon"><use href="#i-check"/></svg> I have sent the payment
                    </button>
                </form>
                <p class="hint">
                    <svg class="icon icon-sm"><use href="#i-shield"/></svg>
                    Clicking this does not mark anything as paid — it alerts our finance team to verify your transfer.
                    Access is granted only after verification.
                </p>
            </div>

            <div class="card card-pad" style="position:sticky;top:88px">
                <h3 style="font-size:1.05rem">Order summary</h3>
                <div class="divider" style="margin:14px 0"></div>
                <div class="summary-row"><span>Course</span><span class="text-right fw-6" style="color:var(--text);max-width:60%">{{ $payment->course?->title ?? '—' }}</span></div>
                <div class="summary-row"><span>Invoice</span><span class="mono">{{ $payment->invoice_number }}</span></div>
                <div class="summary-row"><span>Payer</span><span>{{ $payment->payer_name }}</span></div>
                <div class="summary-row total"><span>Total</span><span>{{ $payment->currency }} {{ number_format((float) $payment->amount, 2) }}</span></div>
                <div class="mt-4">
                    <x-status-badge :status="$payment->status"/>
                </div>
                <p class="hint mt-3">Status stays <strong>pending</strong> until an administrator verifies your transfer.</p>
            </div>
        </div>
    </div>
</section>
@endsection