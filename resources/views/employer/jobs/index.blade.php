@extends('layouts.app')

@section('title', 'Job postings')

@section('content')
<div class="page-head">
    <div>
        <h1>Job postings</h1>
        <p class="page-sub">Postings appear on the public job board only after a platform administrator approves them.</p>
    </div>
    <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary"><svg class="icon"><use href="#i-plus"/></svg> New posting</a>
</div>

<div class="tabs">
    <a class="tab {{ !request('status') ? 'active' : '' }}" href="{{ route('employer.jobs.index') }}">All</a>
    @foreach(\App\Models\JobPosting::STATUSES as $value)
        <a class="tab {{ request('status') === $value ? 'active' : '' }}"
           href="{{ route('employer.jobs.index', ['status' => $value]) }}">{{ str_replace('_', ' ', ucfirst($value)) }}</a>
    @endforeach
</div>

@if($jobs->isEmpty())
    <div class="card">
        <x-empty-state icon="briefcase" title="No postings in this view"
            text="Create your first job posting to start receiving applications."
            actionUrl="{{ route('employer.jobs.create') }}" actionLabel="Post a job"/>
    </div>
@else
    <div class="table-wrap card">
        <table class="table">
            <thead>
                <tr>
                    <th>Position</th><th>Status</th><th>Applicants</th><th>Type</th><th>Location</th><th>Expires</th><th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $job)
                    <tr>
                        <td>
                            <div class="cell-title" style="max-width:260px"><span class="truncate" style="display:block">{{ $job->title }}</span></div>
                            <div class="cell-sub">{{ $job->salaryRangeLabel() }}</div>
                        </td>
                        <td><x-status-badge :status="$job->status"/></td>
                        <td>{{ number_format($job->applications_count) }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($job->employment_type)) }}</td>
                        <td>{{ $job->location }}</td>
                        <td>{{ $job->expires_at?->format('M j, Y') ?? '—' }}</td>
                        <td class="text-right">
                            <div class="btn-group" style="justify-content:flex-end">
                                <a href="{{ route('employer.applications.index', ['job' => $job->id]) }}" class="btn btn-ghost btn-sm" title="Applicants"><svg class="icon icon-sm"><use href="#i-users"/></svg></a>
                                <a href="{{ route('employer.jobs.edit', $job) }}" class="btn btn-ghost btn-sm" title="Edit"><svg class="icon icon-sm"><use href="#i-edit"/></svg></a>
                                @if($job->status === 'pending')
                                    <form method="POST" action="{{ route('employer.jobs.withdraw', $job) }}">
                                        @csrf
                                        <button class="btn btn-ghost btn-sm" type="submit" data-confirm="Withdraw “{{ $job->title }}” from review? It returns to draft.">Withdraw</button>
                                    </form>
                                @endif
                                @if($job->status === 'open')
                                    <form method="POST" action="{{ route('employer.jobs.close', $job) }}">
                                        @csrf
                                        <button class="btn btn-ghost btn-sm" type="submit" data-confirm="Close “{{ $job->title }}”? No new applications will be accepted.">Close</button>
                                    </form>
                                @endif
                                @if(in_array($job->status, ['draft', 'closed']))
                                    <form method="POST" action="{{ route('employer.jobs.archive', $job) }}">
                                        @csrf
                                        <button class="btn btn-ghost btn-sm" type="submit" data-confirm="Archive this posting? It will be hidden from all lists.">Archive</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $jobs->links() }}
@endif
@endsection