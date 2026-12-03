<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function __construct(private readonly EnrollmentService $enrollments)
    {
    }

    /**
     * "My Learning" — every enrollment of the signed-in student with
     * live progress, filterable by status and searchable by title.
     */
    public function index(Request $request): View
    {
        $query = $request->user()
            ->enrollments()
            ->with(['course' => fn ($q) => $q->withCount('lessons')])
            ->latest('enrolled_at');

        $status = $request->query('status');
        if (in_array($status, [Enrollment::STATUS_ACTIVE, Enrollment::STATUS_COMPLETED, Enrollment::STATUS_REFUNDED], true)) {
            $query->where('status', $status);
        }

        if ($request->filled('q')) {
            $like = '%'.$request->query('q').'%';
            $query->whereHas('course', fn ($q) => $q->where('title', 'like', $like));
        }

        $enrollments = $query->paginate(9)->withQueryString();

        return view('student.learning.index', [
            'enrollments' => $enrollments,
            'status' => $status,
        ]);
    }

    /**
     * The learning interface for one course: lesson list with completion
     * state, player area, resources and progress.
     *
     * Access rules: enrolled students see everything; non-enrolled users
     * are redirected to the public course page (preview lessons are
     * surfaced there instead).
     */
    public function show(Request $request, Course $course): View|RedirectResponse
    {
        $enrollment = $course->enrollments()->where('user_id', $request->user()->id)->first();

        if ($enrollment === null) {
            return redirect()
                ->route('courses.show', $course->slug)
                ->with('info', 'Enroll to start learning this course.');
        }

        $lessons = $course->lessons()->get();
        $completedIds = $enrollment->lessonProgress()
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->all();

        // Select the lesson to display: ?lesson= override, else first
        // incomplete, else the first lesson.
        $current = null;
        if ($request->filled('lesson')) {
            $current = $lessons->firstWhere('id', (int) $request->query('lesson'));
        }
        $current ??= $lessons->firstWhere('id', fn ($id) => ! in_array($id, $completedIds, true)) ?? $lessons->first();

        $nextLesson = null;
        if ($current !== null) {
            $nextLesson = $lessons->first(fn (Lesson $l) => $l->position > $current->position);
        }

        $exam = $course->exams()->where('status', 'published')->first();
        $attemptsRemaining = $exam !== null ? $this->enrollments->attemptsRemaining($request->user(), $exam) : 0;
        $certificate = $enrollment->certificate;

        return view('student.learning.show', compact(
            'course', 'enrollment', 'lessons', 'completedIds', 'current', 'nextLesson', 'exam', 'attemptsRemaining', 'certificate',
        ));
    }

    /**
     * Mark a lesson complete → recompute progress → possibly issue the
     * certificate (see EnrollmentService::maybeIssueCertificate).
     */
    public function complete(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->course_id === $course->id, 404);

        $enrollment = $course->enrollments()
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $enrollment = $this->enrollments->markLessonComplete($enrollment, $lesson);

        // If completing this lesson made the learner eligible, the
        // certificate has already been issued — show it immediately.
        $certificate = $enrollment->certificate;

        if ($certificate !== null) {
            return redirect()
                ->route('student.certificates.show', $certificate)
                ->with('success', 'Course completed — your certificate is ready! 🎓');
        }

        return back()->with('success', 'Lesson marked complete. Progress: '.$enrollment->progress_percent.'%.');
    }
}