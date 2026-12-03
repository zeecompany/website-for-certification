@extends('layouts.app')

@section('title', 'Manage user — '.$user->name)

@section('content')
<div class="page-head">
    <div>
        <nav class="breadcrumb" style="margin-bottom:8px">
            <a href="{{ route('admin.users.index') }}">Users</a><span class="sep">/</span>
            <span class="current">{{ $user->name }}</span>
        </nav>
        <h1 style="font-size:1.3rem">{{ $user->name }}</h1>
        <p class="page-sub">{{ $user->email }} · joined {{ $user->created_at->format('F j, Y') }} · last login {{ $user->last_login_at?->diffForHumans() ?? 'never' }}</p>
    </div>
    <div class="btn-group">
        @if($user->is_active)
            <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                  data-confirm="{{ $user->id === auth()->id() ? '' : 'Deactivate this account? The user will be signed out and blocked from logging in.' }}">
                @csrf
                <button class="btn btn-danger" type="submit" @disabled($user->id === auth()->id())>
                    <svg class="icon"><use href="#i-slash"/></svg> Deactivate account
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.users.toggle', $user) }}" data-confirm="Reactivate this account?">
                @csrf
                <button class="btn btn-success" type="submit"><svg class="icon"><use href="#i-check"/></svg> Reactivate account</button>
            </form>
        @endif
    </div>
</div>

<div class="grid gap-6" style="grid-template-columns:1fr 1.4fr;align-items:start">
    <div class="flex flex-col gap-6">
        <div class="card card-pad">
            <h3 style="font-size:1.05rem">Account</h3>
            <div class="verify-detail-row"><span class="k">Status</span>
                <span class="v">
                    @if($user->is_active)<span class="badge badge-success"><span class="dot"></span> Active</span>
                    @else<span class="badge badge-danger"><span class="dot"></span> Deactivated</span>@endif
                </span>
            </div>
            <div class="verify-detail-row"><span class="k">Email verified</span><span class="v">{{ $user->email_verified_at?->format('M j, Y') ?? 'No' }}</span></div>
            <div class="verify-detail-row"><span class="k">Phone</span><span class="v">{{ $user->phone ?: '—' }}</span></div>
            <div class="verify-detail-row"><span class="k">Organization</span><span class="v">{{ $user->organization?->name ?? '—' }}</span></div>
            <div class="verify-detail-row"><span class="k">Headline</span><span class="v">{{ $user->headline ?: '—' }}</span></div>
        </div>

        <div class="card card-pad">
            <h3 style="font-size:1.05rem">Change role</h3>
            @if($user->id === auth()->id())
                <p class="hint" style="margin:0"><svg class="icon icon-sm"><use href="#i-info"/></svg> You cannot change your own role.</p>
            @else
                <form method="POST" action="{{ route('admin.users.role', $user) }}" class="mt-3">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="label" for="role-select">Platform role</label>
                        <select class="select" id="role-select" name="role" required>
                            @foreach(\App\Models\User::ROLES as $role)
                                <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                        <p class="hint">The user is notified in-app. All role changes are audit-logged.</p>
                    </div>
                    <button class="btn btn-primary btn-block" type="submit"
                            data-confirm="Change {{ $user->name }}'s role? Their dashboard access changes immediately.">
                        <svg class="icon"><use href="#i-check"/></svg> Update role
                    </button>
                </form>
            @endif
        </div>

        <div class="card card-pad">
            <h3 style="font-size:1.05rem">Recent payments</h3>
            @if($user->payments->isEmpty())
                <p class="text-sm text-muted" style="margin:0">No payments on this account.</p>
            @else
                @foreach($user->payments as $payment)
                    <div class="verify-detail-row">
                        <span class="k mono text-xs">{{ $payment->invoice_number }}</span>
                        <span class="v">{{ money($payment->amount, $payment->currency) }} <x-status-badge :status="$payment->status"/></span>
                    </div>
                @endforeach
                <a href="{{ route('admin.payments.index', ['q' => $user->email]) }}" class="btn btn-ghost btn-sm mt-2">Full ledger ↗</a>
            @endif
        </div>
    </div>

    <div class="flex flex-col gap-6">
        <div class="card">
            <div class="card-header"><h3 style="font-size:1rem">Courses taught <span class="text-muted text-xs">({{ $user->coursesTaught->count() }})</span></h3></div>
            <div class="card-body">
                @if($user->coursesTaught->isEmpty())
                    <p class="text-sm text-muted" style="margin:0">Not an instructor (or has no courses).</p>
                @else
                    @foreach($user->coursesTaught as $course)
                        <div class="verify-detail-row">
                            <span class="k truncate" style="max-width:280px">{{ $course->title }}</span>
                            <span class="v"><x-status-badge :status="$course->status"/> · {{ $course->enrollments_count }} enrolled</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 style="font-size:1rem">Certificates <span class="text-muted text-xs">({{ $user->certificates->count() }})</span></h3></div>
            <div class="card-body">
                @if($user->certificates->isEmpty())
                    <p class="text-sm text-muted" style="margin:0">No certificates issued to this user.</p>
                @else
                    @foreach($user->certificates as $cert)
                        <div class="verify-detail-row">
                            <span class="k truncate" style="max-width:240px">{{ $cert->course->title }}</span>
                            <span class="v mono text-xs">{{ $cert->certificate_number }} <x-status-badge :status="$cert->status"/></span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 style="font-size:1rem">Audit activity involving this user</h3></div>
            <div class="card-body">
                @if($auditLogs->isEmpty())
                    <p class="text-sm text-muted" style="margin:0">No audit entries reference this account yet.</p>
                @else
                    <div class="timeline">
                        @foreach($auditLogs as $log)
                            <div class="timeline-item">
                                <div class="ti-title"><span class="badge">{{ $log->action }}</span> {{ $log->description }}</div>
                                <div class="ti-meta">{{ $log->user?->name ?? 'System' }} · {{ $log->created_at->diffForHumans() }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection