<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function __construct(private readonly QrCodeService $qr)
    {
    }

    /**
     * Landing page of the public certificate verification service.
     */
    public function index(): View
    {
        return view('public.verify.index');
    }

    /**
     * Resolve a verification code (certificate UUID) and render the
     * public verification result. Active and revoked certificates both
     * resolve — the state is shown explicitly.
     */
    public function show(string $code): View
    {
        $certificate = Certificate::where('uuid', $code)
            ->with(['user', 'course', 'examAttempt'])
            ->firstOrFail();

        return view('public.verify.show', compact('certificate'));
    }

    /**
     * QR code (SVG) for a certificate — embedded on the printable
     * certificate and the public verification page.
     */
    public function qr(Certificate $certificate): Response
    {
        $svg = $this->qr->svg($certificate->verificationUrl(), 240);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}