<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\AuditService;
use App\Services\PermissionService;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobPostingController extends Controller
{
    public function __construct(
        private readonly PermissionService $permissions,
        private readonly AuditService $audit,
    ) {
    }

    public function index(Request $request): View
    {
        $query = $request->user()->organization->jobPostings()
            ->withCount('applications')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $jobs = $query->paginate(10)->withQueryString();

        return view('employer.jobs.index', compact('jobs'));
    }

    public function create(Request $request): View
    {
        abort_unless($this->permissions->canUser($request->user(), 'job.create'), 403);

        return view('employer.jobs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'job.create'), 403);

        $data = $this->validated($request);
        $organization = $request->user()->organization;

        $status = ($request->input('action') ?? 'submit') === 'draft'
            ? JobPosting::STATUS_DRAFT
            : JobPosting::STATUS_PENDING;

        $job = $organization->jobPostings()->create([
            ...$data,
            'posted_by' => $request->user()->id,
            'slug' => JobPosting::generateSlug($data['title']),
            'status' => $status,
            'posted_at' => null,
        ]);

        $this->audit->log('job.created', "Job “{$job->title}” created ({$status}).", $job);

        if ($status === JobPosting::STATUS_PENDING) {
            $this->notifyAdmins($job);
        }

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', $status === JobPosting::STATUS_DRAFT
                ? 'Draft saved. Submit it when you are ready.'
                : 'Job submitted — it will appear publicly once an administrator approves it.');
    }

    public function edit(Request $request, JobPosting $jobPosting): View
    {
        $this->authorizeOrg($request, $jobPosting);

        return view('employer.jobs.edit', ['jobPosting' => $jobPosting]);
    }

    public function update(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeOrg($request, $jobPosting);

        abort_if(
            in_array($jobPosting->status, [JobPosting::STATUS_OPEN, JobPosting::STATUS_ARCHIVED], true)
                && $request->input('action') !== 'resubmit',
            403,
            'Open postings cannot be edited. Close or archive it first, or resubmit for review.',
        );

        $data = $this->validated($request);

        $old = $jobPosting->only(array_keys($data));
        $jobPosting->update($data);

        if (($request->input('action') ?? 'save') === 'resubmit') {
            $jobPosting->update(['status' => JobPosting::STATUS_PENDING, 'review_note' => null]);
            $this->notifyAdmins($jobPosting);
        }

        $this->audit->log('job.updated', "Job “{$jobPosting->title}” updated.", $jobPosting, $old, $jobPosting->only(array_keys($old)));

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job saved.');
    }

    /** Employer withdraws a pending posting (pending -> draft). */
    public function withdraw(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeOrg($request, $jobPosting);

        abort_unless($jobPosting->status === JobPosting::STATUS_PENDING, 404);

        $jobPosting->update(['status' => JobPosting::STATUS_DRAFT]);
        $this->audit->log('job.withdrawn', "Job “{$jobPosting->title}” withdrawn from review.", $jobPosting);

        return back()->with('success', 'Posting withdrawn to draft.');
    }

    /** Employer closes an open posting (open -> closed). */
    public function close(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeOrg($request, $jobPosting);

        abort_unless($jobPosting->status === JobPosting::STATUS_OPEN, 404);

        $jobPosting->update(['status' => JobPosting::STATUS_CLOSED]);
        $this->audit->log('job.closed', "Job “{$jobPosting->title}” closed by employer.", $jobPosting);

        return back()->with('success', 'Posting closed.');
    }

    /** Employer archives a posting (draft/closed -> archived). */
    public function archive(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeOrg($request, $jobPosting);

        $jobPosting->update(['status' => JobPosting::STATUS_ARCHIVED]);
        $this->audit->log('job.archived', "Job “{$jobPosting->title}” archived.", $jobPosting);

        return back()->with('success', 'Posting archived.');
    }

    public function destroy(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeOrg($request, $jobPosting);

        abort_if($jobPosting->applications()->exists(), 403, 'Postings with applications cannot be deleted — archive them instead.');

        $title = $jobPosting->title;
        $jobPosting->delete();

        $this->audit->log('job.deleted', "Job “{$title}” deleted.", null);

        return redirect()->route('employer.jobs.index')->with('success', 'Job deleted.');
    }

    /* ----------------------------------------------------------------- */

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:20000'],
            'requirements' => ['nullable', 'string', 'max:8000'],
            'location' => ['required', 'string', 'max:160'],
            'workplace' => ['required', Rule::in(JobPosting::WORKPLACES)],
            'employment_type' => ['required', Rule::in(JobPosting::EMPLOYMENT_TYPES)],
            'experience_level' => ['required', Rule::in(JobPosting::EXPERIENCE_LEVELS)],
            'salary_min' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'salary_max' => ['nullable', 'numeric', 'gte:salary_min', 'max:999999'],
            'currency' => ['required', 'string', 'size:3'],
            'vacancies' => ['required', 'integer', 'between:1,999'],
            'expires_at' => ['nullable', 'date', 'after:today'],
        ], [
            'salary_max.gte' => 'Maximum salary must be greater than or equal to the minimum.',
            'expires_at.after' => 'Expiry date must be in the future.',
        ]);
    }

    private function authorizeOrg(Request $request, JobPosting $jobPosting): void
    {
        $user = $request->user();

        abort_unless(
            $user !== null && (
                $user->isAdmin()
                || ($user->organization_id !== null && $user->organization_id === $jobPosting->organization_id)
            ),
            403,
        );
    }

    private function notifyAdmins(JobPosting $job): void
    {
        foreach (User::where('role', User::ROLE_ADMIN)->get() as $admin) {
            Notifier::push(
                $admin,
                'job-pending',
                'Job awaiting approval',
                "“{$job->title}” ({$job->organization->name}) was submitted for review.",
                route('admin.jobs.index', ['status' => JobPosting::STATUS_PENDING]),
            );
        }
    }
}