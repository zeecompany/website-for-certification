<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseCatalogController extends Controller
{
    /**
     * Public course catalog with search, filters, sorting and pagination.
     */
    public function index(Request $request): View
    {
        $sort = $request->query('sort', 'popular');

        $query = Course::published()
            ->with('instructor')
            ->withCount('lessons')
            ->search($request->query('q'))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->query('category')))
            ->when($request->filled('level'), fn ($q) => $q->where('level', $request->query('level')))
            ->when($request->query('price') === 'free', fn ($q) => $q->where('price', 0))
            ->when($request->query('price') === 'paid', fn ($q) => $q->where('price', '>', 0));

        $query = match ($sort) {
            'newest' => $query->latest('published_at'),
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('average_rating'),
            default => $query->orderByDesc('enrolled_count')->orderByDesc('published_at'),
        };

        $courses = $query->paginate(9)->withQueryString();

        return view('public.courses.index', [
            'courses' => $courses,
            'categories' => Course::published()->selectRaw('category, count(*) as total')->groupBy('category')->orderByDesc('total')->get(),
            'levels' => Course::LEVELS,
            'filters' => $request->only(['q', 'category', 'level', 'price', 'sort']),
            'sort' => $sort,
        ]);
    }

    /**
     * Public course detail page: curriculum, instructor, reviews,
     * enrolment panel. Only published courses are publicly visible.
     */
    public function show(string $slug): View
    {
        $course = Course::published()
            ->with(['instructor', 'lessons' => fn ($q) => $q->orderBy('position')])
            ->withCount(['lessons', 'reviews'])
            ->where('slug', $slug)
            ->firstOrFail();

        $reviews = $course->reviews()->with('user')->latest()->paginate(5);

        $related = Course::published()
            ->where('id', '!=', $course->id)
            ->where('category', $course->category)
            ->with('instructor')
            ->withCount('lessons')
            ->limit(3)
            ->get();

        $isEnrolled = auth()->check()
            && $course->enrollments()->where('user_id', auth()->id())->exists();

        $hasReviewed = auth()->check()
            && $course->reviews()->where('user_id', auth()->id())->exists();

        return view('public.courses.show', compact('course', 'reviews', 'related', 'isEnrolled', 'hasReviewed'));
    }
}