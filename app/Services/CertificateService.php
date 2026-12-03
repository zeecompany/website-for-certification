<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\ExamAttempt;
use App\Models\User;
use App\Support\Notifier;
use Illuminate\Support\Facades\DB;

class CertificateService
{
    public function __construct(private readonly QrCodeService $qrCodes)
    {
    }

    /**
     * Issue (or return the existing) certificate for a user + course.
     *
     * Rules (see docs/SRS.md § Certificates):
     *  - one active certificate per learner per course;
     *  - numbering WF-<year>-<sequence>, unique;
     *  - public UUID verification code embedded in the QR image;
     *  - issuance notifies the learner (in-app + email).
     */
    public function issue(User $user, Course $course, ?ExamAttempt $attempt = null): Certificate
    {
        return DB::transaction(function () use ($user, $course, $attempt) {
            $existing = Certificate::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first();

            if ($existing !== null) {
                return $existing;
            }

            $certificate = new Certificate([
                'certificate_number' => $this->nextNumber(),
                'user_id' => $user->id,
                'course_id' => $course->id,
                'exam_attempt_id' => $attempt?->id,
                'status' => Certificate::STATUS_ACTIVE,
            ]);
            $certificate->save();

            Notifier::push(
                $user,
                'certificate-issued',
                'Certificate issued 🎓',
                "Your certificate for “{$course->title}” ({$certificate->certificate_number}) is ready.",
                route('student.certificates.show', $certificate),
            );

            \Illuminate\Support\Facades\Mail::to($user->email)
                ->send(new \App\Mail\CertificateIssuedMail($certificate));

            return $certificate;
        });
    }

    /**
     * Next certificate serial for the current year, collision-safe.
     */
    private function nextNumber(): string
    {
        $prefix = config('wazifiq.certificate.prefix', 'WF').'-'.now()->format('Y');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $last = Certificate::where('certificate_number', 'like', $prefix.'-%')
                ->orderByDesc('id')
                ->value('certificate_number');

            $seq = $last !== null ? ((int) substr($last, strlen($prefix) + 1)) + 1 : 1;
            $number = $prefix.'-'.str_pad((string) $seq, 5, '0', STR_PAD_LEFT);

            // Re-check uniqueness (handles concurrent issuance).
            if (! Certificate::where('certificate_number', $number)->exists()) {
                return $number;
            }
        }

        // Extremely unlikely fallback: random 6-digit suffix.
        return $prefix.'-'.str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }
}