@extends('layouts.app')

@section('title', $exam->title.' — Exam')

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('student.exams.index') }}">Exams</a><span class="sep">/</span>
            <span class="current">{{ Str::limit($exam->title, 40) }}</span>
        </nav>
        <h1 style="font-size:1.3rem">{{ $exam->title }}</h1>
        <p class="page-sub">{{ $exam->course->title }} · {{ $questions->count() }} questions · pass mark {{ $exam->pass_percent }}%</p>
    </div>
    <div class="text-right">
        <div class="text-xs text-muted mb-1">Time remaining</div>
        <div class="exam-timer" data-exam-timer="{{ $attempt->expires_at?->toIso8601String() }}">--:--</div>
    </div>
</div>

<div class="alert alert-info">
    <svg class="icon"><use href="#i-info"/></svg>
    <span>
        Answer every question, then submit once. Grading is automatic and server-side.
        The timer keeps running even if you close this page — your attempt auto-submits when time expires.
    </span>
</div>

<form method="POST" action="{{ route('student.exams.submit', $attempt) }}" id="examSubmitForm">
    @csrf

    <div class="panel mb-6">
        @foreach($questions as $index => $question)
            <div class="exam-question">
                <div class="eq-head">
                    <span class="eq-num">{{ $index + 1 }}</span>
                    <span class="eq-text">{{ $question->question_text }} <span class="text-xs text-faint">( {{ $question->points }} pt{{ $question->points == 1 ? '' : 's' }} )</span></span>
                </div>
                <div class="eq-options">
                    @foreach($question->options as $option)
                        <label class="eq-option">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" required>
                            <span>{{ $option->option_text }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="flex items-center justify-between gap-4 flex-wrap">
        <p class="text-sm text-muted" style="margin:0">
            You can answer all questions before submitting. Unanswered questions count as incorrect.
        </p>
        <button class="btn btn-primary btn-lg" type="submit"
                data-confirm="Submit your answers now? You cannot change them afterwards.">
            <svg class="icon"><use href="#i-check"/></svg> Submit exam
        </button>
    </div>
</form>
@endsection