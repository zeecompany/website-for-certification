@extends('layouts.app')

@section('title', 'Certificate registry')

@section('content')
<div class="page-head">
    <div>
        <h1>Certificate registry</h1>
        <p class="page-sub">Every issued credential. Revoking shows the revoked state (with your reason) on the public verification page instantly.</p>
    </div>
</div>

<div class="card mb-6">
    <form method="GET" action="{{ route('admin.certificates.index') }}" class="table-toolbar" style="margin:16px">
        <input class="input" name="q" value="{{ request('q') }}" placeholder="Certificate no., holder or course…" style="max-width:320px">
        <select class="select" name="status" style="max-width:160px">
            <option value="">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="revoked" @selected(request('status') === 'revoked')>Revoked</option>
        </select>
        <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-search"/></svg> Search</button>
        @if(request()->hasAny(['q', 'status']))
            <a class="btn btn-ghost" href="{{ route('admin.certificates.index') }}">Reset</a>
        @endif
    </form>
</div>

<div class="table-wrap card">
    <table class="table">
        <thead>
            <tr>
                <th>Certificate</th><th>Holder</th><th>Course</th><th>Issued</th><th>Status</th><th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($certificates as $cert)
                <tr>
                    <td>
                        <div class="cell-title mono text-xs">{{ $cert->certificate_number }}</div>
                        @if($cert->status === 'revoked' && $cert->revoked_reason)
                            <div class="text-xs mt-1" style="color:var(--danger-600)"><svg class="icon icon-sm"><use href="#i-alert"/></svg> {{ Str::limit($cert->revoked_reason, 80) }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="cell-title">{{ $cert->user->name }}</div>
                        <div class="cell-sub">{{ $cert->user->email }}</div>
                    </td>
                    <td><span class="truncate" style="display:block;max-width:220px">{{ $cert->course->title }}</span></td>
                    <td class="text-xs text-muted">{{ $cert->issued_at?->format('M j, Y') ?? '—' }}</td>
                    <td><x-status-badge :status="$cert->status"/></td>
                    <td class="text-right">
                        <div class="btn-group" style="justify-content:flex-end">
                            <a href="{{ url('/verify/'.$cert->uuid) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm" title="Public verification"><svg class="icon icon-sm"><use href="#i-qr"/></svg></a>

                            @if($cert->status === 'active')
                                <button class="btn btn-danger btn-sm" data-modal="#revokeCert{{ $cert->id }}">Revoke</button>

                                <dialog class="modal" id="revokeCert{{ $cert->id }}">
                                    <form method="POST" action="{{ route('admin.certificates.revoke', $cert) }}">
                                        @csrf
                                        <div class="modal-card">
                                            <div class="modal-head">
                                                <h3>Revoke certificate</h3>
                                                <button type="button" class="icon-btn" data-modal-close><svg class="icon"><use href="#i-x"/></svg></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-warning" style="margin-bottom:14px">
                                                    <svg class="icon"><use href="#i-alert"/></svg>
                                                    <span>The public verification page will immediately show this certificate as <strong>revoked</strong>, with your reason. The holder is notified.</span>
                                                </div>
                                                <div class="form-group">
                                                    <label class="label" for="revoke-reason-{{ $cert->id }}">Reason <span class="req">*</span></label>
                                                    <textarea class="textarea" id="revoke-reason-{{ $cert->id }}" name="revoked_reason" rows="3" maxlength="500" required
                                                              placeholder="Shown publicly — e.g. exam misconduct confirmed after review."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-foot">
                                                <button type="button" class="btn btn-ghost" data-modal-close>Cancel</button>
                                                <button class="btn btn-danger" type="submit"><svg class="icon"><use href="#i-slash"/></svg> Revoke certificate</button>
                                            </div>
                                        </div>
                                    </form>
                                </dialog>
                            @else
                                <form method="POST" action="{{ route('admin.certificates.restore', $cert) }}">
                                    @csrf
                                    <button class="btn btn-secondary btn-sm" type="submit" data-confirm="Restore {{ $cert->certificate_number }}? It will verify as active again.">
                                        <svg class="icon icon-sm"><use href="#i-refresh"/></svg> Restore
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted" style="padding:40px">No certificates match your search.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $certificates->links() }}
</div>
@endsection