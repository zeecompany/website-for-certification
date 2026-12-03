@extends('layouts.app')

@section('title', 'My learning')

@section('content')
<div class="page-head">
    <div>
        <h1>My learning</h1>
        <p class="page-sub">Everything you are enrolled in, with live progress.</p>
    </div>
    <a href="{{ route('courses.index') }}" class="btn btn-primary"><svg class="icon"><use href="#i-plus"/></svg> Browse courses</a>
</div>

<div class="tabs">
    <a class="tab {{ !$status ? 'active' : '' }}" href="{{ route('student.learning.index', request()->only('q')) }}">All</a>
    <a class="tab {{ $status === 'active' ? 'active' : '' }}" href="{{ route('student.learning.index', ['status' => 'active'] + request()->only('q')) }}">In progress</a>
    <a class="tab {{ $status === 'completed' ? 'active' : '' }}" href="{{ route('student.learning.index', ['status' => 'completed'] + request()->only('q')) }}">Completed</a>
    <a class="tab {{ $status === 'refunded' ? 'active' : '' }}" href="{{ route('student.learning.index', ['status' => 'refunded'] + request()->only('q')) }}">Refunded</a>
</div>

<form method="GET" action="{{ route('student.learning.index') }}" class="table-toolbar">
    @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
    <div class="search-box">
        <svg class="icon"><use href="#i-search"/></svg>
        <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search my courses…">
    </div>
    <button class="btn btn-secondary btn-sm" type="submit">Search</button>
</form>

@if($enrollments->isEmpty())
    <div class="card">
        <x-empty-state icon="book" title="Nothing here yet"
            text="Your enrolled courses will appear here."
            actionUrl="{{ route('courses.index') }}" actionLabel="Browse catalog"/>
    </div>
@else
    <div class="grid grid-3 gap-4">
        @foreach($enrollments as $enrollment)
            <div class="card card-hover" style="padding:22px">
                <div class="flex items-start justify-between gap-2 mb-3">
                    <span class="badge">{{ str_replace('_', ' ', ucfirst($enrollment->course->category)) }}</span>
                    <x-status-badge :status="$enrollment->status"/>
                </div>
                <a href="{{ route('student.learning.show', $enrollment->course) }}" class="fw-7 clamp-2" style="color:var(--text);display:block;margin-bottom:10px">
                    {{ $enrollment->course->title }}
                </a>
                <div class="text-xs text-muted mb-3">
                    {{ $enrollment->course->lessons_count }} lessons
                    @if($enrollment->final_grade !== null) · grade {{ number_format((float) $enrollment->final_grade, 1) }}%@endif
                </div>
                <div class="flex items-center gap-3">
                    <div class="progress progress-sm flex-1"><div class="progress-bar" style="width:{{ $enrollment->progress_percent }}%"></div></div>
                    <span class="text-xs fw-7">{{ $enrollment->progress_percent }}%</span>
                </div>
                <a href="{{ route('student.learning.show', $enrollment->course) }}" class="btn btn-secondary btn-sm btn-block mt-4">
                    {{ $enrollment->progress_percent >= 100 ? 'Review course' : 'Continue' }}
                </a>
            </div>
        @endforeach
    </div>
    {{ $enrollments->links() }}
@endif
@endsection