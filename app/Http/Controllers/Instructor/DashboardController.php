<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $courseIds = $user->coursesTaught()->pluck('id');

        $stats = [
            'courses' => $courseIds->count(),
            'published' => Course::whereIn('id', $courseIds)->where('status', Course::STATUS_PUBLISHED)->count(),
            'students' => Enrollment::whereIn('course_id', $courseIds)->distinct('user_id')->count('user_id'),
            'revenue' => (float) Payment::whereIn('course_id', $courseIds)
                ->where('status', Payment::STATUS_PAID)
                ->sum('amount'),
        ];

        $courses = $user->coursesTaught()
            ->withCount(['lessons', 'enrollments'])
            ->latest()
            ->limit(5)
            ->get();

        $recentEnrollments = Enrollment::whereIn('course_id', $courseIds)
            ->with(['course', 'user'])
            ->latest('enrolled_at')
            ->limit(6)
            ->get();

        return view('instructor.dashboard', compact('stats', 'courses', 'recentEnrollments'));
    }
}