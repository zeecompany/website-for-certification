@extends('layouts.public')

@section('title', $siteName.' — '.($siteTagline ?: 'Learn. Get certified. Get hired.'))

@section('content')
{{-- ================================ HERO ================================ --}}
<section class="hero">
    <div class="container hero-inner">
        <div>
            <span class="eyebrow"><svg class="icon icon-sm"><use href="#i-zap"/></svg> The skills-to-career ecosystem</span>
            <h1>Learn in-demand skills.<br><span class="gradient-text">Earn verifiable certificates.</span><br>Get hired globally.</h1>
            <p class="hero-sub">
                {{ $siteName }} combines a premium course catalog, rigorous certification exams,
                QR-backed credential verification and an international job marketplace — one platform,
                one professional identity.
            </p>
            <div class="hero-cta">
                <a href="{{ route('courses.index') }}" class="btn btn-primary btn-lg">
                    Explore courses <svg class="icon"><use href="#i-arrow-right"/></svg>
                </a>
                <a href="{{ route('jobs.index') }}" class="btn btn-outline-light btn-lg">Browse jobs</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat"><div class="num">{{ number_format($stats['courses']) }}</div><div class="lbl">Courses</div></div>
                <div class="hero-stat"><div class="num">{{ number_format($stats['learners']) }}</div><div class="lbl">Learners</div></div>
                <div class="hero-stat"><div class="num">{{ number_format($stats['jobs']) }}</div><div class="lbl">Open roles</div></div>
                <div class="hero-stat"><div class="num">{{ number_format($stats['certificates']) }}</div><div class="lbl">Certificates issued</div></div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-card-float">
                <div class="hcf-row">
                    <span class="avatar">{{ strtoupper(substr($featuredCourses->first()?->instructor?->name ?? 'W', 0, 1)) }}</span>
                    <div>
                        <div class="hcf-title">{{ $featuredCourses->first()?->title ?? 'Featured course' }}</div>
                        <div class="hcf-sub">Expert-led · Hands-on projects</div>
                    </div>
                </div>
            </div>
            <div class="hero-card-float">
                <div class="hcf-row">
                    <span class="avatar" style="background:linear-gradient(135deg,#10b981,#06b6d4)"><svg class="icon"><use href="#i-shield"/></svg></span>
                    <div>
                        <div class="hcf-title">QR-verified certificate</div>
                        <div class="hcf-sub">Scan → instant public verification</div>
                    </div>
                </div>
            </div>
            <div class="hero-card-float">
                <div class="hcf-row">
                    <span class="avatar" style="background:linear-gradient(135deg,#f59e0b,#ef4444)"><svg class="icon"><use href="#i-briefcase"/></svg></span>
                    <div>
                        <div class="hcf-title">{{ number_format($stats['jobs']) }} open roles</div>
                        <div class="hcf-sub">From verified global employers</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================= FEATURES =============================== --}}
<section class="section">
    <div class="container">
        <div class="text-center section-head">
            <span class="eyebrow">Why {{ $siteName }}</span>
            <h2 class="section-title">Everything a modern career needs</h2>
            <p class="section-sub" style="margin:0 auto">Not another course site. A complete ecosystem connecting learning, proof of skill and employment.</p>
        </div>

        <div class="grid grid-3 gap-5">
            <div class="feature-card">
                <div class="feature-icon"><svg class="icon"><use href="#i-book"/></svg></div>
                <h3>Advanced LMS</h3>
                <p>Structured courses with lessons, videos, resources, progress tracking and a focused learning interface that works on any device.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg class="icon"><use href="#i-clipboard-check"/></svg></div>
                <h3>Exams & Certification</h3>
                <p>Timed, server-graded certification exams with pass marks and attempt limits. Pass to unlock your certificate.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg class="icon"><use href="#i-qr"/></svg></div>
                <h3>QR Verification</h3>
                <p>Every certificate carries a unique QR code. Employers scan once and see holder, course and issue date — instantly, publicly.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg class="icon"><use href="#i-target"/></svg></div>
                <h3>International Job Board</h3>
                <p>Moderated postings from verified employers with remote, hybrid and onsite roles across every seniority level.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg class="icon"><use href="#i-briefcase"/></svg></div>
                <h3>Recruitment Tools</h3>
                <p>Employers get applicant tracking: CV review, shortlisting, hiring workflow and automatic applicant notifications.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg class="icon"><use href="#i-shield"/></svg></div>
                <h3>Trust & Safety</h3>
                <p>Admin-moderated content, audited sensitive actions, granular role permissions and private handling of personal data like CVs.</p>
            </div>
        </div>
    </div>
</section>

{{-- ========================== FEATURED COURSES ========================== --}}
<section class="section section-alt">
    <div class="container">
        <div class="flex items-end justify-between flex-wrap gap-4 section-head">
            <div>
                <span class="eyebrow">Catalog</span>
                <h2 class="section-title" style="margin-bottom:0">Featured courses</h2>
            </div>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                View all courses <svg class="icon"><use href="#i-arrow-right"/></svg>
            </a>
        </div>

        @if($featuredCourses->isEmpty())
            <x-empty-state icon="book" title="Courses are coming soon" text="The catalog is being prepared. Check back shortly — or browse the job board in the meantime." actionUrl="{{ route('jobs.index') }}" actionLabel="Browse jobs"/>
        @else
            <div class="grid grid-3 gap-5">
                @foreach($featuredCourses as $course)
                    <x-course-card :course="$course"/>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ============================ HOW IT WORKS ============================ --}}
