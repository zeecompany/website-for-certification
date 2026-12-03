<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Exam;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function __construct(private readonly AuditService $audit)
    {
    }

    /** Exams of one course + quick-create. */
    public function index(Course $course): View
    {
        $this->authorizeOwner($course);

        $exams = $course->exams()->withCount('questions')->get();

        return view('instructor.exams.index', compact('course', 'exams'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeOwner($course);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration_minutes' => ['required', 'integer', 'between:5,300'],
            'pass_percent' => ['required', 'integer', 'between:1,100'],
            'max_attempts' => ['required', 'integer', 'between:1,10'],
        ]);

        $exam = $course->exams()->create([
            ...$data,
            'status' => Exam::STATUS_DRAFT,
        ]);

        $this->audit->log('exam.created', "Exam “{$exam->title}” created for “{$course->title}”.", $exam);

        return redirect()
            ->route('instructor.exams.edit', $exam)
            ->with('success', 'Exam created — now add its questions.');
    }

    /** Exam builder: settings + full question set in one form. */
    public function edit(Exam $exam): View
    {
        $this->authorizeOwner($exam);

        $exam->load(['questions.options', 'course']);

        return view('instructor.exams.edit', compact('exam'));
    }

    public function update(Request $request, Exam $exam): RedirectResponse
    {
        $this->authorizeOwner($exam);

        $exam->update($request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration_minutes' => ['required', 'integer', 'between:5,300'],
            'pass_percent' => ['required', 'integer', 'between:1,100'],
            'max_attempts' => ['required', 'integer', 'between:1,10'],
        ]));

        return back()->with('success', 'Exam settings saved.');
    }

    /**
     * Save the complete question set for an exam (atomic replace).
     *
     * Validation: 1–30 questions; each question has text, points and
     * 2–6 options with EXACTLY ONE correct option.
     */
    public function saveQuestions(Request $request, Exam $exam): RedirectResponse
    {
        $this->authorizeOwner($exam);

        abort_if(
            $exam->attempts()->whereIn('status', ['in_progress', 'completed'])->exists(),
            403,
            'This exam already has attempts and its questions can no longer be changed.',
        );

        $data = $request->validate([
            'questions' => ['required', 'array', 'min:1', 'max:30'],
            'questions.*.question_text' => ['required', 'string', 'max:2000'],
            'questions.*.points' => ['required', 'integer', 'between:1,100'],
            'questions.*.explanation' => ['nullable', 'string', 'max:2000'],
            'questions.*.options' => ['required', 'array', 'min:2', 'max:6'],
            'questions.*.options.*.option_text' => ['required', 'string', 'max:500'],
            'questions.*.correct' => ['required', 'integer', 'min:0', 'max:5'],
        ], [
            'questions.required' => 'Add at least one question.',
            'questions.*.options.min' => 'Each question needs at least 2 options.',
            'questions.*.correct.required' => 'Mark exactly one correct option per question.',
        ]);

        // The `correct` index must reference an existing option.
        foreach ($data['questions'] as $qi => $question) {
            if (! array_key_exists($question['correct'], $question['options'])) {
                return back()->withErrors(["questions.$qi.correct" => 'The correct-answer marker does not match any option.'])->withInput();
            }
        }

        DB::transaction(function () use ($exam, $data) {
            $exam->questions()->delete(); // options cascade

            foreach (array_values($data['questions']) as $pos => $q) {
                $question = $exam->questions()->create([
                    'question_text' => $q['question_text'],
                    'points' => $q['points'],
                    'explanation' => $q['explanation'] ?? null,
                    'position' => $pos + 1,
                ]);

                foreach (array_values($q['options']) as $oi => $option) {
                    $question->options()->create([
                        'option_text' => $option['option_text'],
                        'is_correct' => $oi === $q['correct'],
                        'position' => $oi + 1,
                    ]);
                }
            }
        });

        $this->audit->log(
            'exam.questions_saved',
            "Saved ".count($data['questions'])." questions for exam “{$exam->title}”.",
            $exam,
        );

        return back()->with('success', 'Questions saved.');
    }

    /** Publish an exam (draft -> published). Requires >=1 question. */
    public function publish(Exam $exam): RedirectResponse
    {
        $this->authorizeOwner($exam);

        if ($exam->questions()->count() < 1) {
            return back()->with('error', 'Add at least one question before publishing.');
        }

        $exam->update(['status' => Exam::STATUS_PUBLISHED, 'published_at' => now()]);

        $this->audit->log('exam.published', "Exam “{$exam->title}” published.", $exam);

        return back()->with('success', 'Exam published.');
    }

    public function archive(Exam $exam): RedirectResponse
    {
        $this->authorizeOwner($exam);

        $exam->update(['status' => Exam::STATUS_ARCHIVED]);

        $this->audit->log('exam.archived', "Exam “{$exam->title}” archived.", $exam);

        return back()->with('success', 'Exam archived.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $this->authorizeOwner($exam);

        abort_if($exam->attempts()->exists(), 403, 'Exams with attempts cannot be deleted.');

        $title = $exam->title;
        $exam->delete();

        $this->audit->log('exam.deleted', "Exam “{$title}” deleted.", null);

        return redirect()
            ->route('instructor.courses.exams.index', $exam->course_id)
            ->with('success', 'Exam deleted.');
    }

    /* ----------------------------------------------------------------- */

    private function authorizeOwner(Exam $exam): void
    {
        $user = request()->user();
        $course = $exam->course;

        abort_unless($user !== null && ($user->isAdmin() || ($course !== null && $course->instructor_id === $user->id)), 403);
    }
}