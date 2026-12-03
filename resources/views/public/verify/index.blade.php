@extends('layouts.public')

@section('title', 'Certificate verification — '.$siteName)

@section('content')
<section class="verify-hero">
    <div class="container">
        <span class="eyebrow" style="background:rgba(99,102,241,.15);border-color:rgba(129,140,248,.35);color:#c7d2fe">Trust & verification</span>
        <h1 style="color:#fff;max-width:640px;margin:0 auto 12px">Verify any {{ $siteName }} certificate in seconds</h1>
        <p style="color:#9fb0cc;max-width:520px;margin:0 auto">
            Enter a verification code from the certificate, or scan its QR code.
            No account needed — results are public by design.
        </p>
    </div>
</section>

<div class="container">
    <div class="verify-card">
        <div class="flex gap-3" style="align-items:stretch">
            <div class="search-box flex-1">
                <svg class="icon"><use href="#i-search"/></svg>
                <input class="input" type="text" id="verifyCode" placeholder="e.g. 550e8400-e29b-41d4-a716-446655440000"
                       style="padding-left:40px;font-family:var(--font-mono);font-size:.85rem" autofocus>
            </div>
            <button class="btn btn-primary btn-lg" id="verifyBtn" type="button">
                <svg class="icon"><use href="#i-shield"/></svg> Verify
            </button>
        </div>
        <p class="hint mt-3">The code is printed under the QR on every certificate (format: UUID). Example: <button class="btn btn-ghost btn-sm" type="button" data-copy="{{ route('verify.index') }}">copy site link</button></p>

        <div class="divider"></div>

        <div class="grid grid-3 gap-4">
            @foreach([
                ['qr', 'Scan the QR', 'Every certificate embeds a QR that opens this verification desk directly.'],
                ['clipboard-check', 'See the record', 'Holder name, course, issue date and live status (active or revoked).'],
                ['shield', 'Hire with confidence', 'Verification is public, instant and tamper-evident.'],
            ] as [$icon, $title, $text])
                <div class="text-center" style="padding:8px">
                    <span class="stat-icon brand mx-auto mb-3" style="width:44px;height:44px"><svg class="icon"><use href="#i-{{ $icon }}"/></svg></span>
                    <div class="fw-6 text-sm">{{ $title }}</div>
                    <div class="text-xs text-muted mt-1">{{ $text }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<section class="section" style="padding-top:48px">
    <div class="container text-center">
        <p class="text-sm text-muted">Employer? Verify unlimited certificates at no cost. <a href="{{ route('register', ['role' => 'employer']) }}">Create an employer account</a> to also post jobs.</p>
    </div>
</section>

@push('scripts')
<script>
    document.getElementById('verifyBtn')?.addEventListener('click', go);
    document.getElementById('verifyCode')?.addEventListener('keydown', (e) => { if (e.key === 'Enter') go(); });
    function go() {
        const code = document.getElementById('verifyCode').value.trim();
        if (!code) { document.getElementById('verifyCode').focus(); return; }
        window.location.href = '/verify/' + encodeURIComponent(code);
    }
</script>
@endpush
@endsection