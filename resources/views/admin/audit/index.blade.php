@extends('layouts.app')

@section('title', 'Audit log')

@section('content')
<div class="page-head">
    <div>
        <h1>Audit log</h1>
        <p class="page-sub">Read-only trail of every sensitive action: moderation, payments, roles, permissions, certificates. Entries can never be edited or deleted.</p>
    </div>
</div>

<div class="card mb-6">
    <form method="GET" action="{{ route('admin.audit.index') }}" class="table-toolbar" style="margin:16px">
        <input class="input" name="action" value="{{ request('action') }}" placeholder="Action contains… e.g. payment" style="max-width:240px">
        <select class="select" name="user" style="max-width:240px">
            <option value="">All actors</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}" @selected((string) request('user') === (string) $u->id)>{{ $u->name }} ({{ $u->email }})</option>
            @endforeach
        </select>
        <input class="input" type="date" name="from" value="{{ request('from') }}" style="max-width:170px" aria-label="From date">
        <input class="input" type="date" name="to" value="{{ request('to') }}" style="max-width:170px" aria-label="To date">
        <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-filter"/></svg> Filter</button>
        @if(request()->hasAny(['action', 'user', 'from', 'to']))
            <a class="btn btn-ghost" href="{{ route('admin.audit.index') }}">Reset</a>
        @endif
    </form>
</div>

<div class="table-wrap card">
    <table class="table">
        <thead>
            <tr>
                <th style="width:170px">When</th>
                <th style="width:220px">Action</th>
                <th>Details</th>
                <th style="width:200px">Actor</th>
                <th style="width:130px">IP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="text-xs text-muted">
                        {{ $log->created_at->format('M j, Y H:i') }}
                        <div class="text-faint">{{ $log->created_at->diffForHumans() }}</div>
                    </td>
                    <td><span class="badge badge-info mono" style="font-size:.7rem">{{ $log->action }}</span></td>
                    <td style="font-size:.86rem;color:var(--text-2)">{{ $log->description }}</td>
                    <td>
                        @if($log->user)
                            <div class="cell-title" style="font-size:.84rem">{{ $log->user->name }}</div>
                        @else
                            <span class="text-muted text-sm">System</span>
                        @endif
                    </td>
                    <td class="mono text-xs text-faint">{{ $log->ip_address ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted" style="padding:40px">No audit entries match your filters.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $logs->links() }}
</div>
@endsection