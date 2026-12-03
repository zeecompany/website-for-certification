@extends('layouts.public')

@section('title', 'Checkout — '.$siteName)

@section('content')
<section class="section" style="padding-top:80px">
    <div class="container" style="max-width:640px">
        @if($payment->isPaid())
            <div class="card card-pad text-center">
                <div class="verify-seal ok" style="margin-bottom:16px"><svg class="icon"><use href="#i-check-circle"/></svg></div>
                <h1 style="font-size:1.5rem">Payment confirmed 🎉</h1>
                <p class="text-muted">
                    Invoice <span class="mono">{{ $payment->invoice_number }}</span> is paid.
                    Your access to <strong style="color:var(--text)">{{ $payment->course?->title }}</strong> is active.
                </p>
                <div class="flex justify-center gap-3 mt-6 flex-wrap">
                    @if($payment->course)
                        <a href="{{ route('student.learning.show', $payment->course) }}" class="btn btn-primary btn-lg">
                            <svg class="icon"><use href="#i-play"/></svg> Start learning
                        </a>
                    @endif
                    <a href="{{ route('student.dashboard') }}" class="btn btn-secondary btn-lg">Go to dashboard</a>
                </div>
            </div>
        @elseif($payment->status === 'pending')
            <div class="card card-pad text-center">
                <div class="verify-seal" style="margin-bottom:16px;background:var(--warning-50);border-color:rgba(245,158,11,.4);color:var(--warning-600)">
                    <svg class="icon"><use href="#i-clock"/></svg>
                </div>
                <h1 style="font-size:1.5rem">Payment is being verified</h1>
                <p class="text-muted">
                    We could not confirm payment for invoice <span class="mono">{{ $payment->invoice_number }}</span> yet.
                    If you completed a card payment, confirmation usually arrives within a few minutes via the
                    payment provider. If you chose bank transfer, use the “I have sent the payment” button on the
                    instructions page.
                </p>
                <div class="flex justify-center gap-3 mt-6 flex-wrap">
                    <a href="{{ route('checkout.manual', $payment) }}" class="btn btn-primary">Payment instructions</a>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">Go to dashboard</a>
                </div>
            </div>
        @else
            <div class="card card-pad text-center">
                <div class="verify-seal bad" style="margin-bottom:16px"><svg class="icon"><use href="#i-x-circle"/></svg></div>
                <h1 style="font-size:1.5rem">This payment is {{ $payment->status }}</h1>
                <p class="text-muted">Invoice <span class="mono">{{ $payment->invoice_number }}</span> was not completed. No access was granted.</p>
                <a href="{{ route('courses.show', $payment->course?->slug) }}" class="btn btn-primary mt-4">Back to the course</a>
            </div>
        @endif
    </div>
</section>
@endsection