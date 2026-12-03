<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseReview;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a course review.
     *
     * Rules: the reviewer must be signed in, enrolled in the course,
     * and may review once (unique per course+user). Ratings update the
     * course average rating.
     */
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->isPublished(), 404);

        $user = $request->user();

        abort_unless(
            app(PermissionService::class)->canUser($user, 'course.review.create'),
            403,
            'You are not allowed to review courses.',
        );

        $enrolled = $course->enrollments()->where('user_id', $user->id)->exists();

        abort_unless($enrolled, 403, 'Only enrolled students can review this course.');

        if ($course->reviews()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You have already reviewed this course.');
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ], [
            'rating.required' => 'Please select a star rating.',
            'rating.between' => 'The rating must be between 1 and 5 stars.',
        ]);

        CourseReview::create([
            'course_id' => $course->id,
            'user_id' => $user->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        $course->update([
            'average_rating' => round((float) $course->reviews()->avg('rating'), 2),
        ]);

        return back()->with('success', 'Thank you — your review has been published.');
    }
}