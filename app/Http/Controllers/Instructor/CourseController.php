<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Services\AuditService;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(
        private readonly PermissionService $permissions,
        private readonly AuditService $audit,
    ) {
    }

    public function index(Request $request): View
    {
        $query = $request->user()->coursesTaught()->withCount(['lessons', 'enrollments', 'reviews'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $courses = $query->paginate(10)->withQueryString();

        return view('instructor.courses.index', compact('courses'));
    }

    public function create(): View
    {
        abort_unless($this->permissions->canUser(request()->user(), 'course.create'), 403);

        return view('instructor.courses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'course.create'), 403);

        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course = Course::create([
            ...$data,
            'instructor_id' => $request->user()->id,
            'slug' => Course::generateSlug($data['title']),
            'status' => Course::STATUS_DRAFT,
        ]);

        $this->audit->log('course.created', "Course “{$course->title}” created.", $course, [], $course->only(['title', 'category', 'price']));

        return redirect()
            ->route('instructor.courses.lessons.index', $course)
            ->with('success', 'Course created. Add lessons, then submit it for review when ready.');
    }

    public function edit(Course $course): View
    {
        $this->authorizeOwner($course);

        return view('instructor.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeOwner($course);

        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $old = $course->only(['title', 'summary', 'category', 'level', 'price', 'language', 'requirements', 'outcomes']);

        $course->update($data);

        $this->audit->log('course.updated', "Course “{$course->title}” updated.", $course, $old, $course->only(array_keys($old)));

        return back()->with('success', 'Course details saved.');
    }

    /**
     * Submit a draft (or rejected) course for administrator review:
     * draft -> pending_review.
     */
    public function submit(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeOwner($course);

        abort_unless(
            $this->permissions->canUser($request->user(), 'course.publish.own'),
            403,
        );

        if (! in_array($course->status, [Course::STATUS_DRAFT, Course::STATUS_ARCHIVED], true)) {
            return back()->with('error', 'Only draft or archived courses can be submitted for review.');
        }

        if ($course->lessons()->count() < 1) {
            return back()->with('error', 'Add at least one lesson before submitting for review.');
        }

        $course->update([
            'status' => Course::STATUS_PENDING,
            'submitted_at' => now(),
            'review_note' => null,
        ]);

        $this->audit->log('course.submitted', "Course “{$course->title}” submitted for review.", $course);

        foreach (User::where('role', User::ROLE_ADMIN)->get() as $admin) {
            \App\Support\Notifier::push(
                $admin,
                'course-pending',
                'Course awaiting review',
                "“{$course->title}” was submitted for review.",
                route('admin.courses.index', ['status' => Course::STATUS_PENDING]),
            );
        }

        return back()->with('success', 'Course submitted — an administrator will review it shortly.');
    }

    /** Instructor archives own published course (published -> archived). */
    public function archive(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeOwner($course);

        abort_if($course->enrollments()->exists(), 403, 'This course has enrolled students and cannot be archived. Contact support.');

        $course->update(['status' => Course::STATUS_ARCHIVED]);

        $this->audit->log('course.archived', "Course “{$course->title}” archived by instructor.", $course);

        return back()->with('success', 'Course archived.');
    }

    /** Soft-delete, only while there are no enrollments. */
    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeOwner($course);

        abort_if($course->enrollments()->exists(), 403, 'Courses with enrolled students cannot be deleted — archive them instead.');

        $this->audit->log('course.deleted', "Course “{$course->title}” deleted.", $course);

        $course->delete();

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'Course deleted.');
    }

    /* ----------------------------------------------------------------- */

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:20000'],
            'category' => ['required', Rule::in(Course::CATEGORIES)],
            'level' => ['required', Rule::in(Course::LEVELS)],
            'language' => ['required', 'string', 'max:16'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999'],
            'requirements' => ['nullable', 'string', 'max:4000'],
            'outcomes' => ['nullable', 'string', 'max:4000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('wazifiq.uploads.thumbnail_max_kb', 4096)],
        ]);

        return $data;
    }

    private function authorizeOwner(Course $course): void
    {
        $user = request()->user();

        abort_unless($user !== null && ($user->isAdmin() || $course->instructor_id === $user->id), 403);
    }
}