@extends('layouts.app')

@section('title', 'Job moderation')

@section('content')
<div class="page-head">
    <div>
        <h1>Job moderation</h1>
        <p class="page-sub">Approve postings for the public job board, send weak ones back, or close live postings.</p>
    </div>
</div>

<div class="card mb-6">
    <form method="GET" action="{{ route('admin.jobs.index') }}" class="table-toolbar" style="margin:16px">
        @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input class="input" name="q" value="{{ request('q') }}" placeholder="Search job or organization…" style="max-width:300px">
        <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-search"/></svg> Search</button>
    </form>
    <div class="tabs" style="margin:0 16px 16px">
        <a class="tab {{ !$status ? 'active' : '' }}" href="{{ route('admin.jobs.index', request()->only('q')) }}">All</a>
        @foreach(\App\Models\JobPosting::STATUSES as $value)
            <a class="tab {{ $status === $value ? 'active' : '' }}"
               href="{{ route('admin.jobs.index', array_filter(['status' => $value, 'q' => request('q')])) }}">
                {{ str_replace('_', ' ', ucfirst($value)) }}
            </a>
        @endforeach
    </div>
</div>

<div class="table-wrap card">
    <table class="table">
        <thead>
            <tr>
                <th>Position</th><th>Organization</th><th>Status</th><th>Applicants</th><th>Type</th><th>Posted</th><th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jobs as $job)
                <tr>
                    <td>
                        <div class="cell-title" style="max-width:260px"><span class="truncate" style="display:block">{{ $job->title }}</span></div>
                        <div class="cell-sub">{{ $job->location }} · {{ $job->salaryRangeLabel() }}</div>
                        @if($job->review_note)
                            <div class="text-xs mt-1" style="color:var(--danger-600)"><svg class="icon icon-sm"><use href="#i-alert"/></svg> {{ Str::limit($job->review_note, 90) }}</div>
                        @endif
                    </td>
                    <td>{{ $job->organization?->name ?? '—' }}</td>
                    <td><x-status-badge :status="$job->status"/></td>
                    <td>{{ number_format($job->applications_count) }}</td>
                    <td>{{ str_replace('_', ' ', ucfirst($job->employment_type)) }}</td>
                    <td class="text-xs text-muted">{{ $job->posted_at?->format('M j, Y') ?? $job->created_at->format('M j, Y') }}</td>
                    <td class="text-right">
                        <div class="btn-group" style="justify-content:flex-end">
                            @if($job->status === 'open')
                                <a href="{{ route('jobs.show', $job->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm" title="Public page"><svg class="icon icon-sm"><use href="#i-external"/></svg></a>
                            @endif

                            @if($job->status === 'pending')
                                <form method="POST" action="{{ route('admin.jobs.approve', $job) }}">
                                    @csrf
                                    <button class="btn btn-success btn-sm" type="submit" data-confirm="Approve “{{ $job->title }}”? It goes live on the public job board.">
                                        <svg class="icon icon-sm"><use href="#i-check"/></svg> Approve
                                    </button>
                                </form>
                                <button class="btn btn-danger btn-sm" data-modal="#rejectJob{{ $job->id }}">Reject</button>

                                <dialog class="modal" id="rejectJob{{ $job->id }}">
                                    <form method="POST" action="{{ route('admin.jobs.reject', $job) }}">
                                        @csrf
                                        <div class="modal-card">
                                            <div class="modal-head">
                                                <h3>Reject posting</h3>
                                                <button type="button" class="icon-btn" data-modal-close><svg class="icon"><use href="#i-x"/></svg></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-sm text-muted">“{{ $job->title }}” returns to the employer as a draft with your note.</p>
                                                <div class="form-group mt-3">
                                                    <label class="label" for="reject-job-note-{{ $job->id }}">Reason <span class="req">*</span></label>
                                                    <textarea class="textarea" id="reject-job-note-{{ $job->id }}" name="review_note" rows="3" maxlength="1000" required
                                                              placeholder="e.g. Salary range missing; description too vague for the job board."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-foot">
                                                <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                                                <button class="btn btn-danger" type="submit"><svg class="icon"><use href="#i-x"/></svg> Send back</button>
                                            </div>
                                        </div>
                                    </form>
                                </dialog>
                            @endif

                            @if($job->status === 'open')
                                <form method="POST" action="{{ route('admin.jobs.close', $job) }}">
                                    @csrf
                                    <button class="btn btn-ghost btn-sm" type="submit" data-confirm="Close “{{ $job->title }}”? No new applications will be accepted.">Close</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted" style="padding:40px">No postings in this view.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $jobs->links() }}
</div>
@endsection