@extends('layouts.app')

@section('title', 'Roles & permissions')

@section('content')
<div class="page-head">
    <div>
        <h1>Roles &amp; permissions</h1>
        <p class="page-sub">Granular permission matrix. Admins implicitly hold every permission. Changes flush the permission cache and are audit-logged immediately.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.roles.update') }}">
    @csrf
    @method('PUT')
    {{-- Guarantees the `permissions` key is present even when nothing is checked. --}}
    <input type="hidden" name="permissions" value="">

    <div class="table-wrap card mb-6">
        <table class="table" style="min-width:760px">
            <thead>
                <tr>
                    <th style="min-width:320px">Permission</th>
                    @foreach($roles as $role)
                        <th class="text-center" style="width:130px">{{ ucfirst($role) }}</th>
                    @endforeach
                    <th class="text-center" style="width:110px">Admin</th>
                </tr>
            </thead>
            <tbody>
                @foreach($catalogue as $permission => $description)
                    <tr>
                        <td>
                            <div class="cell-title mono" style="font-size:.8rem">{{ $permission }}</div>
                            <div class="cell-sub">{{ $description }}</div>
                        </td>
                        @foreach($roles as $role)
                            <td class="text-center">
                                <label class="checkbox" style="justify-content:center">
                                    <input type="checkbox" name="permissions[{{ $role }}|{{ $permission }}]" value="1"
                                           @checked($matrix[$role.'|'.$permission] ?? false)>
                                </label>
                            </td>
                        @endforeach
                        <td class="text-center">
                            <span class="badge badge-success"><svg class="icon icon-sm"><use href="#i-check"/></svg> Always</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between gap-4 flex-wrap">
        <p class="hint" style="margin:0">
            <svg class="icon icon-sm"><use href="#i-info"/></svg>
            Unchecked = revoked. The cache is flushed on save, so changes apply to the next request.
        </p>
        <button class="btn btn-primary btn-lg" type="submit" data-confirm="Save the permission matrix? Changes take effect immediately.">
            <svg class="icon"><use href="#i-check"/></svg> Save matrix
        </button>
    </div>
</form>
@endsection