<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobBoardController extends Controller
{
    /**
     * Public job board with search, filters and pagination.
     */
    public function index(Request $request): View
    {
        $jobs = JobPosting::open()
            ->with('organization')
            ->search($request->query('q'))
            ->when($request->filled('type'), fn ($q) => $q->where('employment_type', $request->query('type')))
            ->when($request->filled('workplace'), fn ($q) => $q->where('workplace', $request->query('workplace')))
            ->when($request->filled('level'), fn ($q) => $q->where('experience_level', $request->query('level')))
            ->when($request->filled('location'), fn ($q) => $q->where('location', 'like', '%'.$request->query('location').'%'))
            ->orderByDesc('posted_at')
            ->paginate(10)
            ->withQueryString();

        return view('public.jobs.index', [
            'jobs' => $jobs,
            'filters' => $request->only(['q', 'type', 'workplace', 'level', 'location']),
        ]);
    }

    /**
     * Job detail page. Only open (and unexpired) postings are public;
     * the owner organisation and admins may preview others.
     */
    public function show(string $slug, Request $request): View
    {
        $job = JobPosting::with(['organization', 'postedBy'])
            ->where('slug', $slug)
            ->firstOrFail();

        $user = $request->user();
        $mayPreview = $user !== null && (
            $user->isAdmin()
            || ($user->organization_id !== null && $user->organization_id === $job->organization_id)
        );

        abort_unless($job->isOpen() || $mayPreview, 404);

        if (! $job->isOpen()) {
            $request->session()->flash('preview_notice', 'You are previewing this posting — it is not currently open to the public.');
        } else {
            $job->increment('views_count');
        }

        $application = $user !== null
            ? $job->applications()->where('user_id', $user->id)->first()
            : null;

        $similar = JobPosting::open()
            ->where('id', '!=', $job->id)
            ->where('organization_id', '!=', $job->organization_id)
            ->when($job->employment_type, fn ($q) => $q->where('employment_type', $job->employment_type))
            ->with('organization')
            ->limit(3)
            ->get();

        return view('public.jobs.show', compact('job', 'application', 'similar'));
    }

    /**
     * Submit an application (CV + cover letter). One application per
     * user per job (enforced by a unique index and validated here).
     */
    public function apply(Request $request, JobPosting $job): RedirectResponse
    {
        abort_unless($job->isOpen(), 404, 'This position is no longer accepting applications.');

        $data = $request->validate([
            'cover_letter' => ['nullable', 'string', 'max:4000'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:'.config('wazifiq.uploads.cv_max_kb', 8192)],
        ], [
            'cv.required' => 'Please attach your CV (PDF, DOC or DOCX).',
            'cv.mimes' => 'The CV must be a PDF, DOC or DOCX file.',
            'cv.max' => 'The CV must not exceed '.round(config('wazifiq.uploads.cv_max_kb', 8192) / 1024, 1).' MB.',
        ]);

        $user = $request->user();

        if ($job->applications()->where('user_id', $user->id)->exists()) {
            return redirect()
                ->route('jobs.show', $job->slug)
                ->with('error', 'You have already applied to this position.');
        }

        $path = $request->file('cv')->store('cvs', 'local'); // private disk — served only to the owning organisation/admin

        $application = $job->applications()->create([
            'user_id' => $user->id,
            'cv_file' => $path,
            'cover_letter' => $data['cover_letter'] ?? null,
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        // Notify the employer (owner account or organisation contact email).
        $employer = $job->organization->owner;
        if ($employer !== null) {
            \Illuminate\Support\Facades\Mail::to($employer->email)
                ->send(new \App\Mail\ApplicationReceivedMail($application));

            Notifier::push(
                $employer,
                'application-received',
                'New application',
                "{$user->name} applied for “{$job->title}”.",
                route('employer.applications.show', $application),
            );
        }

        Notifier::push(
            $user,
            'application-submitted',
            'Application submitted',
            "Your application for “{$job->title}” at {$job->organization->name} was received.",
            route('jobs.show', $job->slug),
        );

        return redirect()
            ->route('jobs.show', $job->slug)
            ->with('success', 'Your application has been submitted. The employer has been notified.');
    }
}