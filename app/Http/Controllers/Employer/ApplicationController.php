<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationStatusUpdatedMail;
use App\Models\JobApplication;
use App\Services\AuditService;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(private readonly AuditService $audit)
    {
    }

    /**
     * All applications for the employer's own job postings, filterable
     * by posting and status. Never exposes other organisations' data.
     */
    public function index(Request $request): View
    {
        $orgJobIds = $request->user()->organization?->jobPostings()->pluck('id') ?? collect();

        $query = JobApplication::whereIn('job_posting_id', $orgJobIds)
            ->with(['jobPosting', 'applicant'])
            ->latest('applied_at');

        if ($request->filled('job')) {
            $query->where('job_posting_id', $request->query('job'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $applications = $query->paginate(15)->withQueryString();

        $jobs = $request->user()->organization?->jobPostings()->get() ?? collect();

        return view('employer.applications.index', compact('applications', 'jobs'));
    }

    public function show(Request $request, JobApplication $application): View
    {
        $this->authorizeOrg($request, $application);

        $application->load(['jobPosting', 'applicant', 'reviewer']);

        return view('employer.applications.show', compact('application'));
    }

    /**
     * Reviewer updates an application status. Transitions:
     * pending -> reviewing -> shortlisted|rejected -> hired.
     * The applicant is notified (in-app + email); the change is audited.
     */
    public function updateStatus(Request $request, JobApplication $application): RedirectResponse
    {
        $this->authorizeOrg($request, $application);

        $data = $request->validate([
            'status' => ['required', Rule::in([
                JobApplication::STATUS_REVIEWING,
                JobApplication::STATUS_SHORTLISTED,
                JobApplication::STATUS_REJECTED,
                JobApplication::STATUS_HIRED,
            ])],
        ]);

        $old = $application->status;

        $application->update([
            'status' => $data['status'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $this->audit->log(
            'application.status_updated',
            "Application #{$application->id} for “{$application->jobPosting->title}” moved {$old} → {$data['status']}.",
            $application,
            ['status' => $old],
            ['status' => $data['status']],
        );

        $label = ucfirst(str_replace('_', ' ', $data['status']));

        Notifier::push(
            $application->applicant,
            'application-status',
            'Application update',
            "Your application for “{$application->jobPosting->title}” is now: {$label}.",
            route('jobs.show', $application->jobPosting->slug),
        );

        Mail::to($application->applicant->email)->send(new ApplicationStatusUpdatedMail($application->fresh()));

        return back()->with('success', "Applicant marked as {$label}.");
    }

    /**
     * Stream the applicant's CV (private disk). Only the owning
     * organisation's members and admins can download it — CVs are
     * treated as private personal data.
     */
    public function downloadCv(Request $request, JobApplication $application): StreamedResponse
    {
        $this->authorizeOrg($request, $application);

        abort_unless($application->cv_file !== null, 404, 'No CV was attached to this application.');
        abort_unless(Storage::disk('local')->exists($application->cv_file), 404, 'The CV file is no longer available.');

        $name = \Illuminate\Support\Str::slug($application->applicant->name).'-cv';

        return Storage::disk('local')->download($application->cv_file, $name.'.'.pathinfo($application->cv_file, PATHINFO_EXTENSION));
    }

    private function authorizeOrg(Request $request, JobApplication $application): void
    {
        $user = $request->user();
        $application->loadMissing('jobPosting');

        abort_unless(
            $user !== null && (
                $user->isAdmin()
                || ($user->organization_id !== null && $user->organization_id === $application->jobPosting->organization_id)
            ),
            403,
        );
    }
}