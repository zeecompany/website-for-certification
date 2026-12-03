@extends('layouts.app')

@section('title', 'Edit course')

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('instructor.courses.index') }}">Courses</a><span class="sep">/</span>
            <span class="current">{{ Str::limit($course->title, 40) }}</span>
        </nav>
        <h1 style="font-size:1.35rem">Edit course</h1>
        <p class="page-sub">Current status: <x-status-badge :status="$course->status"/></p>
    </div>
    <div class="btn-group">
        <a href="{{ route('instructor.courses.lessons.index', $course) }}" class="btn btn-secondary"><svg class="icon"><use href="#i-layers"/></svg> Manage lessons</a>
        <a href="{{ route('instructor.courses.exams.index', $course) }}" class="btn btn-secondary"><svg class="icon"><use href="#i-clipboard-check"/></svg> Manage exams</a>
    </div>
</div>

@if($course->status === 'draft' && $course->review_note)
    <div class="alert alert-warning">
        <svg class="icon"><use href="#i-alert"/></svg>
        <span><strong>Reviewer note:</strong> {{ $course->review_note }} — address these points, then resubmit for review.</span>
    </div>
@endif

<div class="grid gap-6" style="grid-template-columns:1.6fr 1fr;align-items:start">
    <div class="card card-pad">
        <form method="POST" action="{{ route('instructor.courses.update', $course) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('instructor.partials.course-form', ['course' => $course])
            <div class="flex gap-3 justify-end mt-6">
                <a href="{{ route('instructor.courses.index') }}" class="btn btn-ghost">Cancel</a>
                <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-check"/></svg> Save changes</button>
            </div>
        </form>
    </div>

    <div class="flex flex-col gap-4">
        <div class="card card-pad">
            <h3 style="font-size:1rem">Course facts</h3>
            <div class="verify-detail-row"><span class="k">Status</span><span class="v"><x-status-badge :status="$course->status"/></span></div>
            <div class="verify-detail-row"><span class="k">Slug</span><span class="v mono text-xs">{{ $course->slug }}</span></div>
            <div class="verify-detail-row"><span class="k">Students</span><span class="v">{{ number_format($course->enrolled_count) }}</span></div>
            <div class="verify-detail-row"><span class="k">Lessons</span><span class="v">{{ $course->lessons()->count() }}</span></div>
            <div class="verify-detail-row"><span class="k">Created</span><span class="v">{{ $course->created_at->format('M j, Y') }}</span></div>
            @if($course->published_at)
                <div class="verify-detail-row"><span class="k">Published</span><span class="v">{{ $course->published_at->format('M j, Y') }}</span></div>
            @endif
        </div>

        @if(in_array($course->status, ['draft', 'archived']))
            <form method="POST" action="{{ route('instructor.courses.submit', $course) }}">
                @csrf
                <button class="btn btn-primary btn-block" type="submit" data-confirm="Submit this course for administrator review?">
                    <svg class="icon"><use href="#i-send"/></svg> Submit for review
                </button>
            </form>
            <p class="hint">Reviewers check course quality, content completeness and pricing before approval.</p>
        @endif

        @if($course->enrollments()->count() === 0)
            <form method="POST" action="{{ route('instructor.courses.destroy', $course) }}" onsubmit="return confirm('Delete this course permanently? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-block btn-sm" type="submit"><svg class="icon"><use href="#i-trash"/></svg> Delete course</button>
            </form>
        @else
            <p class="hint"><svg class="icon icon-sm"><use href="#i-info"/></svg> This course has enrolled students, so it cannot be deleted — archive it instead.</p>
        @endif
    </div>
</div>
@endsection