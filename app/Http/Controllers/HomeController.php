<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Public homepage. Every statistic shown is computed from real
     * database records — there are no hardcoded or simulated numbers.
     */
    public function index(): View
    {
        $stats = [
            'courses' => Course::published()->count(),
            'learners' => User::where('role', User::ROLE_STUDENT)->count(),
            'jobs' => JobPosting::open()->count(),
            'certificates' => Certificate::where('status', Certificate::STATUS_ACTIVE)->count(),
        ];

        $featuredCourses = Course::published()
            ->with('instructor')
            ->withCount('lessons')
            ->orderByDesc('enrolled_count')
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        $latestJobs = JobPosting::open()
            ->with('organization')
            ->latest('posted_at')
            ->limit(4)
            ->get();

        $categories = Course::published()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        return view('public.home', compact('stats', 'featuredCourses', 'latestJobs', 'categories'));
    }
}