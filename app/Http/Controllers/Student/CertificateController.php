<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateController extends Controller
{
    /** All certificates earned by the student. */
    public function index(Request $request): View
    {
        $certificates = $request->user()
            ->certificates()
            ->with('course')
            ->latest('issued_at')
            ->paginate(9);

        return view('student.certificates.index', compact('certificates'));
    }

    /**
     * Printable certificate view (owner or admin only).
     */
    public function show(Request $request, Certificate $certificate): View
    {
        $user = $request->user();

        abort_unless($certificate->user_id === $user->id || $user->isAdmin(), 403);

        $certificate->load(['user', 'course', 'examAttempt']);

        return view('student.certificates.show', compact('certificate'));
    }
}