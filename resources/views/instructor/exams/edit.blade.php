@extends('layouts.app')

@section('title', 'Exam builder — '.$exam->title)

@php
    $questions = $exam->questions;                       // loaded with options by the controller
    $totalPoints = (int) $questions->sum('points');
    $locked = $exam->attempts()->exists();               // attempts freeze the question set
@endphp

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('instructor.courses.index') }}">Courses</a><span class="sep">/</span>
            <a href="{{ route('instructor.courses.edit', $exam->course) }}">{{ Str::limit($exam->course->title, 30) }}</a><span class="sep">/</span>
            <span class="current">Exam builder</span>
        </nav>
        <h1 style="font-size:1.3rem">{{ $exam->title }}</h1>
        <p class="page-sub">
            <x-status-badge :status="$exam->status"/> ·
            {{ $questions->count() }} question{{ $questions->count() === 1 ? '' : 's' }} ·
            {{ $totalPoints }} pt{{ $totalPoints === 1 ? '' : 's' }} total
        </p>
    </div>
    @if($exam->status === 'draft')
        <form method="POST" action="{{ route('instructor.exams.publish', $exam) }}">
            @csrf
            <button class="btn btn-primary" type="submit"
                    data-confirm="{{ $questions->count() ? 'Publish this exam? Students can take it immediately.' : 'This exam has no questions yet. Publish anyway?' }}">
                <svg class="icon"><use href="#i-check"/></svg> Publish exam
            </button>
        </form>
    @else
        <span class="badge badge-lg">Published — question set is frozen</span>
    @endif
</div>

@if($locked)
    <div class="alert alert-warning">
        <svg class="icon"><use href="#i-lock"/></svg>
        <span><strong>Questions are locked:</strong> students have already started or completed this exam, so the question set can no longer change. Exam settings below remain editable.</span>
    </div>
@endif

<div class="grid gap-6" style="grid-template-columns:1.7fr 1fr;align-items:start">
    {{-- ==================== QUESTION SET ==================== --}}
    <div>
        <form method="POST" action="{{ route('instructor.exams.questions.save', $exam) }}">
            @csrf

            <div class="panel mb-6" id="questionsContainer">
                @foreach($questions as $index => $question)
                    <div class="qb-item" data-q-index="{{ $index }}">
                        <div class="flex items-center justify-between mb-3">
                            <span class="qb-num">{{ $index + 1 }}</span>
                            @unless($locked)
                                <div class="btn-group">
                                    <button type="button" class="btn btn-ghost btn-sm" data-remove-question title="Remove question">
                                        <svg class="icon icon-sm"><use href="#i-trash"/></svg>
                                    </button>
                                </div>
                            @endunless
                        </div>
                        <div class="form-group">
                            <input class="input" name="questions[{{ $index }}][question_text]" value="{{ $question->question_text }}"
                                   maxlength="2000" placeholder="Question text" required>
                        </div>
                        <div class="qb-options">
                            @foreach($question->options as $optIndex => $option)
                                <div class="qb-option">
                                    <label class="checkbox" title="Mark as the correct answer">
                                        <input type="radio" name="questions[{{ $index }}][correct]" value="{{ $optIndex }}" @checked($option->is_correct) required>
                                    </label>
                                    <input class="input" name="questions[{{ $index }}][options][{{ $optIndex }}][option_text]"
                                           value="{{ $option->option_text }}" maxlength="500" placeholder="Answer option {{ $optIndex + 1 }}" required>
                                    @unless($locked)
                                        <button type="button" class="btn btn-ghost btn-sm" data-remove-option title="Remove option">
                                            <svg class="icon icon-sm"><use href="#i-x"/></svg>
                                        </button>
                                    @endunless
                                </div>
                            @endforeach
                        </div>
                        @unless($locked)
                            <button type="button" class="btn btn-ghost btn-sm mt-2" data-add-option>
                                <svg class="icon icon-sm"><use href="#i-plus"/></svg> Add option
                            </button>
                        @endunless
                        <div class="form-group mt-3" style="margin-bottom:0">
                            <input class="input" name="questions[{{ $index }}][explanation]" value="{{ $question->explanation }}"
                                   maxlength="2000" placeholder="Explanation shown in the result review (optional)">
                        </div>
                        <div class="mt-2">
                            <label class="label" style="display:inline-flex;align-items:center;gap:8px">Points
                                <input class="input" style="width:90px" type="number" name="questions[{{ $index }}][points]"
                                       value="{{ $question->points }}" min="1" max="100" required>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>

            <template id="questionTemplate">
                <div class="qb-item">
                    <div class="flex items-center justify-between mb-3">
                        <span class="qb-num">0</span>
                        <div class="btn-group">
                            <button type="button" class="btn btn-ghost btn-sm" data-remove-question title="Remove question">
                                <svg class="icon icon-sm"><use href="#i-trash"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <input class="input" name="questions[__INDEX__][question_text]" maxlength="2000" placeholder="Question text" required>
                    </div>
                    <div class="qb-options">
                        <div class="qb-option">
                            <label class="checkbox" title="Mark as the correct answer">
                                <input type="radio" name="questions[__INDEX__][correct]" value="0" required>
                            </label>
                            <input class="input" name="questions[__INDEX__][options][0][option_text]" maxlength="500" placeholder="Answer option 1" required>
                            <button type="button" class="btn btn-ghost btn-sm" data-remove-option title="Remove option">
                                <svg class="icon icon-sm"><use href="#i-x"/></svg>
                            </button>
                        </div>
                        <div class="qb-option">
                            <label class="checkbox" title="Mark as the correct answer">
                                <input type="radio" name="questions[__INDEX__][correct]" value="1" required>
                            </label>
                            <input class="input" name="questions[__INDEX__][options][1][option_text]" maxlength="500" placeholder="Answer option 2" required>
                            <button type="button" class="btn btn-ghost btn-sm" data-remove-option title="Remove option">
                                <svg class="icon icon-sm"><use href="#i-x"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-ghost btn-sm mt-2" data-add-option>
                        <svg class="icon icon-sm"><use href="#i-plus"/></svg> Add option
                    </button>
                    <div class="form-group mt-3" style="margin-bottom:0">
                        <input class="input" name="questions[__INDEX__][explanation]" maxlength="2000" placeholder="Explanation shown in the result review (optional)">
                    </div>
                    <div class="mt-2">
                        <label class="label" style="display:inline-flex;align-items:center;gap:8px">Points
                            <input class="input" style="width:90px" type="number" name="questions[__INDEX__][points]" value="1" min="1" max="100" required>
                        </label>
                    </div>
                </div>
            </template>

            @unless($locked)
                <div class="flex gap-3 items-center mb-6">
                    <button type="button" class="btn btn-secondary" data-add-question>
                        <svg class="icon"><use href="#i-plus"/></svg> Add question
                    </button>
                    <button class="btn btn-primary" type="submit" data-confirm="Save the complete question set? Previous questions are replaced atomically.">
                        <svg class="icon"><use href="#i-check"/></svg> Save questions
                    </button>
                    <span class="hint">1–30 questions · 2–6 options each · exactly one correct option per question.</span>
                </div>
            @endunless
        </form>
    </div>

    {{-- ==================== SETTINGS + SUMMARY ==================== --}}
    <div class="flex flex-col gap-4" style="position:sticky;top:88px">
        <div class="card card-pad">
            <h3 style="font-size:1.05rem">Exam settings</h3>
            <form method="POST" action="{{ route('instructor.exams.update', $exam) }}" class="mt-3">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="label" for="set-title">Exam title <span class="req">*</span></label>
                    <input class="input" id="set-title" name="title" value="{{ old('title', $exam->title) }}" maxlength="180" required>
                </div>
                <div class="form-group">
                    <label class="label" for="set-description">Description <span class="text-muted text-xs">(optional)</span></label>
                    <textarea class="textarea" id="set-description" name="description" rows="2" maxlength="2000">{{ old('description', $exam->description) }}</textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="label" for="set-duration">Duration (min) <span class="req">*</span></label>
                        <input class="input" id="set-duration" name="duration_minutes" type="number" min="5" max="300"
                               value="{{ old('duration_minutes', $exam->duration_minutes) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="label" for="set-pass">Pass mark (%) <span class="req">*</span></label>
                        <input class="input" id="set-pass" name="pass_percent" type="number" min="1" max="100"
                               value="{{ old('pass_percent', $exam->pass_percent) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="label" for="set-attempts">Max attempts <span class="req">*</span></label>
                    <input class="input" id="set-attempts" name="max_attempts" type="number" min="1" max="10"
                           value="{{ old('max_attempts', $exam->max_attempts) }}" required>
                </div>
                <button class="btn btn-secondary btn-block" type="submit"><svg class="icon"><use href="#i-check"/></svg> Save settings</button>
            </form>
        </div>

        <div class="card card-pad">
            <h3 style="font-size:1.05rem">Live summary</h3>
            <div class="verify-detail-row"><span class="k">Questions</span><span class="v">{{ $questions->count() }}</span></div>
            <div class="verify-detail-row"><span class="k">Total points</span><span class="v">{{ $totalPoints }}</span></div>
            <div class="verify-detail-row"><span class="k">Duration</span><span class="v">{{ $exam->duration_minutes }} min</span></div>
            <div class="verify-detail-row"><span class="k">Pass mark</span><span class="v">{{ $exam->pass_percent }}%</span></div>
            <div class="verify-detail-row"><span class="k">Attempts taken</span><span class="v">{{ $exam->attempts()->count() }}</span></div>
            @php $avg = $exam->attempts()->avg('percent'); @endphp
            <div class="verify-detail-row"><span class="k">Average score</span><span class="v">{{ $avg !== null ? number_format((float) $avg, 1).'%' : '—' }}</span></div>
            @if($exam->status === 'published')
                <form method="POST" action="{{ route('instructor.exams.archive', $exam) }}" class="mt-3">
                    @csrf
                    <button class="btn btn-ghost btn-block btn-sm" type="submit" data-confirm="Archive this exam? Students will no longer see it.">
                        <svg class="icon"><use href="#i-archive"/></svg> Archive exam
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection