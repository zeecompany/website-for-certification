@extends('layouts.app')

@section('title', 'My dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Welcome back, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
        <p class="page-sub">Pick up where you left off — your learning, exams and certificates at a glance.</p>
    </div>
    <a href="{{ route('courses.index') }}" class="btn btn-primary">
        <svg class="icon"><use href="#i-plus"/></svg> Find a course
    </a>
</div>

{{-- Stats --}}
<div class="grid grid-4 gap-4 mb-8">
    <x-stat-card label="Enrolled" :value="number_format($stats['enrolled'])" icon="book" tone="brand"/>
    <x-stat-card label="In progress" :value="number_format($stats['in_progress'])" icon="play" tone="info"/>
    <x-stat-card label="Completed" :value="number_format($stats['completed'])" icon="check-circle" tone="success"/>
    <x-stat-card label="Certificates" :value="number_format($stats['certificates'])" icon="award" tone="warning"/>
</div>

<div class="grid gap-6" style="grid-template-columns:1.6fr 1fr;align-items:start">
    {{-- Continue learning --}}
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 style="font-size:1.15rem;margin:0">Continue learning</h2>
            <a href="{{ route('student.learning.index') }}" class="btn btn-ghost btn-sm">View all <svg class="icon icon-sm"><use href="#i-arrow-right"/></svg></a>
        </div>

        @if($continue->isEmpty())
            <div class="card">
                <x-empty-state icon="book" title="No courses in progress"
                    text="Enroll in a course to start building verifiable skills."
                    actionUrl="{{ route('courses.index') }}" actionLabel="Browse catalog"/>
            </div>
        @else
            <div class="flex flex-col gap-4">
                @foreach($continue as $enrollment)
                    <div class="card card-pad">
                        <div class="flex items-start gap-4">
                            <span class="stat-icon brand" style="width:46px;height:46px;flex:none">
                                <svg class="icon"><use href="#i-play"/></svg>
                            </span>
                            <div class="flex-1" style="min-width:0">
                                <div class="flex items-center justify-between gap-3 flex-wrap">
                                    <a href="{{ route('student.learning.show', $enrollment->course) }}" class="fw-7" style="color:var(--text)">{{ $enrollment->course->title }}</a>
                                    <x-status-badge :status="$enrollment->status"/>
                                </div>
                                <div class="text-xs text-muted mt-1">
                                    {{ $enrollment->course->lessons->count() }} lessons · enrolled {{ $enrollment->enrolled_at?->diffForHumans() }}
                                </div>
                                <div class="flex items-center gap-3 mt-3">
                                    <div class="progress flex-1"><div class="progress-bar" style="width:{{ $enrollment->progress_percent }}%"></div></div>
                                    <span class="text-xs fw-7" style="color:var(--text)">{{ $enrollment->progress_percent }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Recent certificates --}}
        <h2 style="font-size:1.15rem" class="mt-8 mb-4">Recent certificates</h2>
        @if($recentCertificates->isEmpty())
            <div class="card">
                <x-empty-state icon="award" title="No certificates yet"
                    text="Complete a course and pass its exam to earn your first QR-verified certificate."/>
            </div>
        @else
            <div class="grid grid-2 gap-4">
                @foreach($recentCertificates as $cert)
                    <a href="{{ route('student.certificates.show', $cert) }}" class="card card-pad flex items-center gap-3 card-hover">
                        <span class="stat-icon {{ $cert->isActive() ? 'success' : 'danger' }}" style="width:42px;height:42px;flex:none">
                            <svg class="icon"><use href="#i-award"/></svg>
                        </span>
                        <span style="min-width:0">
                            <span class="fw-6 text-sm clamp-2" style="color:var(--text);display:block">{{ $cert->course->title }}</span>
                            <span class="text-xs mono text-muted">{{ $cert->certificate_number }}</span>
                        </span>
                        <x-status-badge :status="$cert->status" class="ml-auto"/>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Activity feed --}}
    <div class="card card-pad">
        <div class="flex items-center justify-between mb-4">
            <h2 style="font-size:1.05rem;margin:0">Recent activity</h2>
            <a href="{{ route('jobs.index') }}" class="btn btn-ghost btn-sm">Jobs</a>
        </div>

        @if($notifications->isEmpty())
            <p class="text-sm text-muted">No activity yet. Enroll in a course to get started.</p>
        @else
            <div class="timeline">
                @foreach($notifications as $note)
                    <div class="timeline-item">
                        <div class="ti-title">{{ $note->title }}</div>
                        <div class="ti-meta">{{ \Illuminate\Support\Carbon::parse($note->created_at)->diffForHumans() }}</div>
                        @if($note->url)
                            <a href="{{ $note->url }}" class="text-xs">Open →</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection