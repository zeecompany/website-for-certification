@extends('layouts.public')

@section('title', 'Job board — '.$siteName)

@section('content')
<section class="section" style="padding-top:56px">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Careers</span>
            <h1 style="margin-bottom:8px">International job board</h1>
            <p class="section-sub" style="margin-bottom:0">Every posting is reviewed by our team. Remote, hybrid and onsite roles from verified employers.</p>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('jobs.index') }}" class="card card-pad mb-8">
            <div class="grid gap-3" style="grid-template-columns:2fr 1fr 1fr 1fr 1fr auto">
                <div class="search-box">
                    <svg class="icon"><use href="#i-search"/></svg>
                    <input class="input" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Job title, company, keyword…">
                </div>
                <input class="input" type="text" name="location" value="{{ $filters['location'] ?? '' }}" placeholder="Location">
                <select class="select" name="type">
                    <option value="">Any type</option>
                    @foreach(['full_time' => 'Full-time', 'part_time' => 'Part-time', 'contract' => 'Contract', 'internship' => 'Internship'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select class="select" name="workplace">
                    <option value="">Any workplace</option>
                    @foreach(['onsite' => 'Onsite', 'remote' => 'Remote', 'hybrid' => 'Hybrid'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['workplace'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select class="select" name="level">
                    <option value="">Any level</option>
                    @foreach(['entry' => 'Entry', 'mid' => 'Mid', 'senior' => 'Senior', 'lead' => 'Lead'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['level'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-filter"/></svg> Search</button>
            </div>
        </form>

        <div class="text-sm text-muted mb-4">
            <strong style="color:var(--text)">{{ number_format($jobs->total()) }}</strong> open role{{ $jobs->total() === 1 ? '' : 's' }}
        </div>

        @if($jobs->isEmpty())
            <x-empty-state icon="search" title="No jobs match your search"
                text="Try broader keywords, or clear the filters to see every open role."
                actionUrl="{{ route('jobs.index') }}" actionLabel="Clear filters"/>
        @else
            <div class="flex flex-col gap-4">
                @foreach($jobs as $job)
                    <x-job-card :job="$job"/>
                @endforeach
            </div>
            {{ $jobs->links() }}
        @endif
    </div>
</section>
@endsection