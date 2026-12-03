<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\AuditService;
use App\Services\PermissionService;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(
        private readonly PermissionService $permissions,
        private readonly AuditService $audit,
    ) {
    }

    /** Course moderation queue with status tabs and search. */
    public function index(Request $request): View
    {
        abort_unless($this->permissions->canUser($request->user(), 'course.moderate'), 403);

        $query = Course::with('instructor')->withCount(['lessons', 'enrollments'])->latest();

        $status = $request->query('status');
        if (in_array($status, Course::STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($request->filled('q')) {
            $like = '%'.$request->query('q').'%';
            $query->where(fn ($q) => $q->where('title', 'like', $like)->orWhereHas('instructor', fn ($i) => $i->where('name', 'like', $like)));
        }

        $courses = $query->paginate(15)->withQueryString();

        return view('admin.courses.index', compact('courses', 'status'));
    }

    /** Approve: pending_review -> published. */
    public function approve(Request $request, Course $course): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'course.moderate'), 403);

        abort_unless($course->status === Course::STATUS_PENDING, 404, 'Only courses awaiting review can be approved here.');

        $course->update([
            'status' => Course::STATUS_PUBLISHED,
            'published_at' => now(),
            'reviewed_at' => now(),
            'review_note' => null,
        ]);

        $this->audit->log('course.approved', "Course “{$course->title}” approved and published.", $course);

        if ($course->instructor !== null) {
            Notifier::push(
                $course->instructor,
                'course-approved',
                'Course approved 🎉',
                "“{$course->title}” was approved and is now live on Wazifiq.",
                route('courses.show', $course->slug),
            );
        }

        return back()->with('success', 'Course approved and published.');
    }

    /** Reject: pending_review -> draft, with a mandatory note. */
    public function reject(Request $request, Course $course): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'course.moderate'), 403);

        abort_unless($course->status === Course::STATUS_PENDING, 404);

        $data = $request->validate([
            'review_note' => ['required', 'string', 'max:1000'],
        ], [
            'review_note.required' => 'Please tell the instructor why the course is sent back.',
        ]);

        $course->update([
            'status' => Course::STATUS_DRAFT,
            'reviewed_at' => now(),
            'review_note' => $data['review_note'],
        ]);

        $this->audit->log('course.rejected', "Course “{$course->title}” sent back to draft: {$data['review_note']}", $course);

        if ($course->instructor !== null) {
            Notifier::push(
                $course->instructor,
                'course-rejected',
                'Course needs changes',
                "“{$course->title}” was sent back for revision: {$data['review_note']}",
                route('instructor.courses.edit', $course),
            );
        }

        return back()->with('success', 'Course sent back to the instructor with your note.');
    }

    /** Take a live course down (published -> archived). Audited. */
    public function unpublish(Request $request, Course $course): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'course.moderate'), 403);

        abort_unless($course->status === Course::STATUS_PUBLISHED, 404);

        $course->update(['status' => Course::STATUS_ARCHIVED, 'reviewed_at' => now()]);

        $this->audit->log('course.unpublished', "Course “{$course->title}” unpublished by administrator.", $course);

        if ($course->instructor !== null) {
            Notifier::push(
                $course->instructor,
                'course-unpublished',
                'Course unpublished',
                "“{$course->title}” was taken down by an administrator. Contact support for details.",
                route('instructor.courses.edit', $course),
            );
        }

        return back()->with('success', 'Course unpublished.');
    }

    /** Restore an archived course (archived -> pending_review). */
    public function restore(Request $request, Course $course): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'course.moderate'), 403);

        abort_unless($course->status === Course::STATUS_ARCHIVED, 404);

        $course->update(['status' => Course::STATUS_PENDING, 'submitted_at' => now()]);

        $this->audit->log('course.restored', "Course “{$course->title}” restored to the review queue.", $course);

        return back()->with('success', 'Course moved back to the review queue.');
    }
}