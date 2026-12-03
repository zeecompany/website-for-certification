@extends('layouts.public')

@section('title', 'Pricing — '.$siteName)

@section('content')
<section class="section" style="padding-top:64px">
    <div class="container">
        <div class="text-center section-head">
            <span class="eyebrow">Pricing</span>
            <h1 style="margin-bottom:12px">Transparent, marketplace-style pricing</h1>
            <p class="section-sub" style="margin:0 auto">
                You pay only for the courses you take. Certificates and job applications are included —
                there are no hidden fees and no mandatory subscriptions.
            </p>
        </div>

        <div class="grid grid-3 gap-5" style="max-width:1000px;margin:0 auto">
            {{-- Learner --}}
            <div class="card price-card featured">
                <span class="price-flag">Most popular</span>
                <h3 style="font-size:1.05rem">Learners</h3>
                <div class="price-amount" style="margin-top:12px">$0<span class="per">/forever</span></div>
                <p class="text-sm text-muted" style="margin-top:8px">Free account, pay per course</p>
                <ul class="price-list">
                    <li><svg class="icon"><use href="#i-check"/></svg> Browse the full catalog</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Free courses at no cost</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Paid courses from {{ money(1) }} — you own the price you see</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Certification exams & retake policy per exam</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> QR-verified certificate included with every course</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Unlimited job applications</li>
                </ul>
                <a href="{{ route('register') }}" class="btn btn-primary btn-block">Create free account</a>
            </div>

            {{-- Employers --}}
            <div class="card price-card">
                <h3 style="font-size:1.05rem">Employers</h3>
                <div class="price-amount" style="margin-top:12px">$0<span class="per">/posting</span></div>
                <p class="text-sm text-muted" style="margin-top:8px">During the launch programme</p>
                <ul class="price-list">
                    <li><svg class="icon"><use href="#i-check"/></svg> Post jobs — reviewed before going live</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Full applicant tracking & CV access</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Free certificate verification for screening</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Company profile & branding</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Fair-use limits to keep the board clean</li>
                </ul>
                <a href="{{ route('register', ['role' => 'employer']) }}" class="btn btn-secondary btn-block">Hire with {{ $siteName }}</a>
            </div>

            {{-- Instructors --}}
            <div class="card price-card">
                <h3 style="font-size:1.05rem">Instructors</h3>
                <div class="price-amount" style="margin-top:12px">0%<span class="per">platform fee at launch</span></div>
                <p class="text-sm text-muted" style="margin-top:8px">Keep what you earn</p>
                <ul class="price-list">
                    <li><svg class="icon"><use href="#i-check"/></svg> Build courses with lessons, video & resources</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Create certification exams with auto-grading</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Set your own price (including free)</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Earnings dashboard & CSV export</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Review workflow keeps quality high</li>
                </ul>
                <a href="{{ route('register', ['role' => 'instructor']) }}" class="btn btn-secondary btn-block">Start teaching</a>
            </div>
        </div>

        <div class="text-center mt-12">
            <p class="text-sm text-muted" style="max-width:640px;margin:0 auto">
                <svg class="icon icon-sm"><use href="#i-info"/></svg>
                Payments are processed securely. When online card payments are enabled, checkout runs through
                Stripe; otherwise the platform issues bank-transfer instructions and an administrator verifies
                every transfer before access is granted. Nothing is ever marked paid automatically without
                verification.
            </p>
        </div>
    </div>
</section>
@endsection