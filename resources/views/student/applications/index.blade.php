@extends('layouts.app')

@section('title', 'My applications')

@section('content')
<div class="page-head">
    <div>
        <h1>My job applications</h1>
        <p class="page-sub">Track the status of every application you have submitted.</p>
    </div>
    <a href="{{ route('jobs.index') }}" class="btn btn-primary"><svg class="icon"><use href="#i-search"/></svg> Find more jobs</a>
</div>

@if($applications->isEmpty())
    <div class="card">
        <x-empty-state icon="briefcase" title="No applications yet"
            text="Apply to open roles — your profile and certificates travel with every application."
            actionUrl="{{ route('jobs.index') }}" actionLabel="Browse job board"/>
    </div>
@else
    <div class="table-wrap card">
        <table class="table">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Employer</th>
                    <th>Location</th>
                    <th>Applied</th>
                    <th>Status</th>
                    <th class="text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                    <tr>
                        <td>
                            <div class="cell-title">{{ $app->jobPosting->title }}</div>
                            <div class="cell-sub">{{ str_replace('_', ' ', ucfirst($app->jobPosting->employment_type)) }} · {{ ucfirst($app->jobPosting->workplace) }}</div>
                        </td>
                        <td>{{ $app->jobPosting->organization?->name }}</td>
                        <td>{{ $app->jobPosting->location }}</td>
                        <td>{{ $app->applied_at?->format('M j, Y') ?? '—' }}</td>
                        <td><x-status-badge :status="$app->status"/></td>
                        <td class="text-right">
                            @if($app->jobPosting->isOpen())
                                <a href="{{ route('jobs.show', $app->jobPosting->slug) }}" class="btn btn-ghost btn-sm">View posting</a>
                            @else
                                <span class="text-xs text-faint">Posting closed</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $applications->links() }}
@endif
@endsection