<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function __construct(private readonly AuditService $audit)
    {
    }

    /** Lesson manager for one course (list + inline forms). */
    public function index(Course $course): View
    {
        $this->authorizeOwner($course);

        $lessons = $course->lessons()->get();

        return view('instructor.lessons.index', compact('course', 'lessons'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeOwner($course);

        $data = $this->validated($request);

        $position = $request->filled('position')
            ? (int) $request->input('position')
            : ($course->lessons()->max('position') + 1);

        // Shift later lessons down to make room.
        Lesson::where('course_id', $course->id)->where('position', '>=', $position)->increment('position');

        $lesson = $course->lessons()->create([
            ...collect($data)->except(['video', 'pdf'])->all(),
            'position' => $position,
            'video_url' => $data['video_url'] ?? null,
        ]);

        if ($request->hasFile('video')) {
            $lesson->update(['video_file' => $request->file('video')->store('videos', 'public')]);
        }

        if ($request->hasFile('pdf')) {
            $lesson->update(['pdf_file' => $request->file('pdf')->store('pdfs', 'public')]);
        }

        $this->audit->log('lesson.created', "Lesson “{$lesson->title}” added to “{$course->title}”.", $lesson);

        return back()->with('success', 'Lesson added.');
    }

    public function update(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorizeOwner($course);
        abort_unless($lesson->course_id === $course->id, 404);

        $data = $this->validated($request, $lesson);

        $lesson->update([
            ...collect($data)->except(['video', 'pdf', 'video_url'])->all(),
            'video_url' => $data['video_url'] ?? $lesson->video_url,
        ]);

        if ($request->hasFile('video')) {
            if ($lesson->video_file) {
                Storage::disk('public')->delete($lesson->video_file);
            }
            $lesson->update(['video_file' => $request->file('video')->store('videos', 'public')]);
        }

        if ($request->hasFile('pdf')) {
            if ($lesson->pdf_file) {
                Storage::disk('public')->delete($lesson->pdf_file);
            }
            $lesson->update(['pdf_file' => $request->file('pdf')->store('pdfs', 'public')]);
        }

        $this->audit->log('lesson.updated', "Lesson “{$lesson->title}” updated.", $lesson);

        return back()->with('success', 'Lesson saved.');
    }

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorizeOwner($course);
        abort_unless($lesson->course_id === $course->id, 404);

        if ($lesson->video_file) {
            Storage::disk('public')->delete($lesson->video_file);
        }
        if ($lesson->pdf_file) {
            Storage::disk('public')->delete($lesson->pdf_file);
        }

        $title = $lesson->title;
        $lesson->delete();

        // Re-pack positions.
        foreach ($course->lessons()->orderBy('position')->get() as $i => $l) {
            $l->update(['position' => $i + 1]);
        }

        $this->audit->log('lesson.deleted', "Lesson “{$title}” deleted from “{$course->title}”.", null);

        return back()->with('success', 'Lesson deleted.');
    }

    /**
     * Reorder: move a lesson up or down by one position (swap).
     */
    public function move(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorizeOwner($course);
        abort_unless($lesson->course_id === $course->id, 404);

        $direction = $request->input('direction') === 'up' ? -1 : 1;

        $neighbour = $course->lessons()
            ->where('position', $lesson->position + $direction)
            ->first();

        if ($neighbour === null) {
            return back()->with('info', 'Already at the ' . ($direction === -1 ? 'top' : 'bottom') . '.');
        }

        [$lesson->position, $neighbour->position] = [$neighbour->position, $lesson->position];
        $lesson->save();
        $neighbour->save();

        return back()->with('success', 'Order updated.');
    }

    /* ----------------------------------------------------------------- */

    private function validated(Request $request, ?Lesson $lesson = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['nullable', 'string', 'max:20000'],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'video' => [
                'nullable',
                'file',
                'mimes:'.implode(',', config('wazifiq.uploads.video_allowed_extensions', ['mp4', 'webm', 'mov'])),
                'max:102400', // 100 MB
            ],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:20480'], // 20 MB
            'duration_minutes' => ['nullable', 'integer', 'between:0,1440'],
            'is_preview' => ['nullable', 'boolean'],
        ], [
            'video.mimes' => 'Video must be MP4, WEBM or MOV.',
            'pdf.mimes' => 'Resource must be a PDF file.',
        ]);
    }

    private function authorizeOwner(Course $course): void
    {
        $user = request()->user();

        abort_unless($user !== null && ($user->isAdmin() || $course->instructor_id === $user->id), 403);
    }
}