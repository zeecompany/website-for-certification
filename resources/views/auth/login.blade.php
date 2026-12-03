@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <h1 style="font-size:1.6rem;margin-bottom:6px">Welcome back</h1>
    <p class="text-muted text-sm mb-8">Sign in to continue learning, teaching or hiring.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <svg class="icon"><use href="#i-alert"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="form-group">
            <label class="label" for="email">Email address <span class="req">*</span></label>
            <input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email"
                   value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com">
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <div class="flex items-center justify-between">
                <label class="label" for="password" style="margin-bottom:7px">Password <span class="req">*</span></label>
                <a class="text-xs" href="{{ route('password.request') }}" style="margin-bottom:7px">Forgot password?</a>
            </div>
            <input class="input @error('password') is-invalid @enderror" id="password" type="password" name="password"
                   required autocomplete="current-password" placeholder="••••••••">
            @error('password')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="checkbox">
                <input type="checkbox" name="remember" @checked(old('remember'))>
                <span>Keep me signed in</span>
            </label>
        </div>

        <button class="btn btn-primary btn-lg btn-block" type="submit">
            Sign in <svg class="icon"><use href="#i-arrow-right"/></svg>
        </button>
    </form>

    <p class="text-center text-sm text-muted mt-6">
        New to {{ $siteName }}? <a href="{{ route('register') }}" class="fw-6">Create a free account</a>
    </p>
@endsection