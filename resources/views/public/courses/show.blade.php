@extends('layouts.public')

@section('title', $course->title.' — '.$siteName)
@section('meta_description', Str::limit($course->summary, 150))

@section('content')
{{-- ================================ HERO ================================ --}}
<section class="hero" style="padding:56px 0 88px">
    <div class="container">
        <nav class="breadcrumb" style="color:#8fa0bd;margin-bottom:24px">
            <a href="{{ route('home') }}" style="color:#8fa0bd">Home</a><span class="sep">/</span>
            <a href="{{ route('courses.index') }}" style="color:#8fa0bd">Courses</a><span class="sep">/</span>
            <span class="current" style="color:#e2e8f0">{{ Str::limit($course->title, 60) }}</span>
        </nav>

        <div class="grid gap-8" style="grid-template-columns:1.5fr 1fr;align-items:start">
            <div>
                <div class="flex gap-2 mb-4 flex-wrap">
                    <span class="badge badge-brand">{{ str_replace('_', ' ', ucfirst($course->category)) }}</span>
                    <span class="badge">{{ ucfirst($course->level) }}</span>
                    <span class="badge">{{ strtoupper($course->language) }}</span>
                    @if($course->isPublished())<span class="badge badge-success"><span class="dot"></span> Live</span>@endif
                </div>
                <h1 style="color:#fff;font-size:clamp(1.8rem,3.6vw,2.6rem)">{{ $course->title }}</h1>
                <p style="color:#b6c2d9;font-size:1.05rem;max-width:640px">{{ $course->summary }}</p>

                <div class="flex gap-5 flex-wrap mt-6" style="color:#9fb0cc;font-size:.88rem">
                    @if($course->average_rating)
                        <span class="rating" style="color:#fbbf24"><svg class="icon"><use href="#i-star"/></svg> {{ number_format((float) $course->average_rating, 1) }} ({{ $course->reviews_count }} review{{ $course->reviews_count == 1 ? '' : 's' }})</span>
                    @endif
                    <span class="flex items-center gap-1"><svg class="icon icon-sm"><use href="#i-users"/></svg> {{ number_format($course->enrolled_count) }} learners</span>
                    <span class="flex items-center gap-1"><svg class="icon icon-sm"><use href="#i-play"/></svg> {{ $course->lessons_count }} lessons</span>
                    <span class="flex items-center gap-1"><svg class="icon icon-sm"><use href="#i-clock"/></svg> {{ intdiv($course->duration_minutes, 60) }}h {{ $course->duration_minutes % 60 }}m</span>
                    @if($course->published_at)
                        <span class="flex items-center gap-1"><svg class="icon icon-sm"><use href="#i-calendar"/></svg> Updated {{ $course->published_at->format('M Y') }}</span>
                    @endif
                </div>

                <div class="flex items-center gap-3 mt-6">
                    <span class="avatar">{{ strtoupper(substr($course->instructor?->name ?? 'W', 0, 1)) }}</span>
                    <div>
                        <div style="color:#fff;font-weight:600;font-size:.92rem">{{ $course->instructor?->name ?? 'Wazifiq Faculty' }}</div>
                        <div style="color:#8fa0bd;font-size:.78rem">{{ $course->instructor?->headline ?? 'Course instructor' }}</div>
                    </div>
                </div>
            </div>

            {{-- Enrolment card --}}
            <div class="card" style="padding:28px;position:sticky;top:88px">
                <div class="flex items-end gap-2 mb-1">
                    <span class="price-amount" style="font-size:2.2rem">
                        @if($course->isFree())<span style="color:var(--success-600)">Free</span>
                        @else{{ money($course->price) }}@endif
                    </span>
                </div>
                <p class="text-sm text-muted mb-4">One-time payment · lifetime access · certificate included</p>

                @if($isEnrolled)
                    <a href="{{ route('student.learning.show', $course->slug) }}" class="btn btn-primary btn-lg btn-block">
                        <svg class="icon"><use href="#i-play"/></svg> Continue learning
                    </a>
                @else
                    <form method="POST" action="{{ route('checkout.start', $course->slug) }}">
                        @csrf
                        <button class="btn btn-primary btn-lg btn-block" type="submit">
                            {{ $course->isFree() ? 'Enroll for free' : 'Enroll now' }}
                            <svg class="icon"><use href="#i-arrow-right"/></svg>
                        </button>
                    </form>
                @endif

                <a href="{{ route('verify.index') }}" class="btn btn-ghost btn-block btn-sm mt-2">
                    <svg class="icon icon-sm"><use href="#i-qr"/></svg> Verify a certificate
                </a>

                <div class="divider" style="margin:18px 0"></div>
                <div class="text-sm fw-6 mb-3" style="color:var(--text)">This course includes:</div>
                <ul class="price-list" style="margin:0">
                    <li><svg class="icon"><use href="#i-check"/></svg> {{ $course->lessons_count }} on-demand lessons</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Downloadable resources & exercises</li>
                    <li><svg class="icon"><use href="#i-check"/></svg> Progress tracking on any device</li>
                    @if($course->exams()->where('status', 'published')->exists())
                        <li><svg class="icon"><use href="#i-check"/></svg> Certification exam included</li>
                    @endif
                    <li><svg class="icon"><use href="#i-check"/></svg> QR-verified certificate of completion</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- =============================== BODY ================================ --}}
