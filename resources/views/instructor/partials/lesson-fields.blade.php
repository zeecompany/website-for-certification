{{-- Lesson form fields. Expects $lesson (Lesson|null). --}}
@php $lesson = $lesson ?? null; @endphp

<div class="form-group">
    <label class="label" for="lesson-title{{ $lesson?->id ?? 'new' }}">Lesson title <span class="req">*</span></label>
    <input class="input" id="lesson-title{{ $lesson?->id ?? 'new' }}" name="title" maxlength="180" required
           value="{{ old('title', $lesson?->title) }}" placeholder="e.g. Eloquent ORM Deep Dive">
    @error('title')<div class="field-error">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label class="label" for="lesson-content{{ $lesson?->id ?? 'new' }}">Text content <span class="text-muted text-xs">(lesson notes / reading)</span></label>
    <textarea class="textarea" id="lesson-content{{ $lesson?->id ?? 'new' }}" name="content" rows="4" maxlength="20000">{{ old('content', $lesson?->content) }}</textarea>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="label" for="lesson-url{{ $lesson?->id ?? 'new' }}">Video URL <span class="text-muted text-xs">(YouTube / Vimeo link)</span></label>
        <input class="input" id="lesson-url{{ $lesson?->id ?? 'new' }}" name="video_url" type="url" maxlength="2048"
               value="{{ old('video_url', $lesson?->video_url) }}" placeholder="https://youtube.com/watch?v=…">
        @error('video_url')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="label" for="lesson-duration{{ $lesson?->id ?? 'new' }}">Duration (minutes)</label>
        <input class="input" id="lesson-duration{{ $lesson?->id ?? 'new' }}" name="duration_minutes" type="number" min="0" max="1440"
               value="{{ old('duration_minutes', $lesson?->duration_minutes ?? 10) }}">
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="label" for="lesson-video{{ $lesson?->id ?? 'new' }}">Upload video <span class="text-muted text-xs">(MP4/WebM/MOV, max 100 MB — optional)</span></label>
        <input class="input" id="lesson-video{{ $lesson?->id ?? 'new' }}" type="file" name="video" accept=".mp4,.webm,.mov">
        @error('video')<div class="field-error">{{ $message }}</div>@enderror
        @if($lesson?->video_file)<p class="hint">Current: {{ $lesson->video_file }}</p>@endif
    </div>
    <div class="form-group">
        <label class="label" for="lesson-pdf{{ $lesson?->id ?? 'new' }}">PDF resource <span class="text-muted text-xs">(max 20 MB — optional)</span></label>
        <input class="input" id="lesson-pdf{{ $lesson?->id ?? 'new' }}" type="file" name="pdf" accept=".pdf">
        @error('pdf')<div class="field-error">{{ $message }}</div>@enderror
        @if($lesson?->pdf_file)<p class="hint">Current: {{ $lesson->pdf_file }}</p>@endif
    </div>
</div>

<div class="form-group">
    <label class="checkbox">
        <input type="hidden" name="is_preview" value="0">
        <input type="checkbox" name="is_preview" value="1" @checked(old('is_preview', $lesson?->is_preview))>
        <span>Mark as free preview lesson</span>
    </label>
</div>