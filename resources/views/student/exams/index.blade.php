@extends('layouts.app')

@section('title', 'Exams')

@section('content')
<div class="page-head">
    <div>
        <h1>Certification exams</h1>
        <p class="page-sub">Exams for the courses you are enrolled in. Passing unlocks your QR-verified certificate.</p>
    </div>
</div>

@if($exams->isEmpty())
    <div class="card">
        <x-empty-state icon="clipboard-check" title="No exams available"
            text="Exams appear here once you are enrolled in a course that has one."
            actionUrl="{{ route('student.learning.index') }}" actionLabel="My courses"/>
    </div>
@else
    <div class="table-wrap card">
        <table class="table">
            <thead>
                <tr>
                    <th>Exam</th>
                    <th>Course</th>
                    <th>Questions</th>
                    <th>Duration</th>
                    <th>Pass mark</th>
                    <th>Attempts</th>
                    <th>Best result</th>
                    <th class="text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($exams as $exam)
                    <tr>
                        <td>
                            <div class="cell-title">{{ $exam->title }}</div>
                            @if($exam->passed)
                                <span class="badge badge-success mt-1"><svg class="icon icon-sm"><use href="#i-check"/></svg> Passed</span>
                            @endif
                        </td>
                        <td class="truncate" style="max-width:220px">{{ $exam->course->title }}</td>
                        <td>{{ $exam->questions_count }}</td>
                        <td>{{ $exam->duration_minutes }} min</td>
                        <td>{{ $exam->pass_percent }}%</td>
                        <td>{{ $exam->attempts_remaining }} / {{ $exam->max_attempts }} left</td>
                        <td>
                            @if($exam->best_percent !== null)
                                <strong>{{ number_format((float) $exam->best_percent, 1) }}%</strong>
                            @else
                                <span class="text-faint">—</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($exam->attempts_remaining > 0)
                                <a href="{{ route('student.exams.show', $exam) }}" class="btn btn-primary btn-sm"
                                   data-confirm="{{ $exam->passed ? 'Review this exam?' : 'Start the exam? The timer begins immediately.' }}">
                                    {{ $exam->passed ? 'Review' : ($exam->attempts_used > 0 ? 'Retake' : 'Start') }}
                                </a>
                            @else
                                <span class="badge badge-danger">No attempts left</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection