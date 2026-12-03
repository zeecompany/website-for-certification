@php
    $user = auth()->user();
    $role = $user->role;

    $nav = match ($role) {
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'grid', 'match' => 'admin.dashboard'],
            ['label' => 'Users', 'route' => 'admin.users.index', 'icon' => 'users', 'match' => 'admin.users.*'],
            ['label' => 'Courses', 'route' => 'admin.courses.index', 'icon' => 'book', 'match' => 'admin.courses.*', 'badge' => \App\Models\Course::where('status', 'pending_review')->count()],
            ['label' => 'Jobs', 'route' => 'admin.jobs.index', 'icon' => 'briefcase', 'match' => 'admin.jobs.*', 'badge' => \App\Models\JobPosting::where('status', 'pending')->count()],
            ['label' => 'Payments', 'route' => 'admin.payments.index', 'icon' => 'credit-card', 'match' => 'admin.payments.*'],
            ['label' => 'Certificates', 'route' => 'admin.certificates.index', 'icon' => 'award', 'match' => 'admin.certificates.*'],
            ['label' => 'Roles & Permissions', 'route' => 'admin.roles.index', 'icon' => 'shield', 'match' => 'admin.roles.*'],
            ['label' => 'Settings', 'route' => 'admin.settings.edit', 'icon' => 'settings', 'match' => 'admin.settings.*'],
            ['label' => 'Audit Logs', 'route' => 'admin.audit.index', 'icon' => 'clipboard-check', 'match' => 'admin.audit.*'],
        ],
        'instructor' => [
            ['label' => 'Dashboard', 'route' => 'instructor.dashboard', 'icon' => 'grid', 'match' => 'instructor.dashboard'],
            ['label' => 'My Courses', 'route' => 'instructor.courses.index', 'icon' => 'book', 'match' => 'instructor.courses.index'],
            ['label' => 'New Course', 'route' => 'instructor.courses.create', 'icon' => 'plus', 'match' => 'instructor.courses.create'],
            ['label' => 'Earnings', 'route' => 'instructor.earnings.index', 'icon' => 'trending-up', 'match' => 'instructor.earnings.*'],
        ],
        'employer' => [
            ['label' => 'Dashboard', 'route' => 'employer.dashboard', 'icon' => 'grid', 'match' => 'employer.dashboard'],
            ['label' => 'Job Postings', 'route' => 'employer.jobs.index', 'icon' => 'briefcase', 'match' => 'employer.jobs.index'],
            ['label' => 'Applications', 'route' => 'employer.applications.index', 'icon' => 'user-check', 'match' => 'employer.applications.*'],
            ['label' => 'Company Profile', 'route' => 'employer.company.edit', 'icon' => 'building', 'match' => 'employer.company.*'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'student.dashboard', 'icon' => 'grid', 'match' => 'student.dashboard'],
            ['label' => 'My Learning', 'route' => 'student.learning.index', 'icon' => 'book', 'match' => 'student.learning.*'],
            ['label' => 'Exams', 'route' => 'student.exams.index', 'icon' => 'clipboard-check', 'match' => 'student.exams.*'],
            ['label' => 'Certificates', 'route' => 'student.certificates.index', 'icon' => 'award', 'match' => 'student.certificates.*'],
            ['label' => 'My Applications', 'route' => 'student.applications.index', 'icon' => 'briefcase', 'match' => 'student.applications.*'],
        ],
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/wazifiq.css') }}">
    @stack('head')
</head>
<body>
@include('partials.icons')

