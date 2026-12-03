@extends('layouts.app')

@section('title', 'Application — '.$application->applicant->name)

@php $certificates = $application->applicant->certificates; @endphp

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('employer.applications.index') }}">Applications</a><span class="sep">/</span>
            <span class="current">{{ $application->applicant->name }}</span>
        </nav>
        <h1 style="font-size:1.3rem">{{ $application->applicant->name }}</h1>
        <p class="page-sub">
            Applied for <strong>{{ $application->jobPosting->title }}</strong> ·
            {{ $application->applied_at?->format('F j, Y \a\t H:i') }}
            @if($application->reviewer)
                · last reviewed by {{ $application->reviewer->name }} {{ $application->reviewed_at?->diffForHumans() }}
            @endif
        </p>
    </div>
    <x-status-badge :status="$application->status"/>
</div>

<div class="grid gap-6" style="grid-template-columns:1.7fr 1fr;align-items:start">
    <div class="flex flex-col gap-6">
        @if($application->cover_letter)
            <div class="card card-pad">
                <h3 style="font-size:1.05rem">Cover letter</h3>
                <p style="white-space:pre-wrap;font-size:.92rem;color:var(--text-2);line-height:1.7">{{ $application->cover_letter }}</p>
            </div>
        @endif

        <div class="card card-pad">
            <div class="flex items-center justify-between mb-3 gap-3 flex-wrap">
                <h3 style="font-size:1.05rem">Candidate CV</h3>
                @if($application->cv_file)
                    <a href="{{ route('employer.applications.cv', $application) }}" class="btn btn-primary btn-sm">
                        <svg class="icon"><use href="#i-download"/></svg> Download CV
                    </a>
                @endif
            </div>
            @if($application->cv_file)
                <p class="hint" style="margin:0">CVs are streamed through this authenticated route only — the private storage path is never exposed.</p>
            @else
                <p class="text-sm text-muted" style="margin:0">The candidate did not attach a CV with this application.</p>
            @endif
        </div>

        <div class="card card-pad">
            <h3 style="font-size:1.05rem">Verified certificates on file</h3>
            @if($certificates->isEmpty())
                <p class="text-sm text-muted" style="margin:0">No certificates yet — the candidate has not completed a certified course.</p>
            @else
                <div class="flex flex-col gap-3 mt-2">
                    @foreach($certificates as $cert)
                        <div class="flex items-center gap-3">
                            <span class="verify-seal {{ $cert->isActive() ? 'ok' : 'bad' }}" style="width:38px;height:38px">
                                <svg class="icon icon-sm"><use href="#i-{{ $cert->isActive() ? 'award' : 'slash' }}"/></svg>
                            </span>
                            <div class="flex-1" style="min-width:0">
                                <div class="text-sm fw-6" style="color:var(--text)">{{ $cert->course->title }}</div>
                                <div class="text-xs mono text-muted">{{ $cert->certificate_number }} · issued {{ $cert->issued_at?->format('M Y') }}</div>
                            </div>
                            <a class="btn btn-ghost btn-sm" href="{{ url('/verify/'.$cert->uuid) }}" target="_blank" rel="noopener">Verify ↗</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="flex flex-col gap-4">
        <div class="card card-pad">
            <h3 style="font-size:1.05rem">Candidate profile</h3>
            <div class="verify-detail-row"><span class="k">Headline</span><span class="v">{{ $application->applicant->headline ?: '—' }}</span></div>
            <div class="verify-detail-row"><span class="k">Bio</span><span class="v clamp-2" style="max-width:260px">{{ $application->applicant->bio ?: '—' }}</span></div>
            <div class="verify-detail-row"><span class="k">Email</span><span class="v text-xs">{{ $application->applicant->email }}</span></div>
            <div class="verify-detail-row"><span class="k">Member since</span><span class="v">{{ $application->applicant->created_at->format('M Y') }}</span></div>
        </div>

        <div class="card card-pad">
            <h3 style="font-size:1.05rem">Update status</h3>
            <form method="POST" action="{{ route('employer.applications.status', $application) }}">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="label" for="status-select">Application status</label>
                    <select class="select" id="status-select" name="status" required>
                        @foreach([
                            \App\Models\JobApplication::STATUS_REVIEWING => 'Reviewing',
                            \App\Models\JobApplication::STATUS_SHORTLISTED => 'Shortlisted',
                            \App\Models\JobApplication::STATUS_REJECTED => 'Rejected',
                            \App\Models\JobApplication::STATUS_HIRED => 'Hired',
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected($application->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="hint">The candidate is notified in-app and by email on every change. All transitions are audit-logged.</p>
                </div>
                <button class="btn btn-primary btn-block" type="submit"
                        data-confirm="Update this applicant's status? They will be notified immediately.">
                    <svg class="icon"><use href="#i-check"/></svg> Update status
                </button>
            </form>
        </div>
    </div>
</div>
@endsection