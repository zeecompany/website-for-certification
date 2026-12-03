@extends('layouts.public')

@section('title', 'Course catalog — '.$siteName)

@section('content')
<section class="section" style="padding-top:56px">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Catalog</span>
            <h1 style="margin-bottom:8px">Course catalog</h1>
            <p class="section-sub" style="margin-bottom:0">Expert-led courses with hands-on projects and QR-verified certification exams.</p>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('courses.index') }}" class="card card-pad" style="margin-bottom:28px">
            <div class="grid gap-4" style="grid-template-columns:2fr 1fr 1fr 1fr auto">
                <div class="search-box">
                    <svg class="icon"><use href="#i-search"/></svg>
                    <input class="input" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search courses…">
                </div>
                <select class="select" name="category">
                    <option value="">All categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->category }}" @selected(($filters['category'] ?? '') === $cat->category)>
                            {{ str_replace('_', ' ', ucfirst($cat->category)) }} ({{ $cat->total }})
                        </option>
                    @endforeach
                </select>
                <select class="select" name="level">
                    <option value="">All levels</option>
                    @foreach($levels as $level)
                        <option value="{{ $level }}" @selected(($filters['level'] ?? '') === $level)>{{ ucfirst($level) }}</option>
                    @endforeach
                </select>
                <select class="select" name="price">
                    <option value="">Any price</option>
                    <option value="free" @selected(($filters['price'] ?? '') === 'free')>Free</option>
                    <option value="paid" @selected(($filters['price'] ?? '') === 'paid')>Paid</option>
                </select>
                <input type="hidden" name="sort" value="{{ $sort }}">
                <button class="btn btn-primary" type="submit"><svg class="icon"><use href="#i-filter"/></svg> Filter</button>
            </div>
        </form>

        {{-- Sort + count --}}
        <div class="flex items-center justify-between flex-wrap gap-3 mb-4">
            <div class="text-sm text-muted">
                <strong style="color:var(--text)">{{ number_format($courses->total()) }}</strong> course{{ $courses->total() === 1 ? '' : 's' }} found
            </div>
            <form method="GET" action="{{ route('courses.index') }}" class="flex items-center gap-2">
                @foreach(['q','category','level','price'] as $keep)
                    @if(request()->filled($keep))<input type="hidden" name="{{ $keep }}" value="{{ request($keep) }}">@endif
                @endforeach
                <label class="text-sm text-muted" for="sort">Sort by</label>
                <select class="select" id="sort" name="sort" onchange="this.form.submit()" style="width:auto">
                    <option value="popular" @selected($sort === 'popular')>Most popular</option>
                    <option value="newest" @selected($sort === 'newest')>Newest</option>
                    <option value="rating" @selected($sort === 'rating')>Highest rated</option>
                    <option value="price_low" @selected($sort === 'price_low')>Price: low → high</option>
                    <option value="price_high" @selected($sort === 'price_high')>Price: high → low</option>
                </select>
            </form>
        </div>

        {{-- Grid --}}
        @if($courses->isEmpty())
            <x-empty-state icon="search" title="No courses match your filters"
                text="Try a different search term, or clear the filters to see the full catalog."
                actionUrl="{{ route('courses.index') }}" actionLabel="Clear filters"/>
        @else
            <div class="grid grid-3 gap-5">
                @foreach($courses as $course)
                    <x-course-card :course="$course"/>
                @endforeach
            </div>
            {{ $courses->links() }}
        @endif
    </div>
</section>
@endsection