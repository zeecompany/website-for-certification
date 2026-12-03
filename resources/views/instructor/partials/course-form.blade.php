{{-- Shared course form fields (create + edit). Expects $course (Course|null). --}}
@php $course = $course ?? null; @endphp

<div class="form-group">
    <label class="label" for="title">Course title <span class="req">*</span></label>
    <input class="input @error('title') is-invalid @enderror" id="title" name="title" maxlength="180"
           value="{{ old('title', $course?->title) }}" required placeholder="e.g. Modern Laravel Development: From Zero to Production">
    @error('title')<div class="field-error">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label class="label" for="summary">Short summary <span class="req">*</span> <span class="text-muted text-xs">(shown on cards — max 500 chars)</span></label>
    <textarea class="textarea @error('summary') is-invalid @enderror" id="summary" name="summary" rows="2" maxlength="500" required>{{ old('summary', $course?->summary) }}</textarea>
    @error('summary')<div class="field-error">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label class="label" for="description">Full description <span class="req">*</span></label>
    <textarea class="textarea @error('description') is-invalid @enderror" id="description" name="description" rows="7" maxlength="20000" required
              placeholder="What will students build? Who is this course for? What makes it different?">{{ old('description', $course?->description) }}</textarea>
    @error('description')<div class="field-error">{{ $message }}</div>@enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label class="label" for="category">Category <span class="req">*</span></label>
        <select class="select @error('category') is-invalid @enderror" id="category" name="category" required>
            @foreach(\App\Models\Course::CATEGORIES as $cat)
                <option value="{{ $cat }}" @selected(old('category', $course?->category) === $cat)>{{ str_replace('_', ' ', ucfirst($cat)) }}</option>
            @endforeach
        </select>
        @error('category')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="label" for="level">Level <span class="req">*</span></label>
        <select class="select" id="level" name="level" required>
            @foreach(\App\Models\Course::LEVELS as $lvl)
                <option value="{{ $lvl }}" @selected(old('level', $course?->level) === $lvl)>{{ ucfirst($lvl) }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="label" for="price">Price ({{ $platformCurrency }}) <span class="req">*</span></label>
        <input class="input" id="price" type="number" name="price" step="0.01" min="0" max="9999"
               value="{{ old('price', $course?->price ?? 0) }}" required>
        <p class="hint">Enter 0 for a free course. The price is stored server-side and always used at checkout.</p>
        @error('price')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="label" for="language">Language</label>
        <input class="input" id="language" name="language" maxlength="16" value="{{ old('language', $course?->language ?? 'en') }}" placeholder="en">
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="label" for="requirements">Requirements <span class="text-muted text-xs">(one per line)</span></label>
        <textarea class="textarea" id="requirements" name="requirements" rows="4" maxlength="4000">{{ old('requirements', $course?->requirements) }}</textarea>
    </div>
    <div class="form-group">
        <label class="label" for="outcomes">What students will learn <span class="text-muted text-xs">(one per line)</span></label>
        <textarea class="textarea" id="outcomes" name="outcomes" rows="4" maxlength="4000">{{ old('outcomes', $course?->outcomes) }}</textarea>
    </div>
</div>

<div class="form-group">
    <label class="label" for="thumbnail">Thumbnail image <span class="text-muted text-xs">(JPG/PNG/WebP, max 4 MB — a styled placeholder is used when empty)</span></label>
    <label class="file-drop" for="thumbnail">
        <svg class="icon fd-icon"><use href="#i-upload"/></svg>
        <span id="thumbLabel">Click to upload a thumbnail</span>
        <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp" data-file-preview="#thumbPreview">
    </label>
    @if($course?->thumbnail)
        <img id="thumbPreview" src="{{ asset('storage/'.$course->thumbnail) }}" alt="" style="max-width:220px;border-radius:8px;margin-top:10px">
    @else
        <img id="thumbPreview" src="" alt="" class="hidden" style="max-width:220px;border-radius:8px;margin-top:10px">
    @endif
    @error('thumbnail')<div class="field-error">{{ $message }}</div>@enderror
</div>