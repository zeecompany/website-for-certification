@extends('layouts.app')

@section('title', 'Lessons — '.$course->title)

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('instructor.courses.index') }}">Courses</a><span class="sep">/</span>
            <a href="{{ route('instructor.courses.edit', $course) }}">{{ Str::limit($course->title, 34) }}</a><span class="sep">/</span>
            <span class="current">Lessons</span>
        </nav>
        <h1 style="font-size:1.3rem">Lessons — {{ Str::limit($course->title, 44) }}</h1>
        <p class="page-sub">
            {{ $lessons->count() }} lesson{{ $lessons->count() === 1 ? '' : 's' }} ·
            total {{ $lessons->sum('duration_minutes') }} min ·
            status: <x-status-badge :status="$course->status"/>
        </p>
    </div>
    <button class="btn btn-primary" data-modal="#addLessonModal"><svg class="icon"><use href="#i-plus"/></svg> Add lesson</button>
</div>

@if($lessons->isEmpty())
    <div class="card">
        <x-empty-state icon="layers" title="No lessons yet"
            text="Lessons hold the video, text and PDF resources students work through. Add your first one."
            actionLabel="Add lesson"/>
    </div>
@else
    <div class="table-wrap card">
        <table class="table" id="lessonsTable">
            <thead>
                <tr>
                    <th style="width:44px">#</th>
                    <th>Lesson</th>
                    <th>Media</th>
                    <th>Duration</th>
                    <th>Preview</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lessons as $lesson)
                    <tr>
                        <td class="text-muted">{{ $lesson->position }}</td>
                        <td>
                            <div class="cell-title">{{ $lesson->title }}</div>
                            @if($lesson->content)<div class="cell-sub">Has text content</div>@endif
                        </td>
                        <td>
                            <div class="flex gap-1">
                                @if($lesson->video_file || $lesson->video_url)
                                    <span class="badge badge-info" title="Video"><svg class="icon icon-sm"><use href="#i-play"/></svg></span>
                                @endif
                                @if($lesson->pdf_file)
                                    <span class="badge" title="PDF resource"><svg class="icon icon-sm"><use href="#i-file-text"/></svg></span>
                                @endif
                                @if(!$lesson->video_file && !$lesson->video_url && !$lesson->pdf_file && !$lesson->content)
                                    <span class="badge badge-warning">Empty</span>
                                @endif
                            </div>
                        </td>
                        <td>{{ $lesson->duration_minutes }} min</td>
                        <td>{{ $lesson->is_preview ? 'Yes' : '—' }}</td>
                        <td class="text-right">
                            <div class="btn-group" style="justify-content:flex-end">
                                <form method="POST" action="{{ route('instructor.courses.lessons.move', [$course, $lesson]) }}">
                                    @csrf
                                    <input type="hidden" name="direction" value="up">
                                    <button class="btn btn-ghost btn-sm" title="Move up" @disabled($loop->first)><svg class="icon icon-sm"><use href="#i-chevron-up"/></svg></button>
                                </form>
                                <form method="POST" action="{{ route('instructor.courses.lessons.move', [$course, $lesson]) }}">
                                    @csrf
                                    <input type="hidden" name="direction" value="down">
                                    <button class="btn btn-ghost btn-sm" title="Move down" @disabled($loop->last)><svg class="icon icon-sm"><use href="#i-chevron-down"/></svg></button>
                                </form>
                                <button class="btn btn-ghost btn-sm" data-modal="#editLesson{{ $lesson->id }}" title="Edit"><svg class="icon icon-sm"><use href="#i-edit"/></svg></button>
                                <form method="POST" action="{{ route('instructor.courses.lessons.destroy', [$course, $lesson]) }}"
                                      data-confirm="Delete “{{ $lesson->title }}”? Student progress for this lesson will be removed.">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost btn-sm" title="Delete" style="color:var(--danger-600)"><svg class="icon icon-sm"><use href="#i-trash"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- ======================= ADD LESSON MODAL ======================= --}}
<dialog class="modal" id="addLessonModal">
    <form method="POST" action="{{ route('instructor.courses.lessons.store', $course) }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-card">
            <div class="modal-head">
                <h3>Add lesson</h3>
                <button type="button" class="icon-btn" data-modal-close><svg class="icon"><use href="#i-x"/></svg></button>
            </div>
            <div class="modal-body">
                @include('instructor.partials.lesson-fields', ['lesson' => null])
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-check"/></svg> Add lesson</button>
            </div>
        </div>
    </form>
</dialog>

{{-- ======================= EDIT MODALS ============================ --}}
@foreach($lessons as $lesson)
    <dialog class="modal" id="editLesson{{ $lesson->id }}">
        <form method="POST" action="{{ route('instructor.courses.lessons.update', [$course, $lesson]) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-card">
                <div class="modal-head">
                    <h3>Edit lesson</h3>
                    <button type="button" class="icon-btn" data-modal-close><svg class="icon"><use href="#i-x"/></svg></button>
                </div>
                <div class="modal-body">
                    @include('instructor.partials.lesson-fields', ['lesson' => $lesson])
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                    <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-check"/></svg> Save lesson</button>
                </div>
            </div>
        </form>
    </dialog>
@endforeach
@endsection