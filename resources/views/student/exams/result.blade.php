@extends('layouts.app')

@section('title', 'Exam result — '.$attempt->exam->title)

@php
    $percent = (float) $attempt->percent;
    $passed = (bool) $attempt->passed;
    $radius = 52;
    $circumference = 2 * M_PI * $radius;
    $offset = $circumference * (1 - $percent / 100);
@endphp

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('student.exams.index') }}">Exams</a><span class="sep">/</span>
            <span class="current">Result</span>
        </nav>
        <h1 style="font-size:1.35rem">{{ $attempt->exam->title }} — result</h1>
        <p class="page-sub">Submitted {{ $attempt->submitted_at?->diffForHumans() }} · {{ $attempt->exam->course->title }}</p>
    </div>
    <a href="{{ route('student.exams.index') }}" class="btn btn-secondary">Back to exams</a>
</div>

<div class="grid gap-6 mb-6" style="grid-template-columns:auto 1fr;align-items:center">
    <div class="card card-pad text-center">
        <svg class="score-ring {{ $passed ? 'pass' : 'fail' }}" width="130" height="130" viewBox="0 0 130 130">
            <circle class="ring-bg" cx="65" cy="65" r="{{ $radius }}" fill="none" stroke-width="11"/>
            <circle class="ring-val" cx="65" cy="65" r="{{ $radius }}" fill="none" stroke-width="11"
                    stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $offset }}"/>
        </svg>
        <div style="margin-top:-84px;height:52px;display:flex;flex-direction:column;justify-content:center">
            <div class="stat-value" style="font-size:1.6rem">{{ number_format($percent, 1) }}%</div>
        </div>
        <div style="margin-top:44px">
            @if($passed)
                <span class="badge badge-success badge-lg"><svg class="icon icon-sm"><use href="#i-check-circle"/></svg> PASSED</span>
            @else
                <span class="badge badge-danger badge-lg"><svg class="icon icon-sm"><use href="#i-x-circle"/></svg> Not passed</span>
            @endif
        </div>
    </div>

    <div class="card card-pad">
        <div class="grid grid-3 gap-4">
            <div><div class="stat-label">Score</div><div class="stat-value" style="font-size:1.3rem">{{ number_format((float) $attempt->score, 1) }} / {{ number_format((float) $attempt->max_score, 1) }}</div></div>
            <div><div class="stat-label">Pass mark</div><div class="stat-value" style="font-size:1.3rem">{{ $attempt->exam->pass_percent }}%</div></div>
            <div><div class="stat-label">Certificate</div>
                <div class="mt-1">
                    @if($passed)
                        <span class="text-sm fw-6" style="color:var(--success-600)">Eligible — issued when all lessons are 100% complete</span>
                    @else
                        <span class="text-sm text-muted">Not issued — keep learning and retake</span>
                    @endif
                </div>
            </div>
        </div>

        @if(!$passed)
            <div class="divider"></div>
            <p class="text-sm text-muted" style="margin:0">
                Review the answers below, revisit the course lessons, and try again — you have
                {{ max(0, $attempt->exam->max_attempts - $attempt->exam->attempts()->where('user_id', $attempt->user_id)->count()) }} attempt(s) left.
            </p>
        @endif
    </div>
</div>

{{-- Answer review --}}
<div class="panel">
    <div class="card-header"><h3 style="font-size:1rem">Answer review</h3></div>
    @foreach($attempt->exam->questions as $index => $question)
        @php
            $answer = $attempt->answers->firstWhere('question_id', $question->id);
            $correctOption = $question->options->firstWhere('is_correct', true);
            $selected = $answer?->question_option_id ? $question->options->firstWhere('id', $answer->question_option_id) : null;
        @endphp
        <div class="exam-question">
            <div class="eq-head">
                <span class="eq-num" style="{{ $answer?->is_correct ? 'background:var(--success-50);color:var(--success-700)' : 'background:var(--danger-50);color:var(--danger-700)' }}">
                    {{ $index + 1 }}
                </span>
                <span class="eq-text">{{ $question->question_text }}</span>
            </div>
            <div class="eq-options">
                @foreach($question->options as $option)
                    @php
                        $classes = '';
                        if ($option->is_correct) $classes = 'correct';
                        elseif ($selected && $selected->id === $option->id) $classes = 'incorrect';
                    @endphp
                    <div class="eq-option {{ $classes }}" style="cursor:default">
                        @if($option->is_correct)
                            <svg class="icon icon-sm" style="color:var(--success-600)"><use href="#i-check"/></svg>
                        @elseif($selected && $selected->id === $option->id)
                            <svg class="icon icon-sm" style="color:var(--danger-600)"><use href="#i-x"/></svg>
                        @endif
                        <span>{{ $option->option_text }}</span>
                    </div>
                @endforeach
            </div>
            @if($question->explanation)
                <p class="hint" style="margin-top:10px;padding-left:42px"><svg class="icon icon-sm"><use href="#i-info"/></svg> {{ $question->explanation }}</p>
            @endif
        </div>
    @endforeach
</div>
@endsection