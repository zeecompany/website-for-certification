@extends('layouts.auth')

@section('title', 'Forgot password')

@section('content')
    <h1 style="font-size:1.6rem;margin-bottom:6px">Reset your password</h1>
    <p class="text-muted text-sm mb-6">Enter your account email and we will send you a secure reset link.</p>

    @if(session('status'))
        <div class="alert alert-success">
            <svg class="icon"><use href="#i-check-circle"/></svg>
            <span>{{ session('status') }} — check your inbox (and spam folder).</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <svg class="icon"><use href="#i-alert"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="form-group">
            <label class="label" for="email">Email address <span class="req">*</span></label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
        </div>
        <button class="btn btn-primary btn-lg btn-block" type="submit">
            <svg class="icon"><use href="#i-mail"/></svg> Email reset link
        </button>
    </form>

    <p class="text-center text-sm text-muted mt-6">
        Remembered it? <a href="{{ route('login') }}" class="fw-6">Back to sign in</a>
    </p>
@endsection