<section class="section" style="padding-top:56px">
    <div class="container">
        <div class="grid gap-8" style="grid-template-columns:1.5fr 1fr;align-items:start">
            <div>
                {{-- Outcomes --}}
                @if($course->linesOf($course->outcomes))
                    <div class="card card-pad mb-6">
                        <h3 style="font-size:1.15rem">What you will learn</h3>
                        <div class="grid grid-2 gap-3 mt-4">
                            @foreach($course->linesOf($course->outcomes) as $outcome)
                                <div class="flex gap-2 text-sm" style="color:var(--text-2)">
                                    <svg class="icon" style="color:var(--success-500);margin-top:2px"><use href="#i-check"/></svg>
                                    <span>{{ $outcome }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Description --}}
                <div class="card card-pad mb-6">
                    <h3 style="font-size:1.15rem">About this course</h3>
                    <div class="mt-3" style="color:var(--text-2);white-space:pre-line;font-size:.93rem">{{ $course->description }}</div>
                </div>

                {{-- Curriculum --}}
                <div class="panel mb-6">
                    <div class="card-header">
                        <h3 style="font-size:1.05rem">Curriculum</h3>
                        <span class="text-sm text-muted">{{ $course->lessons->count() }} lessons · {{ intdiv($course->duration_minutes, 60) }}h {{ $course->duration_minutes % 60 }}m total</span>
                    </div>
                    @if($course->lessons->isEmpty())
                        <div class="card-body"><p class="text-muted text-sm" style="margin:0">The curriculum is being finalised for this course.</p></div>
                    @else
                        @foreach($course->lessons as $lesson)
                            <div class="lesson-row" style="cursor:default">
                                <span class="lr-check" style="{{ $isEnrolled ? '' : 'display:none' }}"></span>
                                <span class="lr-title">
                                    <span class="text-xs text-faint" style="margin-right:6px">{{ str_pad($lesson->position, 2, '0', STR_PAD_LEFT) }}</span>
                                    {{ $lesson->title }}
                                </span>
                                <span class="lr-dur">{{ $lesson->duration_minutes }} min</span>
                            </div>
                        @endforeach
                    @endif
                </div>

                {{-- Requirements --}}
                @if($course->linesOf($course->requirements))
                    <div class="card card-pad mb-6">
                        <h3 style="font-size:1.15rem">Requirements</h3>
                        <ul class="price-list mt-3" style="margin:0">
                            @foreach($course->linesOf($course->requirements) as $req)
                                <li style="color:var(--text-2)"><svg class="icon" style="color:var(--muted)"><use href="#i-check"/></svg> {{ $req }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Reviews --}}
                <div class="card card-pad" id="reviews">
                    <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
                        <h3 style="font-size:1.15rem;margin:0">Student reviews</h3>
                        @if($course->average_rating)
                            <span class="rating" style="font-size:1rem"><svg class="icon"><use href="#i-star"/></svg> {{ number_format((float) $course->average_rating, 1) }} out of 5</span>
                        @endif
                    </div>

                    @if($isEnrolled && !$hasReviewed)
                        <form method="POST" action="{{ route('reviews.store', $course->slug) }}" class="mb-6" style="background:var(--surface-2);border:1px solid var(--border);border-radius:var(--r-md);padding:20px">
                            @csrf
                            <div class="form-group" style="margin-bottom:14px">
                                <span class="label">Your rating <span class="req">*</span></span>
                                <div class="stars-input">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" @checked(old('rating') == $i) required>
                                        <label for="star{{ $i }}" aria-label="{{ $i }} star{{ $i == 1 ? '' : 's' }}"><svg class="icon"><use href="#i-star"/></svg></label>
                                    @endfor
                                </div>
                                @error('rating')<div class="field-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group" style="margin-bottom:14px">
                                <label class="label" for="review-comment">Your review <span class="text-muted text-xs">(optional)</span></label>
                                <textarea class="textarea" id="review-comment" name="comment" rows="3" maxlength="2000" placeholder="What worked well? What would you improve?">{{ old('comment') }}</textarea>
                                @error('comment')<div class="field-error">{{ $message }}</div>@enderror
                            </div>
                            <button class="btn btn-primary btn-sm" type="submit">Publish review</button>
                        </form>
                    @endif

                    @forelse($reviews as $review)
                        <div style="padding:16px 0;border-bottom:1px solid var(--border)">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="avatar avatar-sm">{{ strtoupper(substr($review->user->name, 0, 1)) }}</span>
                                <div>
                                    <div class="fw-6 text-sm">{{ $review->user->name }}</div>
                                    <div class="text-xs text-faint">{{ $review->created_at->format('M j, Y') }}</div>
                                </div>
                                <span class="rating ml-auto" style="font-size:.8rem">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="icon icon-sm" style="{{ $i <= $review->rating ? '' : 'opacity:.25' }}"><use href="#i-star"/></svg>
                                    @endfor
                                </span>
                            </div>
                            @if($review->comment)
                                <p class="text-sm" style="color:var(--text-2);margin:0">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted text-sm" style="margin:0">No reviews yet — be the first if you are enrolled.</p>
                    @endforelse

                    @if($reviews->hasPages())
                        {{ $reviews->links() }}
                    @endif
                </div>
            </div>

            {{-- Right rail: related --}}
            <div>
                <div class="card card-pad" style="position:sticky;top:88px">
                    <h3 style="font-size:1.05rem">Related courses</h3>
                    @if($related->isEmpty())
                        <p class="text-sm text-muted" style="margin:0">More {{ str_replace('_', ' ', $course->category) }} courses coming soon.</p>
                    @else
                        <div class="flex flex-col gap-3 mt-4">
                            @foreach($related as $rel)
                                <a href="{{ route('courses.show', $rel->slug) }}" class="flex gap-3 items-start" style="padding:10px;border-radius:var(--r-sm)">
                                    <span class="stat-icon brand" style="width:38px;height:38px;flex:none"><svg class="icon icon-sm"><use href="#i-book"/></svg></span>
                                    <span style="min-width:0">
                                        <span class="fw-6 text-sm clamp-2" style="color:var(--text);display:block">{{ $rel->title }}</span>
                                        <span class="text-xs text-muted">{{ $rel->isFree() ? 'Free' : money($rel->price) }} · {{ $rel->lessons_count }} lessons</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="divider"></div>
                    <div class="flex items-start gap-3">
                        <span class="stat-icon info" style="width:38px;height:38px;flex:none"><svg class="icon icon-sm"><use href="#i-shield"/></svg></span>
                        <p class="text-xs text-muted" style="margin:0">
                            Employers can verify any {{ $siteName }} certificate for free at
                            <a href="{{ route('verify.index') }}">the verification desk</a> — no login needed.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection