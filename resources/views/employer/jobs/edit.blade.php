@extends('layouts.app')

@section('title', 'Edit job posting')

@php
    $editable = in_array($jobPosting->status, ['draft', 'pending', 'closed'], true);
@endphp

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('employer.jobs.index') }}">Postings</a><span class="sep">/</span>
            <span class="current">{{ Str::limit($jobPosting->title, 40) }}</span>
        </nav>
        <h1 style="font-size:1.35rem">Edit posting</h1>
        <p class="page-sub">Status: <x-status-badge :status="$jobPosting->status"/> · {{ number_format($jobPosting->applications()->count()) }} applicant(s)</p>
    </div>
    <a href="{{ route('employer.applications.index', ['job' => $jobPosting->id]) }}" class="btn btn-secondary"><svg class="icon"><use href="#i-users"/></svg> View applicants</a>
</div>

@if(!$editable)
    <div class="alert alert-warning">
        <svg class="icon"><use href="#i-lock"/></svg>
        <span><strong>This posting is {{ $jobPosting->status }} and cannot be edited.</strong>
            @if($jobPosting->status === 'open') Close it first to stop accepting applications, then edit. @else Archived postings are read-only. @endif</span>
    </div>
@endif

<div class="grid gap-6" style="grid-template-columns:1.7fr 1fr;align-items:start">
    <div class="card card-pad">
        <form method="POST" action="{{ route('employer.jobs.update', $jobPosting) }}">
            @csrf
            @method('PUT')
            <fieldset @disabled(!$editable) style="border:0;padding:0;margin:0">
                @include('employer.partials.job-form', ['job' => $jobPosting])
            </fieldset>
            @if($editable)
                <div class="flex gap-3 justify-end mt-6">
                    <a href="{{ route('employer.jobs.index') }}" class="btn btn-ghost">Cancel</a>
                    <button class="btn btn-primary" type="submit" name="action" value="save"
                            data-confirm="Save changes to this posting?">
                        <svg class="icon"><use href="#i-check"/></svg> Save changes
                    </button>
                    @if($jobPosting->status === 'closed')
                        <button class="btn btn-secondary" type="submit" name="action" value="resubmit"
                                data-confirm="Save and resubmit this posting for platform review?">
                            <svg class="icon"><use href="#i-send"/></svg> Save &amp; resubmit
                        </button>
                    @endif
                </div>
            @endif
        </form>
    </div>

    <div class="flex flex-col gap-4">
        <div class="card card-pad">
            <h3 style="font-size:1rem">Posting facts</h3>
            <div class="verify-detail-row"><span class="k">Slug</span><span class="v mono text-xs">{{ $jobPosting->slug }}</span></div>
            <div class="verify-detail-row"><span class="k">Public view</span>
                <span class="v">
                    @if($jobPosting->isOpen())
                        <a href="{{ route('jobs.show', $jobPosting->slug) }}" target="_blank" rel="noopener" style="color:var(--brand-600)">Live posting ↗</a>
                    @else
                        Hidden
                    @endif
                </span>
            </div>
            <div class="verify-detail-row"><span class="k">Posted by</span><span class="v">{{ $jobPosting->postedBy?->name ?? '—' }}</span></div>
            <div class="verify-detail-row"><span class="k">Created</span><span class="v">{{ $jobPosting->created_at->format('M j, Y') }}</span></div>
            @if($jobPosting->review_note)
                <div class="verify-detail-row"><span class="k">Reviewer note</span><span class="v" style="color:var(--danger-600)">{{ $jobPosting->review_note }}</span></div>
            @endif
        </div>

        @if($jobPosting->applications()->count() === 0 && in_array($jobPosting->status, ['draft', 'closed', 'pending']))
            <form method="POST" action="{{ route('employer.jobs.destroy', $jobPosting) }}"
                  data-confirm="Delete this posting permanently? Nobody has applied, so this is safe.">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-block btn-sm" type="submit"><svg class="icon"><use href="#i-trash"/></svg> Delete posting</button>
            </form>
        @else
            <p class="hint"><svg class="icon icon-sm"><use href="#i-info"/></svg> This posting has applications, so it can never be deleted — close or archive it instead. Hiring records stay intact.</p>
        @endif
    </div>
</div>
@endsection