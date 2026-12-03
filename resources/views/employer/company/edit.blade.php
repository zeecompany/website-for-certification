@extends('layouts.app')

@section('title', 'Company profile')

@section('content')
<div class="page-head">
    <div>
        <h1>Company profile</h1>
        <p class="page-sub">This is what candidates see on your job postings and application pages.</p>
    </div>
</div>

<div class="grid gap-6" style="grid-template-columns:1.6fr 1fr;align-items:start">
    <div class="card card-pad">
        @if($organization === null)
            <div class="alert alert-warning" style="margin:0">
                <svg class="icon"><use href="#i-alert"/></svg>
                <span>No organisation is linked to your account yet. Contact platform support to be linked to (or create) your company workspace.</span>
            </div>
        @else
            <form method="POST" action="{{ route('employer.company.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="label" for="co-name">Company name <span class="req">*</span></label>
                    <input class="input @error('name') is-invalid @enderror" id="co-name" name="name" maxlength="160" required
                           value="{{ old('name', $organization->name) }}">
                    @error('name')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="label" for="co-website">Website</label>
                        <input class="input" id="co-website" name="website" type="url" maxlength="2048"
                               value="{{ old('website', $organization->website) }}" placeholder="https://…">
                        @error('website')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="label" for="co-email">Public contact email</label>
                        <input class="input" id="co-email" name="email" type="email" maxlength="190"
                               value="{{ old('email', $organization->email) }}" placeholder="jobs@company.com">
                        @error('email')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="label" for="co-phone">Phone</label>
                        <input class="input" id="co-phone" name="phone" maxlength="32" value="{{ old('phone', $organization->phone) }}">
                    </div>
                    <div class="form-group">
                        <label class="label" for="co-location">Headquarters</label>
                        <input class="input" id="co-location" name="location" maxlength="160"
                               value="{{ old('location', $organization->location) }}" placeholder="City, Country">
                    </div>
                </div>

                <div class="form-group">
                    <label class="label" for="co-description">About the company</label>
                    <textarea class="textarea" id="co-description" name="description" rows="6" maxlength="4000"
                              placeholder="What you build, where you work, why candidates should care…">{{ old('description', $organization->description) }}</textarea>
                    @error('description')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="label" for="co-logo">Company logo <span class="text-muted text-xs">(JPG/PNG/WebP, max 2 MB)</span></label>
                    <label class="file-drop" for="co-logo">
                        <svg class="icon fd-icon"><use href="#i-upload"/></svg>
                        <span id="logoLabel">Click to upload a logo</span>
                        <input type="file" id="co-logo" name="logo" accept="image/jpeg,image/png,image/webp" data-file-preview="#logoPreview">
                    </label>
                    @if($organization->logo)
                        <img id="logoPreview" src="{{ asset('storage/'.$organization->logo) }}" alt="" style="max-width:180px;border-radius:8px;margin-top:10px">
                    @else
                        <img id="logoPreview" src="" alt="" class="hidden" style="max-width:180px;border-radius:8px;margin-top:10px">
                    @endif
                    @error('logo')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="flex gap-3 justify-end mt-6">
                    <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-check"/></svg> Save profile</button>
                </div>
            </form>
        @endif
    </div>

    <div class="card card-pad">
        <h3 style="font-size:1.05rem">Preview</h3>
        @if($organization)
            <div class="flex items-center gap-3 mt-3">
                @if($organization->logo)
                    <img src="{{ asset('storage/'.$organization->logo) }}" alt="" style="width:56px;height:56px;border-radius:12px;object-fit:cover">
                @else
                    <span class="job-logo">{{ strtoupper(substr($organization->name, 0, 1)) }}</span>
                @endif
                <div>
                    <div class="fw-7" style="color:var(--text)">{{ $organization->name }}</div>
                    <div class="text-xs text-muted">{{ $organization->location ?: 'Location not set' }}</div>
                </div>
            </div>
            @if($organization->description)
                <p class="text-sm text-muted mt-3 clamp-3" style="color:var(--text-2)">{{ $organization->description }}</p>
            @endif
            @if($organization->website)
                <a class="btn btn-ghost btn-sm mt-3" href="{{ $organization->website }}" target="_blank" rel="noopener">
                    <svg class="icon icon-sm"><use href="#i-external"/></svg> Visit website
                </a>
            @endif
        @endif
    </div>
</div>
@endsection