@props(['job'])

@php
    $initials = strtoupper(substr($job->organization?->name ?? 'W', 0, 2));
@endphp

<a href="{{ route('jobs.show', $job->slug) }}" class="card card-hover job-card">
    <div class="flex items-start gap-4">
        <div class="job-logo">
            @if($job->organization?->logo)
                <img src="{{ asset('storage/'.$job->organization->logo) }}" alt="">
            @else
                {{ $initials }}
            @endif
        </div>
        <div class="flex-1" style="min-width:0">
            <div class="flex items-center justify-between gap-3 flex-wrap">
                <div>
                    <div class="job-title">{{ $job->title }}</div>
                    <div class="job-org">{{ $job->organization?->name }} · {{ $job->location }}</div>
                </div>
                @if($job->workplace === 'remote')
                    <span class="badge badge-info"><svg class="icon icon-sm"><use href="#i-globe"/></svg> Remote</span>
                @else
                    <span class="badge">{{ ucfirst($job->workplace) }}</span>
                @endif
            </div>
            <div class="flex items-center gap-3 flex-wrap mt-3">
                <span class="badge">{{ str_replace('_', ' ', ucfirst($job->employment_type)) }}</span>
                <span class="badge">{{ ucfirst($job->experience_level) }} level</span>
                <span class="text-sm fw-6" style="color:var(--success-600)">
                    <svg class="icon icon-sm"><use href="#i-dollar"/></svg> {{ $job->salaryRangeLabel() }}
                </span>
            </div>
            @if($job->posted_at)
                <div class="text-xs text-faint mt-2">Posted {{ $job->posted_at->diffForHumans() }}</div>
            @endif
        </div>
    </div>
</a>