@extends('layouts.app')

@section('title', 'Certificate '.$certificate->certificate_number)

@section('content')
<div class="page-head no-print">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('student.certificates.index') }}">Certificates</a><span class="sep">/</span>
            <span class="current">{{ $certificate->certificate_number }}</span>
        </nav>
        <h1 style="font-size:1.2rem">Certificate — {{ $certificate->course->title }}</h1>
    </div>
    <div class="btn-group">
        <button class="btn btn-primary" onclick="window.print()"><svg class="icon"><use href="#i-printer"/></svg> Print / Save PDF</button>
        <button class="btn btn-secondary" data-copy="{{ url('/verify/'.$certificate->uuid) }}"><svg class="icon"><use href="#i-copy"/></svg> Copy verify link</button>
        <a class="btn btn-ghost" href="{{ url('/verify/'.$certificate->uuid) }}" target="_blank" rel="noopener"><svg class="icon"><use href="#i-qr"/></svg> Public page</a>
    </div>
</div>

@if(!$certificate->isActive())
    <div class="alert alert-danger no-print">
        <svg class="icon"><use href="#i-alert"/></svg>
        <span>This certificate has been <strong>revoked</strong>. The public verification page shows its revoked state{{ $certificate->revoked_reason ? ': '.$certificate->revoked_reason : '' }}.</span>
    </div>
@endif

<div class="certificate-frame">
    <div class="certificate">
        <div class="cert-seal-badge">
            <svg class="icon"><use href="#i-shield"/></svg>
            VERIFIED
        </div>

        <div class="cert-brand">
            <svg style="width:30px;height:30px" viewBox="0 0 64 64" fill="none">
                <defs><linearGradient id="certGrad" x1="0" y1="0" x2="64" y2="64"><stop offset="0" stop-color="#4F46E5"/><stop offset=".55" stop-color="#7C3AED"/><stop offset="1" stop-color="#06B6D4"/></linearGradient></defs>
                <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#certGrad)"/>
                <path d="M16 20 L26 44 L32 30 L38 44 L48 20" stroke="#fff" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            </svg>
            {{ $siteName }}
        </div>

        <div class="cert-kind">Certificate of Completion</div>
        <div class="cert-title">This is to certify that</div>

        <div class="cert-name">{{ $certificate->user->name }}</div>

        <div class="cert-body-text">has successfully completed all course requirements and demonstrated mastery in</div>

        <div class="cert-course" style="margin-top:14px">{{ $certificate->course->title }}</div>

        @if($certificate->examAttempt)
            <div class="cert-body-text" style="margin-top:10px">
                Certification exam score: <strong>{{ number_format((float) $certificate->examAttempt->percent, 1) }}%</strong>
                (pass mark {{ $certificate->examAttempt->exam->pass_percent }}%)
            </div>
        @endif

        <div class="cert-foot">
            <div class="cert-sign">
                <div class="line">
                    <strong>{{ setting('site_name', 'Wazifiq') }} Certification Authority</strong>
                    Issued {{ $certificate->issued_at?->format('F j, Y') }} · Serial {{ $certificate->certificate_number }}
                </div>
            </div>
            <div class="cert-qr">
                <img src="{{ route('verify.qr', $certificate) }}" alt="QR verification code">
                <div class="qr-cap">scan to verify</div>
            </div>
        </div>

        @if(!$certificate->isActive())
            <div class="cert-revoked-stamp"><span>Revoked</span></div>
        @endif
    </div>
</div>

<p class="text-center text-xs text-faint mt-6 no-print">
    Verification code: <span class="mono">{{ $certificate->uuid }}</span> · Verify anytime at {{ url('/verify') }} — no login required.
</p>
@endsection