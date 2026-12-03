@props(['course'])

@php
    $initials = collect(explode(' ', $course->title))->take(2)->map(fn ($w) => strtoupper(substr($w, 0, 1)))->implode('');
@endphp

<article class="card card-hover course-card">
    <a href="{{ route('courses.show', $course->slug) }}" class="course-thumb" aria-label="{{ $course->title }}">
        @if($course->thumbnail)
            <img src="{{ asset('storage/'.$course->thumbnail) }}" alt="" loading="lazy">
        @else
            <span class="thumb-fallback">{{ $initials }}</span>
        @endif
        <span class="thumb-badge">
            <span class="badge badge-lg {{ $course->isFree() ? 'badge-success' : 'badge-brand' }}">
                {{ $course->isFree() ? 'Free' : money($course->price) }}
            </span>
        </span>
    </a>
    <div class="course-body">
        <div class="flex items-center gap-2">
            <span class="badge">{{ str_replace('_', ' ', ucfirst($course->category)) }}</span>
            <span class="badge">{{ ucfirst($course->level) }}</span>
        </div>
        <h3 class="course-title clamp-2">
            <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
        </h3>
        <p class="text-sm text-muted clamp-2" style="margin:0">{{ $course->summary }}</p>

        <div class="course-meta">
            @if($course->average_rating)
                <span class="rating"><svg class="icon"><use href="#i-star"/></svg> {{ number_format((float) $course->average_rating, 1) }}</span>
            @endif
            <span class="flex items-center gap-1"><svg class="icon icon-sm"><use href="#i-users"/></svg> {{ number_format($course->enrolled_count) }} learners</span>
            <span class="flex items-center gap-1"><svg class="icon icon-sm"><use href="#i-play"/></svg> {{ $course->lessons_count ?? $course->lessons()->count() }} lessons</span>
        </div>

        <div class="course-foot">
            <div class="course-instructor">
                <span class="avatar avatar-sm">{{ strtoupper(substr($course->instructor?->name ?? 'W', 0, 1)) }}</span>
                <span class="truncate">{{ $course->instructor?->name ?? 'Wazifiq Faculty' }}</span>
            </div>
        </div>
    </div>
</article>