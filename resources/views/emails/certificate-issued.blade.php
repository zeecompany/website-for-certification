@include('emails.partials.top', ['title' => '🎉 Certificate issued'])

    <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
        Congratulations {{ $certificate->user->name }}! You have completed
        <strong style="color:#0f172a;">{{ $certificate->course->title }}</strong> and passed the certification exam.
        Your certificate has been issued.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
           style="margin:0 0 20px;background:linear-gradient(135deg,#eef2ff,#ecfeff);border:1px solid #c7d2fe;border-radius:12px;">
        <tr>
            <td style="padding:20px;text-align:center;">
                <div style="font-size:11px;letter-spacing:.3em;text-transform:uppercase;color:#4f46e5;font-weight:700;">Certificate of Completion</div>
                <div style="font-size:22px;font-weight:800;color:#312e81;margin-top:8px;">{{ $certificate->course->title }}</div>
                <div style="font-size:13px;color:#475569;margin-top:6px;font-family:'JetBrains Mono',monospace;">{{ $certificate->certificate_number }}</div>
                @if($certificate->examAttempt)
                    <div style="font-size:12px;color:#64748b;margin-top:6px;">Exam score: {{ number_format((float) $certificate->examAttempt->percent, 1) }}%</div>
                @endif
            </td>
        </tr>
    </table>

    <p style="margin:0 0 16px;font-size:14px;color:#334155;line-height:1.7;">
        Anyone can verify this certificate — free, forever, no login required — at its public verification page.
        A QR code is embedded on the printable certificate for instant mobile verification.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0">
        <tr>
            <td style="border-radius:10px;background:linear-gradient(120deg,#4f46e5,#7c3aed);">
                <a href="{{ $certificate->verificationUrl() }}"
                   style="display:inline-block;padding:13px 26px;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">
                    View &amp; print my certificate →
                </a>
            </td>
        </tr>
    </table>

@include('emails.partials.bottom')