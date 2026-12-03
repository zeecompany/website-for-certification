{{-- Job posting form fields. Expects $job (JobPosting|null). Field set matches
     JobPostingController::validated() exactly — no field is silently dropped. --}}
@php $job = $job ?? null; @endphp

<div class="form-row">
    <div class="form-group">
        <label class="label" for="job-title">Job title <span class="req">*</span></label>
        <input class="input @error('title') is-invalid @enderror" id="job-title" name="title" maxlength="180" required
               value="{{ old('title', $job?->title) }}" placeholder="e.g. Senior Backend Engineer (Laravel)">
        @error('title')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="label" for="job-type">Employment type <span class="req">*</span></label>
        <select class="select" id="job-type" name="employment_type" required>
            @foreach(\App\Models\JobPosting::EMPLOYMENT_TYPES as $type)
                <option value="{{ $type }}" @selected(old('employment_type', $job?->employment_type) === $type)>{{ str_replace('_', ' ', ucfirst($type)) }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="label" for="job-workplace">Workplace <span class="req">*</span></label>
        <select class="select" id="job-workplace" name="workplace" required>
            @foreach(\App\Models\JobPosting::WORKPLACES as $type)
                <option value="{{ $type }}" @selected(old('workplace', $job?->workplace) === $type)>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="label" for="job-experience">Experience level <span class="req">*</span></label>
        <select class="select" id="job-experience" name="experience_level" required>
            @foreach(\App\Models\JobPosting::EXPERIENCE_LEVELS as $level)
                <option value="{{ $level }}" @selected(old('experience_level', $job?->experience_level) === $level)>{{ ucfirst($level) }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="label" for="job-location">Location <span class="req">*</span></label>
        <input class="input" id="job-location" name="location" maxlength="160" required
               value="{{ old('location', $job?->location) }}" placeholder="e.g. Riyadh, Saudi Arabia">
        @error('location')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="label" for="job-vacancies">Vacancies <span class="req">*</span></label>
        <input class="input" id="job-vacancies" name="vacancies" type="number" min="1" max="999"
               value="{{ old('vacancies', $job?->vacancies ?? 1) }}" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="label" for="job-salary-min">Salary range <span class="text-muted text-xs">(optional)</span></label>
        <input class="input" id="job-salary-min" name="salary_min" type="number" step="0.01" min="0"
               value="{{ old('salary_min', $job?->salary_min) }}" placeholder="Minimum">
        @error('salary_min')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="label" for="job-salary-max">to</label>
        <input class="input" id="job-salary-max" name="salary_max" type="number" step="0.01" min="0"
               value="{{ old('salary_max', $job?->salary_max) }}" placeholder="Maximum">
        @error('salary_max')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="label" for="job-currency">Currency <span class="req">*</span></label>
        <input class="input" id="job-currency" name="currency" maxlength="3" minlength="3" required
               value="{{ old('currency', $job?->currency ?? $platformCurrency) }}" placeholder="SAR">
        <p class="hint">ISO 4217 code, e.g. SAR, USD, EUR.</p>
        @error('currency')<div class="field-error">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-group">
    <label class="label" for="job-description">Job description <span class="req">*</span></label>
    <textarea class="textarea @error('description') is-invalid @enderror" id="job-description" name="description" rows="7" maxlength="20000" required
              placeholder="About the role, the team and the responsibilities…">{{ old('description', $job?->description) }}</textarea>
    @error('description')<div class="field-error">{{ $message }}</div>@enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label class="label" for="job-requirements">Requirements <span class="text-muted text-xs">(one per line)</span></label>
        <textarea class="textarea" id="job-requirements" name="requirements" rows="5" maxlength="8000">{{ old('requirements', $job?->requirements) }}</textarea>
        @error('requirements')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="label" for="job-expires">Application deadline <span class="text-muted text-xs">(optional)</span></label>
        <input class="input" id="job-expires" name="expires_at" type="date" min="{{ now()->addDay()->format('Y-m-d') }}"
               value="{{ old('expires_at', $job?->expires_at?->format('Y-m-d')) }}">
        <p class="hint">The posting stops accepting applications after this date.</p>
        @error('expires_at')<div class="field-error">{{ $message }}</div>@enderror
    </div>
</div>