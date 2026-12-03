@extends('layouts.public')

@section('title', 'About — '.$siteName)

@section('content')
<section class="section" style="padding-top:64px">
    <div class="container-narrow">
        <div class="text-center section-head">
            <span class="eyebrow">About {{ $siteName }}</span>
            <h1 style="margin-bottom:16px">Making skills verifiable</h1>
            <p class="lead" style="margin:0 auto">{{ setting('about_mission', 'Wazifiq exists to make world-class skills verifiable.') }}</p>
        </div>

        <div class="card card-pad mb-8">
            <h2 style="font-size:1.2rem">The problem</h2>
            <p class="text-muted">
                Online learning produced a flood of certificates that mean very little: nobody can verify them,
                employers cannot trust them, and learners cannot prove competence quickly. Meanwhile job markets
                remain fragmented, with hiring decisions made on unverifiable claims.
            </p>
            <h2 style="font-size:1.2rem;margin-top:24px">The {{ $siteName }} answer</h2>
            <p class="text-muted">
                {{ $siteName }} connects the full chain: <strong style="color:var(--text)">learn → prove → get hired</strong>.
                Courses are taught by practitioners, certification exams are proctored by rigorous server-side grading,
                and every issued certificate carries a QR code that resolves to a public, tamper-evident verification
                page. Employers hire from the same platform where learners proved their skills — closing the loop
                between education and employment.
            </p>
        </div>

        <div class="grid grid-3 gap-5 mb-8">
            @foreach([
                ['target', 'Rigor', 'Exams are graded server-side, pass marks are explicit, and certificates are only issued when real criteria are met.'],
                ['shield', 'Trust', 'Admin moderation, audit trails on sensitive actions, granular permissions and private handling of personal data.'],
                ['globe', 'Access', 'Built for a global audience: multi-currency pricing, remote-first hiring and a mobile-friendly experience.'],
            ] as [$icon, $title, $text])
                <div class="card card-pad">
                    <span class="stat-icon brand mb-3" style="width:44px;height:44px"><svg class="icon"><use href="#i-{{ $icon }}"/></svg></span>
                    <h3 style="font-size:1.05rem">{{ $title }}</h3>
                    <p class="text-sm text-muted" style="margin:0">{{ $text }}</p>
                </div>
            @endforeach
        </div>

        <div class="card card-pad text-center">
            <h2 style="font-size:1.2rem">Built & led by</h2>
            <div class="flex items-center justify-center gap-3 mt-4">
                <span class="avatar avatar-lg">ZS</span>
                <div class="text-left">
                    <div class="fw-7" style="color:var(--text)">Zain Shami</div>
                    <div class="text-sm text-muted">Platform architect & developer</div>
                </div>
            </div>
            <p class="text-sm text-muted mt-4" style="max-width:520px;margin-left:auto;margin-right:auto">
                {{ $siteName }} is designed and developed as a production-grade, enterprise-level platform —
                from the design system to the database schema.
            </p>
            <a href="{{ route('contact') }}" class="btn btn-primary mt-2">Get in touch</a>
        </div>
    </div>
</section>
@endsection