@extends('layouts.app')

@section('title', 'My courses')

@section('content')
<div class="page-head">
    <div>
        <h1>My courses</h1>
        <p class="page-sub">Create, edit and submit courses. New courses start as drafts — submit them for administrator review.</p>
    </div>
    <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary"><svg class="icon"><use href="#i-plus"/></svg> New course</a>
</div>

<div class="tabs">
    <a class="tab {{ !request('status') ? 'active' : '' }}" href="{{ route('instructor.courses.index') }}">All</a>
    @foreach(['draft' => 'Drafts', 'pending_review' => 'Pending review', 'published' => 'Published', 'archived' => 'Archived'] as $value => $label)
        <a class="tab {{ request('status') === $value ? 'active' : '' }}" href="{{ route('instructor.courses.index', ['status' => $value]) }}">{{ $label }}</a>
    @endforeach
</div>

@if($courses->isEmpty())
    <div class="card">
        <x-empty-state icon="book" title="No courses in this view"
            text="Adjust the filter or create a new course."
            actionUrl="{{ route('instructor.courses.create') }}" actionLabel="Create course"/>
    </div>
@else
    <div class="table-wrap card">
        <table class="table">
            <thead>
                <tr>
                    <th>Course</th><th>Status</th><th>Students</th><th>Lessons</th><th>Rating</th><th>Price</th><th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                    <tr>
                        <td>
                            <div class="cell-title" style="max-width:280px" ><span class="truncate" style="display:block">{{ $course->title }}</span></div>
                            <div class="cell-sub">{{ str_replace('_', ' ', ucfirst($course->category)) }} · {{ ucfirst($course->level) }}</div>
                            @if($course->status === 'draft' && $course->review_note)
                                <div class="text-xs mt-1" style="color:var(--danger-600)"><svg class="icon icon-sm"><use href="#i-alert"/></svg> Reviewer: {{ Str::limit($course->review_note, 80) }}</div>
                            @endif
                        </td>
                        <td><x-status-badge :status="$course->status"/></td>
                        <td>{{ number_format($course->enrollments_count) }}</td>
                        <td>{{ $course->lessons_count }}</td>
                        <td>@if($course->average_rating)<span class="rating" style="font-size:.78rem"><svg class="icon icon-sm"><use href="#i-star"/></svg> {{ number_format((float) $course->average_rating, 1) }}</span>@else<span class="text-faint">—</span>@endif</td>
                        <td>{{ $course->isFree() ? 'Free' : money($course->price) }}</td>
                        <td class="text-right">
                            <div class="btn-group" style="justify-content:flex-end">
                                <a href="{{ route('instructor.courses.lessons.index', $course) }}" class="btn btn-ghost btn-sm" title="Lessons"><svg class="icon icon-sm"><use href="#i-layers"/></svg></a>
                                <a href="{{ route('instructor.courses.exams.index', $course) }}" class="btn btn-ghost btn-sm" title="Exams"><svg class="icon icon-sm"><use href="#i-clipboard-check"/></svg></a>
                                <a href="{{ route('instructor.courses.edit', $course) }}" class="btn btn-ghost btn-sm" title="Edit"><svg class="icon icon-sm"><use href="#i-edit"/></svg></a>
                                @if(in_array($course->status, ['draft', 'archived']))
                                    <form method="POST" action="{{ route('instructor.courses.submit', $course) }}">
                                        @csrf
                                        <button class="btn btn-secondary btn-sm" type="submit" data-confirm="Submit “{{ $course->title }}” for administrator review?">Submit for review</button>
                                    </form>
                                @endif
                                @if($course->status === 'published')
                                    <form method="POST" action="{{ route('instructor.courses.archive', $course) }}">
                                        @csrf
                                        <button class="btn btn-ghost btn-sm" type="submit" data-confirm="Archive this course? It will be hidden from the catalog.">Archive</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $courses->links() }}
@endif
@endsection