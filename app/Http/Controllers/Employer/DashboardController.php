<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Employer overview. ALL queries are scoped to the signed-in
     * employer's organisation — one organisation can never see another's
     * postings or applicants (strict data isolation).
     */
    public function index(Request $request): View
    {
        $organization = $this->organization($request);

        $jobIds = $organization->jobPostings()->pluck('id');

        $stats = [
            'jobs_open' => $organization->jobPostings()->where('status', JobPosting::STATUS_OPEN)->count(),
            'jobs_pending' => $organization->jobPostings()->where('status', JobPosting::STATUS_PENDING)->count(),
            'applications' => JobApplication::whereIn('job_posting_id', $jobIds)->count(),
            'applications_new' => JobApplication::whereIn('job_posting_id', $jobIds)->where('status', JobApplication::STATUS_PENDING)->count(),
        ];

        $recentApplications = JobApplication::whereIn('job_posting_id', $jobIds)
            ->with(['jobPosting', 'applicant'])
            ->latest('applied_at')
            ->limit(6)
            ->get();

        $jobs = $organization->jobPostings()
            ->withCount('applications')
            ->latest()
            ->limit(5)
            ->get();

        return view('employer.dashboard', compact('organization', 'stats', 'recentApplications', 'jobs'));
    }

    private function organization(Request $request): Organization
    {
        $organization = $request->user()->organization;

        abort_if($organization === null, 403, 'No organisation is linked to your account. Please contact support.');

        return $organization;
    }
}