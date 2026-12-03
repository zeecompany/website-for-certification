<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function __construct(private readonly EnrollmentService $enrollments)
    {
    }

    /**
     * Exams available to the student (published exams of enrolled
     * courses) with attempts used/remaining and best result.
     */
    public function index(Request $request): View
    {
        $enrolledCourseIds = $request->user()
            ->enrollments()
            ->whereIn('status', [\App\Models\Enrollment::STATUS_ACTIVE, \App\Models\Enrollment::STATUS_COMPLETED])
            ->pluck('course_id');

        $exams = Exam::whereIn('course_id', $enrolledCourseIds)
            ->where('status', Exam::STATUS_PUBLISHED)
            ->with('course')
            ->withCount('questions')
            ->get()
            ->map(function (Exam $exam) use ($request) {
                $attempts = $exam->attempts()
                    ->where('user_id', $request->user()->id)
                    ->where('status', ExamAttempt::STATUS_COMPLETED)
                    ->get();

                $exam->best_percent = $attempts->max('percent');
                $exam->attempts_used = $exam->attempts()->where('user_id', $request->user()->id)->count();
                $exam->attempts_remaining = max(0, $exam->max_attempts - $exam->attempts_used);
                $exam->passed = $attempts->contains('passed', true);

                return $exam;
            });

        return view('student.exams.index', compact('exams'));
    }

    /**
     * Start (or resume) an exam attempt.
     *
     *  - must be enrolled in the course;
     *  - exam must be published;
     *  - attempts remaining are enforced;
     *  - an unfinished, non-expired in-progress attempt is resumed;
     *  - a new attempt gets an expiry timestamp (server-authoritative
     *    timer; the client countdown is cosmetic).
     */
    public function show(Request $request, Exam $exam): View|RedirectResponse
    {
        $user = $request->user();

        $enrolled = $exam->course_id !== null && $user->enrollments()
            ->where('course_id', $exam->course_id)
            ->whereIn('status', [\App\Models\Enrollment::STATUS_ACTIVE, \App\Models\Enrollment::STATUS_COMPLETED])
            ->exists();

        abort_unless($enrolled && $exam->isPublished(), 403, 'This exam is not available to you.');

        $attempt = $exam->attempts()
            ->where('user_id', $user->id)
            ->where('status', ExamAttempt::STATUS_IN_PROGRESS)
            ->latest('id')
            ->first();

        if ($attempt !== null && $attempt->isExpired()) {
            // Auto-finish an expired in-progress attempt as submitted
            // with the answers recorded so far (unanswered = wrong).
            $this->gradeAttempt($attempt, []);

            return redirect()
                ->route('student.exams.result', $attempt)
                ->with('info', 'Time expired — your attempt was submitted automatically.');
        }

        if ($attempt === null) {
            $used = $exam->attempts()->where('user_id', $user->id)->count();

            if ($used >= $exam->max_attempts) {
                return redirect()
                    ->route('student.exams.index')
                    ->with('error', 'You have used all attempts for this exam.');
            }

            $attempt = ExamAttempt::create([
                'exam_id' => $exam->id,
                'user_id' => $user->id,
                'status' => ExamAttempt::STATUS_IN_PROGRESS,
                'started_at' => now(),
                'expires_at' => now()->addMinutes($exam->duration_minutes),
            ]);
        }

        // Serve questions WITHOUT correctness flags (never leak answers).
        $questions = $exam->questions()->with(['options' => fn ($q) => $q->orderBy('position')])->get()
            ->map(function ($question) {
                $question->options->each(fn ($option) => $option->makeHidden('is_correct'));

                return $question;
            });

        $secondsLeft = max(0, now()->diffInSeconds($attempt->expires_at, false));

        return view('student.exams.show', compact('exam', 'attempt', 'questions', 'secondsLeft'));
    }

    /**
     * Submit an attempt. Grading is entirely server-side: each selected
     * option is checked against the stored correct answer, points are
     * summed, percentage and pass/fail computed, then certificate
     * eligibility is re-evaluated.
     */
    public function submit(Request $request, ExamAttempt $attempt): RedirectResponse
    {
        $user = $request->user();

        abort_unless($attempt->user_id === $user->id, 403);
        abort_unless($attempt->status === ExamAttempt::STATUS_IN_PROGRESS, 404, 'This attempt is already submitted.');

        if ($attempt->isExpired()) {
            $this->gradeAttempt($attempt, []);

            return redirect()
                ->route('student.exams.result', $attempt)
                ->with('info', 'Time expired — your attempt was submitted automatically.');
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'integer'],
        ]);

        $this->gradeAttempt($attempt, $validated['answers'] ?? []);

        return redirect()
            ->route('student.exams.result', $attempt)
            ->with('success', 'Your attempt has been graded.');
    }

    /**
     * Result + full review (questions, your answer, correct answer).
     */
    public function result(Request $request, ExamAttempt $attempt): View
    {
        abort_unless($attempt->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $attempt->load([
            'exam.questions.options',
            'answers.question',
            'answers.selectedOption',
        ]);

        return view('student.exams.result', compact('attempt'));
    }

    /**
     * Grade an attempt with the given {question_id => option_id} map.
     * Runs in a transaction and triggers certificate evaluation.
     */
    private function gradeAttempt(ExamAttempt $attempt, array $answers): void
    {
        DB::transaction(function () use ($attempt, $answers) {
            $exam = $attempt->exam;
            $questions = $exam->questions()->with('options')->get();

            $score = 0.0;
            $maxScore = 0.0;

            $attempt->answers()->delete();

            foreach ($questions as $question) {
                $maxScore += $question->points;

                $selectedId = isset($answers[$question->id]) ? (int) $answers[$question->id] : null;

                $selected = null;
                if ($selectedId !== null) {
                    // Only accept options that truly belong to this question.
                    $selected = $question->options->firstWhere('id', $selectedId);
                }

                $isCorrect = $selected !== null && $selected->is_correct;

                if ($isCorrect) {
                    $score += $question->points;
                }

                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'question_option_id' => $selected?->id,
                    'is_correct' => $isCorrect,
                ]);
            }

            $percent = $maxScore > 0 ? round($score / $maxScore * 100, 2) : 0.0;

            $attempt->update([
                'status' => ExamAttempt::STATUS_COMPLETED,
                'score' => $score,
                'max_score' => $maxScore,
                'percent' => $percent,
                'passed' => $percent >= $exam->pass_percent,
                'submitted_at' => now(),
            ]);

            // Refresh enrollment grade + certificate eligibility.
            $enrollment = $attempt->user->enrollments()
                ->where('course_id', $exam->course_id)
                ->first();

            if ($enrollment !== null) {
                $this->enrollments->recalculateProgress($enrollment);
            }
        });
    }
}