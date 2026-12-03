@extends('layouts.app')

@section('title', 'User management')

@section('content')
<div class="page-head">
    <div>
        <h1>Users</h1>
        <p class="page-sub">Every account on the platform. Role changes and deactivations are audit-logged and the user is notified.</p>
    </div>
</div>

<div class="card mb-6">
    <form method="GET" action="{{ route('admin.users.index') }}" class="table-toolbar" style="margin:16px">
        <input class="input" name="q" value="{{ request('q') }}" placeholder="Search name, email or username…" style="max-width:300px">
        <select class="select" name="role" style="max-width:180px">
            <option value="">All roles</option>
            @foreach(\App\Models\User::ROLES as $role)
                <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
        <select class="select" name="status" style="max-width:160px">
            <option value="">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="deactivated" @selected(request('status') === 'deactivated')>Deactivated</option>
        </select>
        <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-search"/></svg> Search</button>
        @if(request()->hasAny(['q', 'role', 'status']))
            <a class="btn btn-ghost" href="{{ route('admin.users.index') }}">Reset</a>
        @endif
    </form>
</div>

<div class="table-wrap card">
    <table class="table">
        <thead>
            <tr>
                <th>User</th><th>Role</th><th>Organization</th><th>Joined</th><th>Status</th><th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            @if($user->avatar)
                                <img src="{{ asset('storage/'.$user->avatar) }}" alt="" class="avatar avatar-sm" style="object-fit:cover">
                            @else
                                <span class="avatar avatar-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="cell-title">{{ $user->name }}</div>
                                <div class="cell-sub">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge badge-brand">{{ ucfirst($user->role) }}</span></td>
                    <td>{{ $user->organization?->name ?? '—' }}</td>
                    <td class="text-xs text-muted">{{ $user->created_at->format('M j, Y') }}</td>
                    <td>
                        @if($user->is_active)
                            <span class="badge badge-success"><span class="dot"></span> Active</span>
                        @else
                            <span class="badge badge-danger"><span class="dot"></span> Deactivated</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary btn-sm">Manage</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted" style="padding:40px">No users match your filters.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $users->links() }}
</div>
@endsection