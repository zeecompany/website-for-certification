@extends('layouts.app')

@section('title', 'Applications')

@section('content')
<div class="page-head">
    <div>
        <h1>Applications</h1>
        <p class="page-sub">Every applicant is a verified platform account — profiles, CVs and certificates are real records, not convenience uploads.</p>
    </div>
</div>

<div class="card mb-6">
    <form method="GET" action="{{ route('employer.applications.index') }}" class="table-toolbar" style="margin:16px">
        <select class="select" name="job" style="max-width:280px">
            <option value="">All postings</option>
            @foreach($jobs as $job)
                <option value="{{ $job->id }}" @selected((string) request('job') === (string) $job->id)>{{ Str::limit($job->title, 44) }}</option>
            @endforeach
        </select>
        <select class="select" name="status" style="max-width:200px">
            <option value="">All statuses</option>
            @foreach(\App\Models\JobApplication::STATUSES as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-filter"/></svg> Filter</button>
        @if(request()->hasAny(['job', 'status']))
            <a class="btn btn-ghost" href="{{ route('employer.applications.index') }}">Reset</a>
        @endif
    </form>
</div>

@if($applications->isEmpty())
    <div class="card">
        <x-empty-state icon="inbox" title="No applications match"
            text="Adjust your filters — or publish more postings to attract candidates."/>
    </div>
@else
    <div class="table-wrap card">
        <table class="table">
            <thead>
                <tr>
                    <th>Candidate</th><th>Position</th><th>Applied</th><th>Status</th><th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="avatar avatar-sm">{{ strtoupper(substr($app->applicant->name, 0, 1)) }}</span>
                                <div>
                                    <div class="cell-title">{{ $app->applicant->name }}</div>
                                    <div class="cell-sub">{{ Str::limit($app->applicant->headline, 44) }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="truncate" style="display:block;max-width:220px">{{ $app->jobPosting->title }}</span></td>
                        <td class="text-xs text-muted">{{ $app->applied_at?->format('M j, Y') }}</td>
                        <td><x-status-badge :status="$app->status"/></td>
                        <td class="text-right">
                            <a href="{{ route('employer.applications.show', $app) }}" class="btn btn-secondary btn-sm">Review application</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $applications->links() }}
@endif
@endsection