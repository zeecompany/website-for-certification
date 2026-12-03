<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use App\Services\AuditService;
use App\Services\PermissionService;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function __construct(
        private readonly PermissionService $permissions,
        private readonly AuditService $audit,
    ) {
    }

    public function index(Request $request): View
    {
        abort_unless($this->permissions->canUser($request->user(), 'job.moderate'), 403);

        $query = JobPosting::with('organization')->withCount('applications')->latest();

        $status = $request->query('status');
        if (in_array($status, JobPosting::STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($request->filled('q')) {
            $like = '%'.$request->query('q').'%';
            $query->where(fn ($q) => $q->where('title', 'like', $like)->orWhereHas('organization', fn ($o) => $o->where('name', 'like', $like)));
        }

        $jobs = $query->paginate(15)->withQueryString();

        return view('admin.jobs.index', compact('jobs', 'status'));
    }

    /** Approve: pending -> open (goes live on the public job board). */
    public function approve(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'job.moderate'), 403);

        abort_unless($jobPosting->status === JobPosting::STATUS_PENDING, 404);

        $jobPosting->update([
            'status' => JobPosting::STATUS_OPEN,
            'posted_at' => now(),
            'review_note' => null,
        ]);

        $this->audit->log('job.approved', "Job “{$jobPosting->title}” approved and published.", $jobPosting);

        $this->notifyEmployer($jobPosting, 'Job approved ✅', "“{$jobPosting->title}” is now live on the Wazifiq job board.", route('employer.jobs.index'));

        return back()->with('success', 'Job approved — it is now publicly visible.');
    }

    /** Reject: pending -> draft with a mandatory note. */
    public function reject(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'job.moderate'), 403);

        abort_unless($jobPosting->status === JobPosting::STATUS_PENDING, 404);

        $data = $request->validate([
            'review_note' => ['required', 'string', 'max:1000'],
        ], [
            'review_note.required' => 'Please explain why this posting is sent back.',
        ]);

        $jobPosting->update([
            'status' => JobPosting::STATUS_DRAFT,
            'review_note' => $data['review_note'],
        ]);

        $this->audit->log('job.rejected', "Job “{$jobPosting->title}” sent back: {$data['review_note']}", $jobPosting);

        $this->notifyEmployer($jobPosting, 'Job needs changes', "“{$jobPosting->title}” was sent back: {$data['review_note']}", route('employer.jobs.edit', $jobPosting));

        return back()->with('success', 'Job sent back to the employer.');
    }

    public function close(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'job.moderate'), 403);

        abort_unless($jobPosting->status === JobPosting::STATUS_OPEN, 404);

        $jobPosting->update(['status' => JobPosting::STATUS_CLOSED]);

        $this->audit->log('job.closed', "Job “{$jobPosting->title}” closed by administrator.", $jobPosting);

        return back()->with('success', 'Job closed.');
    }

    private function notifyEmployer(JobPosting $job, string $title, string $message, string $url): void
    {
        $employer = $job->organization?->owner;

        if ($employer !== null) {
            Notifier::push($employer, 'job-moderation', $title, $message, $url);
        }
    }
}