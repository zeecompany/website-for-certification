<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Super Admin overview: platform-wide KPIs, a 14-day enrollment
     * trend and revenue trend (inline SVG charts rendered from real
     * data), pending review queues and the latest audit activity.
     */
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'students' => User::where('role', User::ROLE_STUDENT)->count(),
            'instructors' => User::where('role', User::ROLE_INSTRUCTOR)->count(),
            'employers' => User::where('role', User::ROLE_EMPLOYER)->count(),
            'courses_published' => Course::where('status', Course::STATUS_PUBLISHED)->count(),
            'courses_pending' => Course::where('status', Course::STATUS_PENDING)->count(),
            'jobs_open' => JobPosting::where('status', JobPosting::STATUS_OPEN)->count(),
            'jobs_pending' => JobPosting::where('status', JobPosting::STATUS_PENDING)->count(),
            'applications' => JobApplication::count(),
            'revenue' => (float) Payment::where('status', Payment::STATUS_PAID)->sum('amount'),
            'payments_pending' => Payment::where('status', Payment::STATUS_PENDING)->count(),
            'deactivated_users' => User::where('is_active', false)->count(),
        ];

        $enrollmentTrend = $this->trend(Enrollment::query(), 'enrolled_at', 14);
        $revenueTrend = $this->trend(
            Payment::query()->where('status', Payment::STATUS_PAID),
            'paid_at',
            14,
            true,
        );

        $pendingCourses = Course::where('status', Course::STATUS_PENDING)
            ->with('instructor')
            ->oldest('submitted_at')
            ->limit(5)
            ->get();

        $pendingJobs = JobPosting::where('status', JobPosting::STATUS_PENDING)
            ->with('organization')
            ->latest()
            ->limit(5)
            ->get();

        $pendingPayments = Payment::where('status', Payment::STATUS_PENDING)
            ->with('course')
            ->latest()
            ->limit(5)
            ->get();

        $recentAudit = \App\Models\AuditLog::with('user')->latest()->limit(8)->get();

        return view('admin.dashboard', compact(
            'stats', 'enrollmentTrend', 'revenueTrend',
            'pendingCourses', 'pendingJobs', 'pendingPayments', 'recentAudit',
        ));
    }

    /**
     * Daily counts (or sums) for the last $days days, zero-filled.
     */
    private function trend($query, string $dateColumn, int $days, bool $sumAmounts = false): array
    {
        $since = Carbon::today()->subDays($days - 1);

        $rows = $query
            ->where($dateColumn, '>=', $since)
            ->get([$dateColumn, 'amount'])
            ->groupBy(fn ($row) => Carbon::parse($row->$dateColumn)->toDateString());

        $trend = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i)->toDateString();
            $dayRows = $rows->get($day, collect());

            $trend[] = [
                'date' => $day,
                'label' => Carbon::parse($day)->format('d M'),
                'value' => $sumAmounts
                    ? (float) $dayRows->sum('amount')
                    : $dayRows->count(),
            ];
        }

        return $trend;
    }
}