@extends('layouts.app')

@section('title', 'Instructor dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Instructor dashboard</h1>
        <p class="page-sub">Your courses, students and earnings — all real numbers from your own records.</p>
    </div>
    <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary"><svg class="icon"><use href="#i-plus"/></svg> New course</a>
</div>

<div class="grid grid-4 gap-4 mb-8">
    <x-stat-card label="Courses" :value="number_format($stats['courses'])" icon="book" tone="brand" :hint="$stats['published'].' published'"/>
    <x-stat-card label="Students" :value="number_format($stats['students'])" icon="users" tone="info"/>
    <x-stat-card label="Revenue" :value="money($stats['revenue'])" icon="trending-up" tone="success" hint="Confirmed payments"/>
    <x-stat-card label="Pending review" :value="number_format(\App\Models\Course::where('instructor_id', auth()->id())->where('status', 'pending_review')->count())" icon="clock" tone="warning"/>
</div>

<div class="grid gap-6" style="grid-template-columns:1.6fr 1fr;align-items:start">
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 style="font-size:1.1rem;margin:0">My courses</h2>
            <a href="{{ route('instructor.courses.index') }}" class="btn btn-ghost btn-sm">Manage all <svg class="icon icon-sm"><use href="#i-arrow-right"/></svg></a>
        </div>

        @if($courses->isEmpty())
            <div class="card">
                <x-empty-state icon="book" title="No courses yet"
                    text="Create your first course — add lessons, set a price, then submit it for review."
                    actionUrl="{{ route('instructor.courses.create') }}" actionLabel="Create course"/>
            </div>
        @else
            <div class="table-wrap card">
                <table class="table">
                    <thead>
                        <tr><th>Course</th><th>Status</th><th>Students</th><th>Lessons</th><th class="text-right"></th></tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                            <tr>
                                <td>
                                    <div class="cell-title truncate" style="max-width:260px">{{ $course->title }}</div>
                                    <div class="cell-sub">{{ $course->isFree() ? 'Free' : money($course->price) }} · {{ str_replace('_', ' ', $course->category) }}</div>
                                </td>
                                <td><x-status-badge :status="$course->status"/></td>
                                <td>{{ number_format($course->enrollments_count) }}</td>
                                <td>{{ $course->lessons_count }}</td>
                                <td class="text-right">
                                    <a href="{{ route('instructor.courses.lessons.index', $course) }}" class="btn btn-ghost btn-sm"><svg class="icon icon-sm"><use href="#i-layers"/></svg> Lessons</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card card-pad">
        <h2 style="font-size:1.05rem;margin-bottom:16px">Recent enrollments</h2>
        @if($recentEnrollments->isEmpty())
            <p class="text-sm text-muted">No enrollments yet. Share your course to get started.</p>
        @else
            <div class="flex flex-col gap-3">
                @foreach($recentEnrollments as $enrollment)
                    <div class="flex items-center gap-3">
                        <span class="avatar avatar-sm">{{ strtoupper(substr($enrollment->user->name, 0, 1)) }}</span>
                        <div class="flex-1" style="min-width:0">
                            <div class="text-sm fw-6 truncate" style="color:var(--text)">{{ $enrollment->user->name }}</div>
                            <div class="text-xs text-muted truncate">{{ $enrollment->course->title }}</div>
                        </div>
                        <span class="text-xs text-faint">{{ $enrollment->enrolled_at?->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection