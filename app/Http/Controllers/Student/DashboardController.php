<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $enrollments = $user->enrollments()->with('course.lessons')->latest('enrolled_at');

        $stats = [
            'enrolled' => (clone $enrollments)->count(),
            'in_progress' => (clone $enrollments)->where('status', Enrollment::STATUS_ACTIVE)->count(),
            'completed' => (clone $enrollments)->where('status', Enrollment::STATUS_COMPLETED)->count(),
            'certificates' => $user->certificates()->count(),
        ];

        $continue = (clone $enrollments)
            ->where('status', Enrollment::STATUS_ACTIVE)
            ->orderByDesc('enrollments.updated_at')
            ->limit(3)
            ->get();

        $recentCertificates = $user->certificates()
            ->with('course')
            ->latest('issued_at')
            ->limit(3)
            ->get();

        $notifications = DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $user->id)
            ->latest('created_at')
            ->limit(8)
            ->get()
            ->map(function ($row) {
                $data = json_decode($row->data, true) ?: [];

                return (object) [
                    'title' => $data['title'] ?? 'Notification',
                    'message' => $data['message'] ?? '',
                    'url' => $data['url'] ?? null,
                    'read_at' => $row->read_at,
                    'created_at' => $row->created_at,
                ];
            });

        return view('student.dashboard', compact('stats', 'continue', 'recentCertificates', 'notifications'));
    }
}