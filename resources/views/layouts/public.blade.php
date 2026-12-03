<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $siteName.' — '.$siteTagline)</title>
    <meta name="description" content="@yield('meta_description', $siteTagline.' — courses, QR-verified certificates, certifications and an international job marketplace on '.$siteName.'.')">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/wazifiq.css') }}">
    @stack('head')
</head>
<body>
@include('partials.icons')

@if(setting('banner_enabled', '0') === '1' && setting('banner_text'))
    <div class="banner">
        {{ setting('banner_text') }}
        @if(setting('banner_url')) <a href="{{ setting('banner_url') }}">Learn more</a> @endif
    </div>
@endif

{{-- ============================== NAVBAR ============================== --}}
<header class="navbar">
    <div class="container navbar-inner">
        <a href="{{ route('home') }}" class="brand">
            <svg class="brand-mark" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                <defs><linearGradient id="navGrad" x1="0" y1="0" x2="64" y2="64"><stop offset="0" stop-color="#4F46E5"/><stop offset=".55" stop-color="#7C3AED"/><stop offset="1" stop-color="#06B6D4"/></linearGradient></defs>
                <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#navGrad)"/>
                <path d="M16 20 L26 44 L32 30 L38 44 L48 20" stroke="#fff" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            </svg>
            <span class="brand-text">{{ $siteName }}<span class="brand-tld">.com</span></span>
        </a>

        <nav class="nav-links" aria-label="Main">
            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
            <a class="nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}" href="{{ route('jobs.index') }}">Jobs</a>
            <a class="nav-link {{ request()->routeIs('pricing') ? 'active' : '' }}" href="{{ route('pricing') }}">Pricing</a>
            <a class="nav-link {{ request()->routeIs('verify.*') ? 'active' : '' }}" href="{{ route('verify.index') }}">Verify</a>
            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
        </nav>

        <div class="navbar-actions-desktop flex items-center gap-2" style="margin-left:auto">
            <button class="icon-btn" data-theme-toggle aria-label="Toggle theme"><svg class="icon"><use href="#i-moon"/></svg></button>
            @auth
                <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-secondary btn-sm">
                    <svg class="icon icon-sm"><use href="#i-grid"/></svg> Dashboard
                </a>
                <div class="dropdown">
                    <button class="avatar avatar-sm" data-dropdown style="border:0;cursor:pointer" aria-label="Account menu">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </button>
                    <div class="dropdown-menu">
                        <div class="dropdown-label">{{ auth()->user()->name }}</div>
                        <a class="dropdown-item" href="{{ route(auth()->user()->homeRoute()) }}"><svg class="icon"><use href="#i-grid"/></svg> My dashboard</a>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}"><svg class="icon"><use href="#i-user"/></svg> Profile</a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item danger" type="submit"><svg class="icon"><use href="#i-log-out"/></svg> Sign out</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Sign in</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Get started free</a>
            @endauth
            <button class="icon-btn navbar-burger" data-mobile-nav-toggle aria-label="Open menu"><svg class="icon"><use href="#i-menu"/></svg></button>
        </div>
    </div>
</header>

{{-- Mobile drawer --}}
<div class="mobile-nav" id="mobileNav">
    <div class="mobile-nav-panel">
        <div class="flex items-center justify-between mb-6">
            <span class="brand" style="font-size:1.1rem">{{ $siteName }}</span>
            <button class="icon-btn" data-mobile-nav-close aria-label="Close menu"><svg class="icon"><use href="#i-x"/></svg></button>
        </div>
        <nav class="flex flex-col gap-1">
            <a class="nav-link" href="{{ route('courses.index') }}">Courses</a>
            <a class="nav-link" href="{{ route('jobs.index') }}">Jobs</a>
            <a class="nav-link" href="{{ route('pricing') }}">Pricing</a>
            <a class="nav-link" href="{{ route('verify.index') }}">Verify certificate</a>
            <a class="nav-link" href="{{ route('about') }}">About</a>
            <a class="nav-link" href="{{ route('contact') }}">Contact</a>
        </nav>
        <div class="divider"></div>
        @auth
            <a class="btn btn-primary btn-block" href="{{ route(auth()->user()->homeRoute()) }}">Go to dashboard</a>
        @else
            <a class="btn btn-primary btn-block mb-3" href="{{ route('register') }}">Get started free</a>
            <a class="btn btn-secondary btn-block" href="{{ route('login') }}">Sign in</a>
        @endauth
    </div>
</div>

{{-- ============================== CONTENT ============================= --}}
<main>
    @include('partials.flash')
    @yield('content')
</main>

{{-- ============================== FOOTER ============================== --}}
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="brand">
                    <svg class="brand-mark" viewBox="0 0 64 64" fill="none" aria-hidden="true" style="width:30px;height:30px">
                        <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#navGrad)"/>
                        <path d="M16 20 L26 44 L32 30 L38 44 L48 20" stroke="#fff" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    </svg>
                    <span style="color:#fff">{{ $siteName }}<span style="color:#818cf8">.com</span></span>
                </a>
                <p>The premium digital ecosystem to learn in-demand skills, earn QR-verified certifications and get hired by global employers.</p>
                <div class="flex gap-2">
                    <span class="badge" style="background:rgba(148,163,184,.12);border-color:rgba(148,163,184,.25);color:#c3cde0"><svg class="icon icon-sm"><use href="#i-shield"/></svg> QR-verified credentials</span>
                </div>
            </div>
            <div>
                <h5>Platform</h5>
                <a href="{{ route('courses.index') }}">Course catalog</a><br>
                <a href="{{ route('jobs.index') }}">Job board</a><br>
                <a href="{{ route('pricing') }}">Pricing</a><br>
                <a href="{{ route('verify.index') }}">Certificate verification</a>
            </div>
            <div>
                <h5>Company</h5>
                <a href="{{ route('about') }}">About us</a><br>
                <a href="{{ route('contact') }}">Contact</a><br>
                <a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a>
            </div>
            <div>
                <h5>For organisations</h5>
                <a href="{{ route('register') }}?role=employer">Post a job</a><br>
                <a href="{{ route('register') }}?role=instructor">Teach on {{ $siteName }}</a><br>
                <a href="{{ route('contact') }}">Enterprise training</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
            <span class="footer-credit">
                <svg class="icon icon-sm"><use href="#i-code"/></svg>
                Developed by <strong>{{ setting('footer_credit', 'Zain Shami') }}</strong>
            </span>
        </div>
    </div>
</footer>

<script src="{{ asset('js/wazifiq.js') }}"></script>
@stack('scripts')
</body>
</html>