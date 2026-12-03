@extends('layouts.app')

@section('title', 'Admin dashboard')

@php
    $maxEnroll = max(1, collect($enrollmentTrend)->max('value'));
    $maxRevenue = max(1, collect($revenueTrend)->max('value'));
    $roleSegments = [
        ['label' => 'Students', 'value' => $stats['students'], 'color' => '#6366f1'],
        ['label' => 'Instructors', 'value' => $stats['instructors'], 'color' => '#06b6d4'],
        ['label' => 'Employers', 'value' => $stats['employers'], 'color' => '#f59e0b'],
    ];
    $roleTotal = max(1, array_sum(array_column($roleSegments, 'value')));
    $donutRadius = 54;
    $donutCirc = 2 * M_PI * $donutRadius;
    $donutOffset = 0.0;
@endphp

@section('content')
<div class="page-head">
    <div>
        <h1>Platform overview</h1>
        <p class="page-sub">Live KPIs from the production database — every number below is a real record.</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('admin.courses.index', ['status' => 'pending_review']) }}" class="btn btn-secondary">
            <svg class="icon"><use href="#i-book"/></svg> {{ $stats['courses_pending'] }} course{{ $stats['courses_pending'] === 1 ? '' : 's' }} to review
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="btn btn-secondary">
            <svg class="icon"><use href="#i-credit-card"/></svg> {{ $stats['payments_pending'] }} payment{{ $stats['payments_pending'] === 1 ? '' : 's' }} pending
        </a>
    </div>
</div>

<div class="grid grid-4 gap-4 mb-8">
    <x-stat-card label="Registered users" :value="number_format($stats['users'])" icon="users" tone="brand" :hint="$stats['deactivated_users'].' deactivated'"/>
    <x-stat-card label="Published courses" :value="number_format($stats['courses_published'])" icon="book" tone="info" :hint="$stats['courses_pending'].' pending review"'/>
    <x-stat-card label="Open jobs" :value="number_format($stats['jobs_open'])" icon="briefcase" tone="warning" :hint="number_format($stats['applications']).' applications total'"/>
    <x-stat-card label="Confirmed revenue" :value="money($stats['revenue'])" icon="trending-up" tone="success"/>
</div>

