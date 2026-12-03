@extends('layouts.auth')

@section('title', 'Choose a new password')

@section('content')
    <h1 style="font-size:1.6rem;margin-bottom:6px">Choose a new password</h1>
    <p class="text-muted text-sm mb-6">Setting a new password for <strong style="color:var(--text)">{{ $email ?: 'your account' }}</strong>.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <svg class="icon"><use href="#i-alert"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label class="label" for="email">Email <span class="req">*</span></label>
            <input class="input" id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required>
        </div>

        <div class="form-group">
            <label class="label" for="password">New password <span class="req">*</span></label>
            <input class="input" id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Min. 8 chars, mixed case, number">
            <p class="hint">Must contain at least 8 characters with mixed case, a number, and must not appear in breached-password lists.</p>
        </div>

        <div class="form-group">
            <label class="label" for="password_confirmation">Confirm new password <span class="req">*</span></label>
            <input class="input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>

        <button class="btn btn-primary btn-lg btn-block" type="submit">
            <svg class="icon"><use href="#i-lock"/></svg> Reset password
        </button>
    </form>
@endsection