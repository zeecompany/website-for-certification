@extends('layouts.auth')

@section('title', 'Create your account')

@section('content')
    <h1 style="font-size:1.6rem;margin-bottom:6px">Create your account</h1>
    <p class="text-muted text-sm mb-6">Choose how you will use {{ $siteName }} — you can do more later.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <svg class="icon"><use href="#i-alert"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" id="registerForm">
        @csrf

        <div class="form-group">
            <span class="label">I want to… <span class="req">*</span></span>
            <div class="role-picker">
                @php $role = old('role', request('role', 'student')); @endphp
                <label class="role-option">
                    <input type="radio" name="role" value="student" @checked($role === 'student') required>
                    <span class="ro-body">
                        <svg class="icon"><use href="#i-graduation"/></svg>
                        <span class="ro-title">Learn</span>
                        <span class="ro-sub">Take courses & get certified</span>
                    </span>
                </label>
                <label class="role-option">
                    <input type="radio" name="role" value="instructor" @checked($role === 'instructor')>
                    <span class="ro-body">
                        <svg class="icon"><use href="#i-book"/></svg>
                        <span class="ro-title">Teach</span>
                        <span class="ro-sub">Publish courses & exams</span>
                    </span>
                </label>
                <label class="role-option">
                    <input type="radio" name="role" value="employer" @checked($role === 'employer')>
                    <span class="ro-body">
                        <svg class="icon"><use href="#i-briefcase"/></svg>
                        <span class="ro-title">Hire</span>
                        <span class="ro-sub">Post jobs & review applicants</span>
                    </span>
                </label>
            </div>
            @error('role')<div class="field-error">{{ $message }}</div>@enderror
            <p class="hint">Accounts start with a single role for security. Role changes are handled by administrators.</p>
        </div>

        <div id="employerFields" class="{{ $role === 'employer' ? '' : 'hidden' }}">
            <div class="form-group">
                <label class="label" for="organization_name">Company / organisation name <span class="req">*</span></label>
                <input class="input @error('organization_name') is-invalid @enderror" id="organization_name" name="organization_name"
                       value="{{ old('organization_name') }}" maxlength="160" placeholder="e.g. NovaTech Solutions">
                @error('organization_name')<div class="field-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="label" for="name">Full name <span class="req">*</span></label>
                <input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" placeholder="Your full name">
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="label" for="email">Email <span class="req">*</span></label>
                <input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" placeholder="you@example.com">
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="label" for="password">Password <span class="req">*</span></label>
                <input class="input @error('password') is-invalid @enderror" id="password" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 chars, mixed case + number">
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="label" for="password_confirmation">Confirm password <span class="req">*</span></label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat password">
            </div>
        </div>

        <div class="form-group">
            <label class="label" for="phone">Phone <span class="text-muted text-xs">(optional)</span></label>
            <input class="input" id="phone" name="phone" value="{{ old('phone') }}" maxlength="32" autocomplete="tel" placeholder="+966 5x xxx xxxx">
        </div>

        <div class="form-group">
            <label class="checkbox">
                <input type="checkbox" name="terms" value="1" @checked(old('terms')) required>
                <span>I agree to the terms of use and privacy policy, and I am at least 16 years old.</span>
            </label>
            @error('terms')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary btn-lg btn-block" type="submit">
            Create account <svg class="icon"><use href="#i-arrow-right"/></svg>
        </button>
    </form>

    <p class="text-center text-sm text-muted mt-6">
        Already have an account? <a href="{{ route('login') }}" class="fw-6">Sign in</a>
    </p>

@push('scripts')
<script>
    // Show the organisation field only for the "Hire" role.
    (function () {
        const fields = document.getElementById('employerFields');
        const radios = document.querySelectorAll('input[name="role"]');
        function sync() {
            const checked = document.querySelector('input[name="role"]:checked');
            const isEmployer = checked && checked.value === 'employer';
            fields.classList.toggle('hidden', !isEmployer);
            const input = document.getElementById('organization_name');
            if (input) input.required = isEmployer;
        }
        radios.forEach((r) => r.addEventListener('change', sync));
        sync();
    })();
</script>
@endpush
@endsection