{{-- ======================= TRENDS + COMPOSITION ======================= --}}
<div class="grid gap-6 mb-8" style="grid-template-columns:1fr 1fr 320px;align-items:stretch">
    <div class="card chart-card">
        <div class="chart-title">Enrollments — last 14 days</div>
        <div class="chart-sub">New course enrollments per day</div>
        <div class="bar-chart">
            @foreach($enrollmentTrend as $point)
                <div class="bar-col" title="{{ $point['label'] }}: {{ $point['value'] }}">
                    <div class="bar-value">{{ $point['value'] ?: '' }}</div>
                    <div class="bar" style="height:{{ max(2, round($point['value'] / $maxEnroll * 100)) }}%"></div>
                    <div class="bar-label">{{ $point['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card chart-card">
        <div class="chart-title">Revenue — last 14 days</div>
        <div class="chart-sub">Confirmed (paid) payments per day</div>
        <div class="bar-chart">
            @foreach($revenueTrend as $point)
                <div class="bar-col" title="{{ $point['label'] }}: {{ money($point['value']) }}">
                    <div class="bar-value">{{ $point['value'] > 0 ? number_format($point['value'], 0) : '' }}</div>
                    <div class="bar" style="height:{{ max(2, round($point['value'] / $maxRevenue * 100)) }}%"></div>
                    <div class="bar-label">{{ $point['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card chart-card">
        <div class="chart-title">User composition</div>
        <div class="chart-sub">Accounts by role</div>
        <div class="donut-wrap" style="justify-content:center">
            <svg width="140" height="140" viewBox="0 0 140 140">
                <circle cx="70" cy="70" r="{{ $donutRadius }}" fill="none" stroke="var(--surface-3)" stroke-width="16"/>
                @foreach($roleSegments as $seg)
                    @php
                        $frac = $seg['value'] / $roleTotal;
                        $dash = $frac * $donutCirc;
                    @endphp
                    <circle cx="70" cy="70" r="{{ $donutRadius }}" fill="none"
                            stroke="{{ $seg['color'] }}" stroke-width="16"
                            stroke-dasharray="{{ $dash }} {{ $donutCirc - $dash }}"
                            stroke-dashoffset="{{ -$donutOffset }}"
                            transform="rotate(-90 70 70)"/>
                    @php $donutOffset += $dash; @endphp
                @endforeach
                <text x="70" y="66" text-anchor="middle" style="font-size:1.3rem;font-weight:800;fill:var(--text)">{{ number_format($stats['users']) }}</text>
                <text x="70" y="84" text-anchor="middle" style="font-size:.62rem;fill:var(--muted)">USERS</text>
            </svg>
            <div class="donut-legend">
                @foreach($roleSegments as $seg)
                    <div class="lg-row">
                        <span class="lg-dot" style="background:{{ $seg['color'] }}"></span>
                        {{ $seg['label'] }} — <strong style="color:var(--text)">{{ number_format($seg['value']) }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ======================= REVIEW QUEUES ======================= --}}
<div class="grid grid-3 gap-6 mb-8">
    <div class="card">
        <div class="card-header">
            <h3 style="font-size:1rem"><svg class="icon" style="color:var(--warning-500)"><use href="#i-book"/></svg> Courses awaiting review</h3>
            <a href="{{ route('admin.courses.index', ['status' => 'pending_review']) }}" class="btn btn-ghost btn-sm">All</a>
        </div>
        <div class="card-body">
            @forelse($pendingCourses as $course)
                <div class="flex items-center justify-between gap-3 mb-3">
                    <div style="min-width:0">
                        <div class="text-sm fw-6 truncate" style="color:var(--text)">{{ $course->title }}</div>
                        <div class="text-xs text-muted">{{ $course->instructor?->name }} · {{ $course->submitted_at?->diffForHumans() }}</div>
                    </div>
                    <a href="{{ route('admin.courses.index', ['status' => 'pending_review', 'q' => $course->title]) }}" class="btn btn-ghost btn-sm">Review</a>
                </div>
            @empty
                <p class="text-sm text-muted" style="margin:0">Review queue is empty. 🎉</p>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 style="font-size:1rem"><svg class="icon" style="color:var(--brand-500)"><use href="#i-briefcase"/></svg> Jobs awaiting review</h3>
            <a href="{{ route('admin.jobs.index', ['status' => 'pending']) }}" class="btn btn-ghost btn-sm">All</a>
        </div>
        <div class="card-body">
            @forelse($pendingJobs as $job)
                <div class="flex items-center justify-between gap-3 mb-3">
                    <div style="min-width:0">
                        <div class="text-sm fw-6 truncate" style="color:var(--text)">{{ $job->title }}</div>
                        <div class="text-xs text-muted">{{ $job->organization?->name }} · {{ $job->created_at->diffForHumans() }}</div>
                    </div>
                    <a href="{{ route('admin.jobs.index', ['status' => 'pending', 'q' => $job->title]) }}" class="btn btn-ghost btn-sm">Review</a>
                </div>
            @empty
                <p class="text-sm text-muted" style="margin:0">Nothing waiting on job review.</p>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 style="font-size:1rem"><svg class="icon" style="color:var(--success-500)"><use href="#i-credit-card"/></svg> Payments to confirm</h3>
            <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="btn btn-ghost btn-sm">All</a>
        </div>
        <div class="card-body">
            @forelse($pendingPayments as $payment)
                <div class="flex items-center justify-between gap-3 mb-3">
                    <div style="min-width:0">
                        <div class="text-sm fw-6 mono" style="color:var(--text)">{{ $payment->invoice_number }}</div>
                        <div class="text-xs text-muted">{{ money($payment->amount, $payment->currency) }} · {{ $payment->course?->title ? Str::limit($payment->course->title, 28) : '—' }}</div>
                    </div>
                    <a href="{{ route('admin.payments.index', ['q' => $payment->invoice_number]) }}" class="btn btn-ghost btn-sm">Confirm</a>
                </div>
            @empty
                <p class="text-sm text-muted" style="margin:0">No manual payments waiting.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ======================= AUDIT ACTIVITY ======================= --}}
<div class="card">
    <div class="card-header">
        <h3 style="font-size:1rem"><svg class="icon"><use href="#i-shield"/></svg> Latest platform activity</h3>
        <a href="{{ route('admin.audit.index') }}" class="btn btn-ghost btn-sm">Full audit log <svg class="icon icon-sm"><use href="#i-arrow-right"/></svg></a>
    </div>
    <div class="card-body">
        @if($recentAudit->isEmpty())
            <p class="text-sm text-muted" style="margin:0">No activity recorded yet.</p>
        @else
            <div class="timeline">
                @foreach($recentAudit as $log)
                    <div class="timeline-item">
                        <div class="ti-title">
                            <span class="badge">{{ $log->action }}</span>
                            {{ $log->description }}
                        </div>
                        <div class="ti-meta">
                            {{ $log->user?->name ?? 'System' }} · {{ $log->created_at->diffForHumans() }}
                            @if($log->ip_address)· <span class="mono">{{ $log->ip_address }}</span>@endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection