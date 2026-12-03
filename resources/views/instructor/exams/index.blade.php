@extends('layouts.app')

@section('title', 'Exams — '.$course->title)

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('instructor.courses.index') }}">Courses</a><span class="sep">/</span>
            <a href="{{ route('instructor.courses.edit', $course) }}">{{ Str::limit($course->title, 34) }}</a><span class="sep">/</span>
            <span class="current">Exams</span>
        </div>
        <h1 style="font-size:1.3rem">Certification exams</h1>
        <p class="page-sub">Students must pass the course exam (plus 100% lessons) to earn their certificate.</p>
    </div>
</div>

<div class="grid gap-6" style="grid-template-columns:1.5fr 1fr;align-items:start">
    <div>
        @if($exams->isEmpty())
            <div class="card">
                <x-empty-state icon="clipboard-check" title="No exams yet"
                    text="Create an exam, add questions, then publish it. Students see it automatically once published."/>
            </div>
        @else
            <div class="flex flex-col gap-4">
                @foreach($exams as $exam)
                    <div class="card card-pad">
                        <div class="flex items-start justify-between gap-3 flex-wrap">
                            <div>
                                <div class="fw-7" style="color:var(--text)">{{ $exam->title }}</div>
                                <div class="text-xs text-muted mt-1">
                                    {{ $exam->questions_count }} questions · {{ $exam->duration_minutes }} min ·
                                    pass {{ $exam->pass_percent }}% · max {{ $exam->max_attempts }} attempts
                                </div>
                            </div>
                            <x-status-badge :status="$exam->status"/>
                        </div>
                        <div class="btn-group mt-4">
                            <a href="{{ route('instructor.exams.edit', $exam) }}" class="btn btn-secondary btn-sm"><svg class="icon icon-sm"><use href="#i-edit"/></svg> Builder</a>
                            @if($exam->status === 'draft')
                                <form method="POST" action="{{ route('instructor.exams.publish', $exam) }}">
                                    @csrf
                                    <button class="btn btn-success btn-sm" type="submit" data-confirm="Publish “{{ $exam->title }}”? Students will be able to take it immediately.">
                                        <svg class="icon icon-sm"><use href="#i-check"/></svg> Publish
                                    </button>
                                </form>
                            @endif
                            @if($exam->status === 'published')
                                <form method="POST" action="{{ route('instructor.exams.archive', $exam) }}">
                                    @csrf
                                    <button class="btn btn-ghost btn-sm" type="submit" data-confirm="Archive this exam?">Archive</button>
                                </form>
                            @endif
                            @if($exam->attempts()->count() === 0)
                                <form method="POST" action="{{ route('instructor.exams.destroy', $exam) }}"
                                      data-confirm="Delete this exam and all its questions?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost btn-sm" style="color:var(--danger-600)"><svg class="icon icon-sm"><use href="#i-trash"/></svg></button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="card card-pad" style="position:sticky;top:88px">
        <h3 style="font-size:1.05rem">Create a new exam</h3>
        <p class="text-xs text-muted">You will be taken to the question builder right after.</p>
        <form method="POST" action="{{ route('instructor.courses.exams.store', $course) }}" class="mt-4">
            @csrf
            <div class="form-group">
                <label class="label" for="exam-title">Exam title <span class="req">*</span></label>
                <input class="input" id="exam-title" name="title" maxlength="180" required placeholder="e.g. Final Certification Exam">
                @error('title')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="label" for="exam-duration">Duration (minutes) <span class="req">*</span></label>
                <input class="input" id="exam-duration" name="duration_minutes" type="number" min="5" max="300" value="{{ old('duration_minutes', 30) }}" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="label" for="exam-pass">Pass mark (%) <span class="req">*</span></label>
                    <input class="input" id="exam-pass" name="pass_percent" type="number" min="1" max="100" value="{{ old('pass_percent', 70) }}" required>
                </div>
                <div class="form-group">
                    <label class="label" for="exam-attempts">Max attempts <span class="req">*</span></label>
                    <input class="input" id="exam-attempts" name="max_attempts" type="number" min="1" max="10" value="{{ old('max_attempts', 3) }}" required>
                </div>
            </div>
            <button class="btn btn-primary btn-block" type="submit"><svg class="icon"><use href="#i-plus"/></svg> Create exam</button>
        </form>
    </div>
</div>
@endsection