<div class="app-layout">
    {{-- ============================ SIDEBAR ============================ --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('home') }}" class="brand" style="font-size:1.15rem">
                <svg style="width:30px;height:30px" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                    <defs><linearGradient id="sbGrad" x1="0" y1="0" x2="64" y2="64"><stop offset="0" stop-color="#4F46E5"/><stop offset=".55" stop-color="#7C3AED"/><stop offset="1" stop-color="#06B6D4"/></linearGradient></defs>
                    <rect x="2" y="2" width="60" height="60" rx="16" fill="url(#sbGrad)"/>
                    <path d="M16 20 L26 44 L32 30 L38 44 L48 20" stroke="#fff" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                </svg>
                <span class="brand-text">{{ $siteName }}</span>
            </a>
        </div>

        <nav class="sidebar-nav" aria-label="Main navigation">
            @foreach ($nav as $item)
                <a class="sidebar-link {{ request()->routeIs($item['match']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                    <svg class="icon"><use href="#i-{{ $item['icon'] }}"/></svg>
                    <span>{{ $item['label'] }}</span>
                    @if (!empty($item['badge']) && $item['badge'] > 0)
                        <span class="link-badge">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach

            <div class="sidebar-label">Explore</div>
            <a class="sidebar-link" href="{{ route('courses.index') }}"><svg class="icon"><use href="#i-globe"/></svg><span>Course catalog</span></a>
            <a class="sidebar-link" href="{{ route('jobs.index') }}"><svg class="icon"><use href="#i-target"/></svg><span>Job board</span></a>
            <a class="sidebar-link" href="{{ route('verify.index') }}"><svg class="icon"><use href="#i-qr"/></svg><span>Verify certificate</span></a>
        </nav>

        <div class="sidebar-footer">
            <button class="sidebar-link w-full" data-sidebar-toggle style="background:none;border:0;cursor:pointer;font-family:var(--font-body)">
                <svg class="icon"><use href="#i-chevron-left"/></svg>
                <span class="collapse-txt">Collapse</span>
            </button>
        </div>
    </aside>

    {{-- ============================= MAIN ============================== --}}
    <div class="app-main">
        <header class="topbar">
            <button class="icon-btn" data-sidebar-toggle aria-label="Toggle sidebar"><svg class="icon"><use href="#i-menu"/></svg></button>

            <form class="topbar-search search-box" method="GET" action="{{ request()->url() }}">
                <svg class="icon"><use href="#i-search"/></svg>
                <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search this page… (press Enter)">
            </form>

            <div class="topbar-actions">
                <button class="icon-btn" data-theme-toggle aria-label="Toggle theme"><svg class="icon"><use href="#i-moon"/></svg></button>

                {{-- Notifications bell --}}
                <div class="dropdown" data-dropdown="notifications">
                    <button class="icon-btn" aria-label="Notifications">
                        <svg class="icon"><use href="#i-bell"/></svg>
                        <span class="pill hidden" id="notifBadge">0</span>
                    </button>
                    <div class="dropdown-menu" style="width:340px">
                        <div class="flex items-center justify-between" style="padding:10px 12px 6px">
                            <strong style="font-size:.85rem">Notifications</strong>
                            <button class="btn btn-ghost btn-sm" data-notif-read-all="{{ route('notifications.readAll') }}" style="padding:4px 8px;font-size:.72rem">Mark all read</button>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="notif-list" id="notifList">
                            <div class="notif-item"><div><div class="ni-title">Loading…</div></div></div>
                        </div>
                    </div>
                </div>

                {{-- User menu --}}
                <div class="dropdown">
                    <button class="flex items-center gap-2" data-dropdown style="background:none;border:0;cursor:pointer;padding:4px">
                        <span class="avatar avatar-sm">
                            @if($user->avatar)
                                <img src="{{ asset('storage/'.$user->avatar) }}" alt="">
                            @else
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @endif
                        </span>
                        <span class="text-sm fw-6 hidden-md" style="max-width:120px" >{{ $user->name }}</span>
                        <svg class="icon icon-sm text-muted"><use href="#i-chevron-down"/></svg>
                    </button>
                    <div class="dropdown-menu">
                        <div class="dropdown-label">{{ $user->email }} · {{ ucfirst($role) }}</div>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}"><svg class="icon"><use href="#i-user"/></svg> Profile & settings</a>
                        <a class="dropdown-item" href="{{ route('home') }}"><svg class="icon"><use href="#i-globe"/></svg> View public site</a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item danger" type="submit"><svg class="icon"><use href="#i-log-out"/></svg> Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="app-content">
            @include('partials.flash')

            @isset($breadcrumbs)
                @if(count($breadcrumbs))
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        @foreach($breadcrumbs as $i => $crumb)
                            @if($i > 0)<span class="sep">/</span>@endif
                            @if(!empty($crumb['url']) && !$loop->last)
                                <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                            @else
                                <span class="current">{{ $crumb['label'] }}</span>
                            @endif
                        @endforeach
                    </nav>
                @endif
            @endisset

            @yield('content')
        </main>

        <footer class="app-footer">
            <span>© {{ date('Y') }} {{ $siteName }}</span>
            <span>Developed by {{ setting('footer_credit', 'Zain Shami') }}</span>
        </footer>
    </div>
</div>

<script src="{{ asset('js/wazifiq.js') }}"></script>
@stack('scripts')
</body>
</html>