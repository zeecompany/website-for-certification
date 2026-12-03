@extends('layouts.app')

@section('title', 'Employer dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Employer dashboard</h1>
        <p class="page-sub">{{ $organization->name }} — all data below is scoped strictly to your organisation.</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('employer.company.edit') }}" class="btn btn-secondary"><svg class="icon"><use href="#i-building"/></svg> Company profile</a>
        <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary"><svg class="icon"><use href="#i-plus"/></svg> Post a job</a>
    </div>
</div>

<div class="grid grid-4 gap-4 mb-8">
    <x-stat-card label="Open postings" :value="number_format($stats['jobs_open'])" icon="briefcase" tone="brand"/>
    <x-stat-card label="Pending review" :value="number_format($stats['jobs_pending'])" icon="clock" tone="warning" hint="Awaiting admin approval"/>
    <x-stat-card label="Total applications" :value="number_format($stats['applications'])" icon="users" tone="info"/>
    <x-stat-card label="New applications" :value="number_format($stats['applications_new'])" icon="inbox" tone="brand" hint="Waiting for first review"/>
</div>

<div class="grid gap-6" style="grid-template-columns:1.6fr 1fr;align-items:start">
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 style="font-size:1.1rem;margin:0">Recent applications</h2>
            <a href="{{ route('employer.applications.index') }}" class="btn btn-ghost btn-sm">View all <svg class="icon icon-sm"><use href="#i-arrow-right"/></svg></a>
        </div>

        @if($recentApplications->isEmpty())
            <div class="card">
                <x-empty-state icon="inbox" title="No applications yet"
                    text="Publish a job posting — applicants appear here the moment they apply."/>
            </div>
        @else
            <div class="table-wrap card">
                <table class="table">
                    <thead>
                        <tr><th>Candidate</th><th>Position</th><th>Applied</th><th>Status</th><th class="text-right"></th></tr>
                    </thead>
                    <tbody>
                        @foreach($recentApplications as $app)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="avatar avatar-sm">{{ strtoupper(substr($app->applicant->name, 0, 1)) }}</span>
                                        <div>
                                            <div class="cell-title">{{ $app->applicant->name }}</div>
                                            <div class="cell-sub">{{ Str::limit($app->applicant->headline, 40) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="truncate" style="display:block;max-width:200px">{{ $app->jobPosting->title }}</span></td>
                                <td class="text-xs text-muted">{{ $app->applied_at?->diffForHumans() }}</td>
                                <td><x-status-badge :status="$app->status"/></td>
                                <td class="text-right">
                                    <a href="{{ route('employer.applications.show', $app) }}" class="btn btn-ghost btn-sm">Review</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card card-pad">
        <div class="flex items-center justify-between mb-4">
            <h2 style="font-size:1.05rem;margin:0">My postings</h2>
            <a href="{{ route('employer.jobs.index') }}" class="btn btn-ghost btn-sm">Manage</a>
        </div>
        @if($jobs->isEmpty())
            <p class="text-sm text-muted">No job postings yet.</p>
        @else
            <div class="flex flex-col gap-3">
                @foreach($jobs as $job)
                    <div class="flex items-center justify-between gap-3">
                        <div style="min-width:0">
                            <div class="text-sm fw-6 truncate" style="color:var(--text)">{{ $job->title }}</div>
                            <div class="text-xs text-muted">{{ number_format($job->applications_count) }} applicants · {{ $job->location }}</div>
                        </div>
                        <x-status-badge :status="$job->status"/>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection