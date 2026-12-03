@extends('layouts.app')

@section('title', 'Course moderation')

@section('content')
<div class="page-head">
    <div>
        <h1>Course moderation</h1>
        <p class="page-sub">Approve, reject, unpublish or restore courses. Every decision is audit-logged and the instructor is notified.</p>
    </div>
</div>

<div class="card mb-6">
    <form method="GET" action="{{ route('admin.courses.index') }}" class="table-toolbar" style="margin:16px">
        @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input class="input" name="q" value="{{ request('q') }}" placeholder="Search course or instructor…" style="max-width:300px">
        <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-search"/></svg> Search</button>
    </form>
    <div class="tabs" style="margin:0 16px 16px">
        <a class="tab {{ !$status ? 'active' : '' }}" href="{{ route('admin.courses.index', request()->only('q')) }}">All</a>
        @foreach(\App\Models\Course::STATUSES as $value)
            <a class="tab {{ $status === $value ? 'active' : '' }}"
               href="{{ route('admin.courses.index', array_filter(['status' => $value, 'q' => request('q')])) }}">
                {{ str_replace('_', ' ', ucfirst($value)) }}
            </a>
        @endforeach
    </div>
</div>

<div class="table-wrap card">
    <table class="table">
        <thead>
            <tr>
                <th>Course</th><th>Instructor</th><th>Status</th><th>Students</th><th>Lessons</th><th>Price</th><th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>
                        <div class="cell-title" style="max-width:280px"><span class="truncate" style="display:block">{{ $course->title }}</span></div>
                        <div class="cell-sub">{{ str_replace('_', ' ', ucfirst($course->category)) }} · {{ ucfirst($course->level) }}</div>
                        @if($course->review_note)
                            <div class="text-xs mt-1" style="color:var(--danger-600)"><svg class="icon icon-sm"><use href="#i-alert"/></svg> {{ Str::limit($course->review_note, 90) }}</div>
                        @endif
                    </td>
                    <td>{{ $course->instructor?->name ?? '—' }}</td>
                    <td><x-status-badge :status="$course->status"/></td>
                    <td>{{ number_format($course->enrollments_count) }}</td>
                    <td>{{ $course->lessons_count }}</td>
                    <td>{{ $course->isFree() ? 'Free' : money($course->price) }}</td>
                    <td class="text-right">
                        <div class="btn-group" style="justify-content:flex-end">
                            <a href="{{ route('courses.show', $course->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm" title="Public page"><svg class="icon icon-sm"><use href="#i-external"/></svg></a>

                            @if($course->status === 'pending_review')
                                <form method="POST" action="{{ route('admin.courses.approve', $course) }}">
                                    @csrf
                                    <button class="btn btn-success btn-sm" type="submit" data-confirm="Approve and publish “{{ $course->title }}”? It goes live immediately.">
                                        <svg class="icon icon-sm"><use href="#i-check"/></svg> Approve
                                    </button>
                                </form>
                                <button class="btn btn-danger btn-sm" data-modal="#rejectCourse{{ $course->id }}">Reject</button>

                                <dialog class="modal" id="rejectCourse{{ $course->id }}">
                                    <form method="POST" action="{{ route('admin.courses.reject', $course) }}">
                                        @csrf
                                        <div class="modal-card">
                                            <div class="modal-head">
                                                <h3>Reject course</h3>
                                                <button type="button" class="icon-btn" data-modal-close><svg class="icon"><use href="#i-x"/></svg></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-sm text-muted">“{{ $course->title }}” returns to the instructor as a draft with your note. They see it on their course page and in their notifications.</p>
                                                <div class="form-group mt-3">
                                                    <label class="label" for="reject-note-{{ $course->id }}">Reason <span class="req">*</span></label>
                                                    <textarea class="textarea" id="reject-note-{{ $course->id }}" name="review_note" rows="3" maxlength="1000" required
                                                              placeholder="e.g. Curriculum needs a module on testing; pricing section is unclear."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-foot">
                                                <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                                                <button class="btn btn-danger" type="submit"><svg class="icon"><use href="#i-x"/></svg> Send back to instructor</button>
                                            </div>
                                        </div>
                                    </form>
                                </dialog>
                            @endif

                            @if($course->status === 'published')
                                <form method="POST" action="{{ route('admin.courses.unpublish', $course) }}">
                                    @csrf
                                    <button class="btn btn-ghost btn-sm" type="submit" data-confirm="Unpublish “{{ $course->title }}”? It is taken off the catalog immediately.">Unpublish</button>
                                </form>
                            @endif

                            @if($course->status === 'archived')
                                <form method="POST" action="{{ route('admin.courses.restore', $course) }}">
                                    @csrf
                                    <button class="btn btn-secondary btn-sm" type="submit" data-confirm="Restore “{{ $course->title }}” to the review queue?">Restore to review</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted" style="padding:40px">No courses in this view.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $courses->links() }}
</div>
@endsection