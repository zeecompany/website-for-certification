<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign in') — {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/wazifiq.css') }}">
</head>
<body>
@include('partials.icons')

<div class="auth-layout">
    {{-- Brand panel --}}
    <aside class="auth-panel">
        <a href="{{ route('home') }}" class="brand">
            <svg style="width:34px;height:34px" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                <defs><linearGradient id="authGrad" x1="0" y1="0" x2="64" y2="64"><stop offset="0" stop-color="#6366F1"/><stop offset=".55" stop-color="#8B5CF6"/><stop offset="1" stop-color="#22D3EE"/></linearGradient></defs>
                <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#authGrad)"/>
                <path d="M16 20 L26 44 L32 30 L38 44 L48 20" stroke="#fff" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            </svg>
            <span>{{ $siteName }}</span>
        </a>

        <div style="margin-top:auto">
            <h2 style="color:#fff;font-size:1.7rem;max-width:420px">One ecosystem.<br>Skills, certificates & careers.</h2>
            <ul class="price-list" style="margin-top:28px">
                <li><svg class="icon"><use href="#i-check"/></svg> Expert-led courses with hands-on projects</li>
                <li><svg class="icon"><use href="#i-check"/></svg> QR-verified certificates anyone can validate</li>
                <li><svg class="icon"><use href="#i-check"/></svg> A global job board connected to your profile</li>
            </ul>
        </div>

        <div class="auth-quote">
            <blockquote>“The certificate proved my skills — the QR link did the rest. I was shortlisted within a week.”</blockquote>
            <div class="who">Verified Wazifiq graduate · Hiring partner programme</div>
        </div>
    </aside>

    {{-- Form panel --}}
    <div class="auth-form-side">
        <div class="auth-card">
            @include('partials.flash')
            @yield('content')

            <p class="text-center text-sm text-muted" style="margin-top:28px">
                © {{ date('Y') }} {{ $siteName }} — Developed by {{ setting('footer_credit', 'Zain Shami') }}
            </p>
        </div>
    </div>
</div>

<script src="{{ asset('js/wazifiq.js') }}"></script>
@stack('scripts')
</body>
</html>