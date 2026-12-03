@extends('layouts.app')

@section('title', $course->title.' — Learning')

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('student.learning.index') }}">My learning</a><span class="sep">/</span>
            <span class="current">{{ Str::limit($course->title, 48) }}</span>
        </nav>
        <h1 style="font-size:1.35rem">{{ $course->title }}</h1>
    </div>
    @if($certificate)
        <a href="{{ route('student.certificates.show', $certificate) }}" class="btn btn-success">
            <svg class="icon"><use href="#i-award"/></svg> View certificate
        </a>
    @endif
</div>

<div class="lesson-layout">
    {{-- ============================ PLAYER ============================ --}}
    <div>
        <div class="card" style="overflow:hidden;padding:0">
            <div class="player-frame">
                @php
                    $embed = $current?->embedUrl();
                    $isDirectFile = $embed && preg_match('/\.(mp4|webm|mov)(\?.*)?$/i', $embed);
                @endphp

                @if($current && $current->video_file)
                    <video controls preload="metadata" src="{{ asset('storage/'.$current->video_file) }}">
                        Your browser does not support embedded video.
                    </video>
                @elseif($embed && !$isDirectFile)
                    <iframe src="{{ $embed }}" title="{{ $current->title }}"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; picture-in-picture"
                            allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                @elseif($embed && $isDirectFile)
                    <video controls preload="metadata" src="{{ $embed }}">
                        Your browser does not support embedded video.
                    </video>
                @else
                    <div class="player-placeholder">
                        <svg class="icon"><use href="#i-file-text"/></svg>
                        <div style="font-size:.9rem">Text lesson — read the material below</div>
                    </div>
                @endif
            </div>

            <div class="card-pad">
                <div class="flex items-center justify-between gap-3 flex-wrap">
                    <div>
                        <h2 style="font-size:1.15rem;margin-bottom:4px">
                            @if($current)<span class="text-xs text-faint" style="margin-right:8px">LESSON {{ $current->position }}/{{ $lessons->count() }}</span>@endif
                            {{ $current?->title ?? 'No lessons yet' }}
                        </h2>
                        @if($current && $current->duration_minutes)
                            <span class="text-xs text-muted flex items-center gap-1"><svg class="icon icon-sm"><use href="#i-clock"/></svg> {{ $current->duration_minutes }} min</span>
                        @endif
                    </div>

                    @if($current)
                        <div class="btn-group">
                            @if(!in_array($current->id, $completedIds, true))
                                <form method="POST" action="{{ route('student.learning.complete', [$course, $current]) }}">
                                    @csrf
                                    <button class="btn btn-success btn-sm" type="submit">
                                        <svg class="icon"><use href="#i-check"/></svg> Mark complete
                                    </button>
                                </form>
                            @else
                                <span class="badge badge-success badge-lg"><svg class="icon icon-sm"><use href="#i-check"/></svg> Completed</span>
                            @endif

                            @if($nextLesson)
                                <a class="btn btn-secondary btn-sm" href="{{ route('student.learning.show', ['course' => $course->slug, 'lesson' => $nextLesson->id]) }}">
                                    Next lesson <svg class="icon"><use href="#i-arrow-right"/></svg>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                @if($current && $current->content)
                    <div class="divider"></div>
                    <div style="white-space:pre-line;color:var(--text-2);font-size:.92rem">{{ $current->content }}</div>
                @endif

                @if($current && $current->pdf_file)
                    <div class="divider"></div>
                    <a class="btn btn-secondary btn-sm" href="{{ asset('storage/'.$current->pdf_file) }}" target="_blank" rel="noopener">
                        <svg class="icon"><use href="#i-download"/></svg> Download lesson resource (PDF)
                    </a>
                @endif
            </div>
        </div>

        {{-- Exam CTA --}}
        @if($exam)
            <div class="card card-pad mt-6">
                <div class="flex items-center gap-4 flex-wrap">
                    <span class="stat-icon warning" style="width:46px;height:46px;flex:none"><svg class="icon"><use href="#i-clipboard-check"/></svg></span>
                    <div class="flex-1" style="min-width:200px">
                        <div class="fw-7" style="color:var(--text)">{{ $exam->title }}</div>
                        <div class="text-xs text-muted">
                            Pass mark {{ $exam->pass_percent }}% · {{ $exam->duration_minutes }} min · {{ $attemptsRemaining }} of {{ $exam->max_attempts }} attempts left
                        </div>
                    </div>
                    <a href="{{ route('student.exams.show', $exam) }}" class="btn {{ $enrollment->progress_percent >= 100 ? 'btn-primary' : 'btn-secondary' }} btn-sm">
                        {{ $enrollment->progress_percent >= 100 ? 'Take the exam' : 'Preview exam rules' }}
                    </a>
                </div>
                @if($enrollment->progress_percent < 100)
                    <p class="hint mt-3">Complete 100% of the lessons to unlock certification eligibility.</p>
                @endif
            </div>
        @endif
    </div>

    {{-- =========================== SIDEBAR ============================ --}}
    <div class="flex flex-col gap-4">
        <div class="card card-pad">
            <div class="flex items-center justify-between mb-2">
                <span class="fw-6 text-sm">Course progress</span>
                <span class="fw-7 text-sm">{{ $enrollment->progress_percent }}%</span>
            </div>
            <div class="progress"><div class="progress-bar" style="width:{{ $enrollment->progress_percent }}%"></div></div>
            <div class="text-xs text-muted mt-2">
                {{ count($completedIds) }} of {{ $lessons->count() }} lessons · status: {{ ucfirst(str_replace('_', ' ', $enrollment->status)) }}
            </div>
        </div>

        <div class="card" style="overflow:hidden">
            <div class="card-header"><h3 style="font-size:.95rem">Lessons</h3></div>
            <div class="lesson-list-panel">
                @forelse($lessons as $lesson)
                    <a class="lesson-row {{ $current && $current->id === $lesson->id ? 'active' : '' }} {{ in_array($lesson->id, $completedIds, true) ? 'done' : '' }}"
                       href="{{ route('student.learning.show', ['course' => $course->slug, 'lesson' => $lesson->id]) }}">
                        <span class="lr-check"><svg class="icon"><use href="#i-check"/></svg></span>
                        <span class="lr-title truncate">{{ $lesson->title }}</span>
                        <span class="lr-dur">{{ $lesson->duration_minutes }}m</span>
                    </a>
                @empty
                    <div class="card-body"><p class="text-sm text-muted" style="margin:0">No lessons published yet.</p></div>
                @endforelse
            </div>
        </div>

        @if($enrollment->final_grade !== null)
            <div class="card card-pad">
                <div class="stat-label">Best exam result</div>
                <div class="stat-value">{{ number_format((float) $enrollment->final_grade, 1) }}%</div>
            </div>
        @endif
    </div>
</div>
@endsection