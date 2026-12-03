@extends('layouts.public')

@section('title', 'Contact — '.$siteName)

@section('content')
<section class="section" style="padding-top:64px">
    <div class="container" style="max-width:1000px">
        <div class="section-head text-center" style="text-align:center">
            <span class="eyebrow">Contact</span>
            <h1 style="margin-bottom:8px">Talk to the team</h1>
            <p class="section-sub" style="margin:0 auto">Questions about courses, hiring, partnerships or your account — we reply within one business day.</p>
        </div>

        <div class="grid gap-6" style="grid-template-columns:1fr 1.4fr">
            <div class="flex flex-col gap-4">
                <div class="card card-pad">
                    <span class="stat-icon brand mb-3" style="width:42px;height:42px"><svg class="icon"><use href="#i-mail"/></svg></span>
                    <h3 style="font-size:1rem">Email support</h3>
                    <p class="text-sm text-muted" style="margin:0"><a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a></p>
                </div>
                <div class="card card-pad">
                    <span class="stat-icon info mb-3" style="width:42px;height:42px"><svg class="icon"><use href="#i-qr"/></svg></span>
                    <h3 style="font-size:1rem">Verification desk</h3>
                    <p class="text-sm text-muted" style="margin:0">Employers can verify any certificate for free at <a href="{{ route('verify.index') }}">/verify</a> — no login required.</p>
                </div>
                <div class="card card-pad">
                    <span class="stat-icon success mb-3" style="width:42px;height:42px"><svg class="icon"><use href="#i-briefcase"/></svg></span>
                    <h3 style="font-size:1rem">Hiring or teaching?</h3>
                    <p class="text-sm text-muted" style="margin:0">Create an <a href="{{ route('register', ['role' => 'employer']) }}">employer account</a> or an <a href="{{ route('register', ['role' => 'instructor']) }}">instructor account</a> — onboarding takes minutes.</p>
                </div>
            </div>

            <div class="card card-pad">
                @if($errors->any())
                    <div class="alert alert-danger"><svg class="icon"><use href="#i-alert"/></svg><span>Please correct the highlighted fields.</span></div>
                @endif

                <form method="POST" action="{{ route('contact.submit') }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label class="label" for="name">Your name <span class="req">*</span></label>
                            <input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="120">
                            @error('name')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="label" for="email">Email <span class="req">*</span></label>
                            <input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required maxlength="190">
                            @error('email')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="label" for="subject">Subject <span class="req">*</span></label>
                        <input class="input @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required maxlength="160">
                        @error('subject')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="label" for="message">Message <span class="req">*</span></label>
                        <textarea class="textarea @error('message') is-invalid @enderror" id="message" name="message" rows="6" required maxlength="5000">{{ old('message') }}</textarea>
                        @error('message')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-send"/></svg> Send message</button>
                    <p class="hint">Your message is delivered to the support inbox. For account or payment issues, include your registered email.</p>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection