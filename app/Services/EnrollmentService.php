<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Lesson;
use App\Models\User;
use App\Support\Notifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class EnrollmentService
{
    public function __construct(
        private readonly CertificateService $certificates,
    ) {
    }

    /**
     * Enroll a user in a course (idempotent). Notifies the learner and
     * bumps the public enrolment counter.
     */
    public function enroll(User $user, Course $course): Enrollment
    {
        return DB::transaction(function () use ($user, $course) {
            $existing = Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first();

            if ($existing !== null) {
                return $existing;
            }

            $enrollment = Enrollment::create([
                'course_id' => $course->id,
                'user_id' => $user->id,
                'status' => Enrollment::STATUS_ACTIVE,
                'progress_percent' => 0,
                'enrolled_at' => now(),
            ]);

            $course->increment('enrolled_count');

            Notifier::push(
                $user,
                'enrollment-confirmed',
                'Enrollment confirmed',
                "You are now enrolled in “{$course->title}”. Start learning any time.",
                route('student.learning.show', $course),
            );

            Mail::to($user->email)->send(new \App\Mail\EnrollmentConfirmedMail($enrollment));

            return $enrollment;
        });
    }

    /**
     * Mark a lesson complete for an enrollment, recompute progress and
     * evaluate certificate eligibility.
     */
    public function markLessonComplete(Enrollment $enrollment, Lesson $lesson): Enrollment
    {
        DB::transaction(function () use ($enrollment, $lesson) {
            $enrollment->lessonProgress()->updateOrCreate(
                ['lesson_id' => $lesson->id],
                ['completed_at' => now()],
            );

            $this->recalculateProgress($enrollment);
        });

        return $enrollment->refresh();
    }

    /** Recompute progress_percent, completion status and grade. */
    public function recalculateProgress(Enrollment $enrollment): void
    {
        $total = $enrollment->course->lessons()->count();
        $done = $enrollment->lessonProgress()->whereNotNull('completed_at')->count();

        // A course without lessons is "complete" from the progress point
        // of view; the certificate additionally requires a passed exam
        // when the course has one.
        $percent = $total === 0 ? 100 : (int) round($done / $total * 100);

        $enrollment->progress_percent = $percent;

        if ($percent >= 100 && $enrollment->status === Enrollment::STATUS_ACTIVE) {
            $enrollment->status = Enrollment::STATUS_COMPLETED;
            $enrollment->completed_at = now();
        }

        $enrollment->final_grade = $this->bestGrade($enrollment);
        $enrollment->save();

        $this->maybeIssueCertificate($enrollment);
    }

    /** Best exam percentage across the course's published exams. */
    public function bestGrade(Enrollment $enrollment): ?float
    {
        $best = ExamAttempt::where('user_id', $enrollment->user_id)
            ->whereIn('exam_id', Exam::where('course_id', $enrollment->course_id)
                ->where('status', Exam::STATUS_PUBLISHED)
                ->pluck('id'))
            ->where('status', ExamAttempt::STATUS_COMPLETED)
            ->max('percent');

        return $best !== null ? (float) $best : null;
    }

    /**
     * Certificate eligibility:
     *  - 100% lesson completion (when the course has lessons), AND
     *  - a passed attempt of every published exam of the course
     *    (courses without exams certify on lesson completion alone).
     */
    public function maybeIssueCertificate(Enrollment $enrollment): void
    {
        $enrollment->loadMissing('course.lessons', 'user');

        if (config('wazifiq.certificate.require_full_lesson_completion', true)
            && $enrollment->progress_percent < 100) {
            return;
        }

        $examIds = $enrollment->course->exams()
            ->where('status', Exam::STATUS_PUBLISHED)
            ->pluck('id');

        $passedAttempt = null;

        if ($examIds->isNotEmpty()) {
            $passedAttempt = ExamAttempt::where('user_id', $enrollment->user_id)
                ->whereIn('exam_id', $examIds)
                ->where('status', ExamAttempt::STATUS_COMPLETED)
                ->where('passed', true)
                ->orderByDesc('percent')
                ->first();

            if ($passedAttempt === null) {
                return; // exam(s) exist but none passed yet
            }
        }

        $this->certificates->issue(
            $enrollment->user,
            $enrollment->course,
            $passedAttempt,
        );
    }

    /** Number of attempts a user has left for an exam. */
    public function attemptsRemaining(User $user, Exam $exam): int
    {
        $used = ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->whereIn('status', [ExamAttempt::STATUS_IN_PROGRESS, ExamAttempt::STATUS_COMPLETED])
            ->count();

        return max(0, $exam->max_attempts - $used);
    }
}