<section class="section">
    <div class="container">
        <div class="text-center section-head">
            <span class="eyebrow">How it works</span>
            <h2 class="section-title">From learner to hired in four steps</h2>
        </div>

        <div class="grid grid-4 gap-5">
            @foreach([
                ['1', 'user', 'Create your profile', 'Sign up as a learner, instructor or employer — each role gets its own tailored workspace.'],
                ['2', 'book', 'Learn by doing', 'Work through expert-led lessons, projects and resources at your own pace with progress tracking.'],
                ['3', 'award', 'Pass & get certified', 'Take the certification exam. Pass the pass mark and your QR-verified certificate is issued instantly.'],
                ['4', 'briefcase', 'Get discovered', 'Apply to verified employers with one profile — your certificates travel with every application.'],
            ] as [$num, $icon, $title, $text])
                <div class="card card-pad" style="text-align:left">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="step-num">{{ $num }}</span>
                        <span class="stat-icon brand" style="width:40px;height:40px"><svg class="icon"><use href="#i-{{ $icon }}"/></svg></span>
                    </div>
                    <h3 style="font-size:1.02rem">{{ $title }}</h3>
                    <p class="text-sm text-muted" style="margin:0">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========================= CERTIFICATION / QR ========================= --}}
<section class="section section-ink">
    <div class="container">
        <div class="grid grid-2 gap-8 items-center">
            <div>
                <span class="eyebrow" style="background:rgba(99,102,241,.15);border-color:rgba(129,140,248,.35);color:#c7d2fe">Trust layer</span>
                <h2>Credentials employers can verify in one scan</h2>
                <p class="section-sub">
                    Every {{ $siteName }} certificate is a public, tamper-evident record: a unique serial,
                    a QR code and a verification page showing the holder, the course and the issue date —
                    or an explicit revoked state if withdrawn.
                </p>
                <ul class="price-list">
                    <li><svg class="icon"><use href="#i-check"/></svg> Unique serial number (WF-year-sequence)</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Public verification page — no login required</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Revocation support with public status</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Printable certificate with embedded QR</li>
                </ul>
                <a href="{{ route('verify.index') }}" class="btn btn-primary" style="margin-top:8px">
                    <svg class="icon"><use href="#i-qr"/></svg> Try the verification desk
                </a>
            </div>
            <div class="card" style="background:rgba(17,26,46,.85);border-color:rgba(148,163,184,.2);padding:32px;text-align:center">
                <div style="width:150px;height:150px;margin:0 auto 20px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center">
                    <svg viewBox="0 0 24 24" style="width:96px;height:96px;color:#0f172a" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="3" height="3"/><line x1="21" y1="14" x2="21" y2="17"/><line x1="14" y1="21" x2="17" y2="21"/><line x1="20" y1="20" x2="21" y2="21"/>
                        <line x1="14" y1="18" x2="14" y2="18.01"/><line x1="18" y1="14" x2="18" y2="14.01"/>
                    </svg>
                </div>
                <div class="hcf-title" style="color:#fff;font-size:1rem">Scan. Verify. Hire with confidence.</div>
                <div class="hcf-sub" style="margin-top:6px">Public verification at /verify — zero friction for employers.</div>
            </div>
        </div>
    </div>
</section>

{{-- ============================ LATEST JOBS ============================= --}}
<section class="section">
    <div class="container">
        <div class="flex items-end justify-between flex-wrap gap-4 section-head">
            <div>
                <span class="eyebrow">Careers</span>
                <h2 class="section-title" style="margin-bottom:0">Latest open roles</h2>
                <p class="section-sub" style="margin-top:8px">Every posting is reviewed by our team before going live.</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="btn btn-secondary">
                View all jobs <svg class="icon"><use href="#i-arrow-right"/></svg>
            </a>
        </div>

        @if($latestJobs->isEmpty())
            <x-empty-state icon="briefcase" title="No open roles right now" text="New positions are approved daily. Check the job board soon."/>
        @else
            <div class="grid grid-2 gap-4">
                @foreach($latestJobs as $job)
                    <x-job-card :job="$job"/>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ============================== CATEGORIES ============================ --}}
@if($categories->isNotEmpty())
<section class="section section-alt" style="padding:64px 0">
    <div class="container">
        <div class="text-center section-head">
            <h2 class="section-title">Browse by category</h2>
        </div>
        <div class="grid grid-4 gap-4">
            @foreach($categories as $cat)
                <a href="{{ route('courses.index', ['category' => $cat->category]) }}" class="card card-hover card-pad flex items-center gap-3">
                    <span class="stat-icon brand" style="width:42px;height:42px"><svg class="icon"><use href="#i-layers"/></svg></span>
                    <span>
                        <span class="fw-6" style="display:block;color:var(--text)">{{ str_replace('_', ' ', ucfirst($cat->category)) }}</span>
                        <span class="text-xs text-muted">{{ $cat->total }} course{{ $cat->total == 1 ? '' : 's' }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================================ CTA ================================ --}}
<section class="section">
    <div class="container">
        <div class="card" style="background:var(--grad-brand);border:0;padding:56px 40px;text-align:center;color:#fff">
            <h2 style="color:#fff">Your next chapter starts here</h2>
            <p style="max-width:520px;margin:12px auto 28px;color:rgba(255,255,255,.85)">
                Join thousands of learners building verifiable skills — and employers hiring people who can prove them.
            </p>
            <div class="flex justify-center gap-3 flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-lg" style="background:#fff;color:var(--brand-700)">Create free account</a>
                <a href="{{ route('pricing') }}" class="btn btn-outline-light btn-lg">See pricing</a>
            </div>
        </div>
    </div>
</section>
@endsection