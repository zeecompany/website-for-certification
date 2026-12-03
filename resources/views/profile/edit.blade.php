@extends('layouts.app')

@section('title', 'Profile settings')

@section('content')
<div class="page-head">
    <div>
        <h1>Profile settings</h1>
        <p class="page-sub">Your profile powers your public learner card, job applications and instructor pages.</p>
    </div>
</div>

<div class="grid gap-6" style="grid-template-columns:1.6fr 1fr;align-items:start">
    <div class="card card-pad">
        <h2 style="font-size:1.05rem;margin-bottom:16px">Personal details</h2>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label class="label" for="pf-name">Full name <span class="req">*</span></label>
                    <input class="input @error('name') is-invalid @enderror" id="pf-name" name="name" maxlength="120" required
                           value="{{ old('name', $user->name) }}">
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="label" for="pf-username">Username <span class="text-muted text-xs">(optional, for your public profile)</span></label>
                    <input class="input" id="pf-username" name="username" maxlength="40" value="{{ old('username', $user->username) }}"
                           placeholder="letters, numbers, dashes, underscores">
                    @error('username')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="label" for="pf-email">Email <span class="req">*</span></label>
                    <input class="input @error('email') is-invalid @enderror" id="pf-email" name="email" type="email" maxlength="190" required
                           value="{{ old('email', $user->email) }}">
                    @error('email')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="label" for="pf-phone">Phone</label>
                    <input class="input" id="pf-phone" name="phone" maxlength="32" value="{{ old('phone', $user->phone) }}">
                </div>
            </div>

            <div class="form-group">
                <label class="label" for="pf-headline">Headline <span class="text-muted text-xs">(shown on applications — max 160 chars)</span></label>
                <input class="input" id="pf-headline" name="headline" maxlength="160"
                       value="{{ old('headline', $user->headline) }}" placeholder="e.g. Backend Engineer · Laravel &amp; AWS">
            </div>

            <div class="form-group">
                <label class="label" for="pf-bio">Short bio <span class="text-muted text-xs">(max 2000 chars)</span></label>
                <textarea class="textarea" id="pf-bio" name="bio" rows="4" maxlength="2000">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="form-group">
                <label class="label" for="pf-avatar">Avatar <span class="text-muted text-xs">(JPG/PNG/WebP, max 4 MB)</span></label>
                <label class="file-drop" for="pf-avatar">
                    <svg class="icon fd-icon"><use href="#i-upload"/></svg>
                    <span>Click to upload a new avatar</span>
                    <input type="file" id="pf-avatar" name="avatar" accept="image/jpeg,image/png,image/webp" data-file-preview="#avatarPreview">
                </label>
                @error('avatar')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="flex justify-end mt-4">
                <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-check"/></svg> Save profile</button>
            </div>
        </form>
    </div>

    <div class="flex flex-col gap-6">
        <div class="card card-pad text-center">
            @if($user->avatar)
                <img id="avatarPreview" src="{{ asset('storage/'.$user->avatar) }}" alt=""
                     style="width:96px;height:96px;border-radius:50%;object-fit:cover;margin:0 auto 12px">
            @else
                <span class="avatar avatar-xl" id="avatarPreview" style="margin:0 auto 12px">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            @endif
            <div class="fw-7" style="color:var(--text)">{{ $user->name }}</div>
            <div class="text-xs text-muted">{{ $user->headline ?: 'No headline yet' }}</div>
            <div class="mt-2"><span class="badge badge-brand">{{ ucfirst($user->role) }}</span></div>
            @if($user->email_verified_at)
                <p class="hint mt-3"><svg class="icon icon-sm" style="color:var(--success-600)"><use href="#i-check-circle"/></svg> Email verified</p>
            @else
                <p class="hint mt-3" style="color:var(--warning-600)"><svg class="icon icon-sm"><use href="#i-alert"/></svg> Email not verified</p>
            @endif
        </div>

        <div class="card card-pad">
            <h2 style="font-size:1.05rem;margin-bottom:6px">Change password</h2>
            <p class="hint" style="margin-bottom:14px">Minimum 8 characters with upper &amp; lower case letters and a number.</p>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="label" for="pw-current">Current password <span class="req">*</span></label>
                    <input class="input @error('current_password') is-invalid @enderror" id="pw-current" name="current_password" type="password" required>
                    @error('current_password')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="label" for="pw-new">New password <span class="req">*</span></label>
                    <input class="input @error('password') is-invalid @enderror" id="pw-new" name="password" type="password" required>
                    @error('password')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="label" for="pw-confirm">Confirm new password <span class="req">*</span></label>
                    <input class="input" id="pw-confirm" name="password_confirmation" type="password" required>
                </div>
                <button class="btn btn-secondary btn-block" type="submit" data-confirm="Change your password now?">
                    <svg class="icon"><use href="#i-lock"/></svg> Update password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection