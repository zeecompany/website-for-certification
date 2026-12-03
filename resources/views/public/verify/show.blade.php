@extends('layouts.public')

@section('title', 'Verification result — '.$certificate->certificate_number)

@section('content')
@php
    $active = $certificate->isActive();
@endphp

<section class="section" style="padding-top:64px">
    <div class="container">
        <div class="verify-result">
            <div class="text-center mb-8">
                <div class="verify-seal {{ $active ? 'ok' : 'bad' }}">
                    <svg class="icon"><use href="#i-{{ $active ? 'check-circle' : 'slash' }}"/></svg>
                </div>
                <h1 style="font-size:1.7rem;margin-bottom:6px">
                    {{ $active ? 'Certificate verified' : 'Certificate revoked' }}
                </h1>
                <p class="text-muted" style="margin:0 auto;max-width:520px">
                    @if($active)
                        This is to certify that the credential below was issued by {{ $siteName }} and is
                        <strong style="color:var(--success-600)">active and in good standing</strong>.
                    @else
                        This certificate was <strong style="color:var(--danger-600)">revoked</strong> by the issuing
                        platform and should not be accepted as evidence of certification.
                    @endif
                </p>
            </div>

            <div class="card card-pad">
                <div class="grid gap-8" style="grid-template-columns:1fr auto;align-items:start">
                    <div>
                        <div class="verify-detail-row">
                            <span class="k">Holder</span>
                            <span class="v">{{ $certificate->user->name }}</span>
                        </div>
                        <div class="verify-detail-row">
                            <span class="k">Course</span>
                            <span class="v">{{ $certificate->course->title }}</span>
                        </div>
                        <div class="verify-detail-row">
                            <span class="k">Certificate number</span>
                            <span class="v mono">{{ $certificate->certificate_number }}</span>
                        </div>
                        <div class="verify-detail-row">
                            <span class="k">Issued on</span>
                            <span class="v">{{ $certificate->issued_at?->format('F j, Y') ?? '—' }}</span>
                        </div>
                        @if($certificate->examAttempt)
                            <div class="verify-detail-row">
                                <span class="k">Exam result</span>
                                <span class="v">{{ number_format((float) $certificate->examAttempt->percent, 1) }}% (passed)</span>
                            </div>
                        @endif
                        <div class="verify-detail-row">
                            <span class="k">Status</span>
                            <span class="v"><x-status-badge :status="$certificate->status"/></span>
                        </div>
                        @if(!$active && $certificate->revoked_reason)
                            <div class="verify-detail-row">
                                <span class="k">Revocation reason</span>
                                <span class="v" style="color:var(--danger-600)">{{ $certificate->revoked_reason }}</span>
                            </div>
                        @endif
                        <div class="verify-detail-row">
                            <span class="k">Verification code</span>
                            <span class="v mono" style="font-size:.78rem;word-break:break-all">{{ $certificate->uuid }}</span>
                        </div>
                    </div>

                    <div class="text-center" style="min-width:150px">
                        <img src="{{ route('verify.qr', $certificate) }}" alt="QR code for certificate {{ $certificate->certificate_number }}"
                             style="width:132px;height:132px;border-radius:8px;border:1px solid var(--border)">
                        <div class="text-xs text-faint mt-2 mono">scan to re-verify</div>
                        <button class="btn btn-ghost btn-sm mt-2" data-copy="{{ url('/verify/'.$certificate->uuid) }}">
                            <svg class="icon icon-sm"><use href="#i-copy"/></svg> Copy link
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex justify-center gap-3 mt-8 flex-wrap">
                <a href="{{ route('verify.index') }}" class="btn btn-secondary"><svg class="icon"><use href="#i-search"/></svg> Verify another</a>
                <a href="{{ route('courses.show', $certificate->course->slug) }}" class="btn btn-ghost">View the course</a>
            </div>

            <p class="text-center text-xs text-faint mt-8">
                Records on this page are served directly from the {{ $siteName }} registry.
                Questions? Contact <a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a>.
            </p>
        </div>
    </div>
</section>
@endsection