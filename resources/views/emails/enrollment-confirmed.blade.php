@include('emails.partials.top', ['title' => 'Enrollment confirmed'])

    <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
        Hi {{ $enrollment->user->name }}, your place on
        <strong style="color:#0f172a;">{{ $enrollment->course->title }}</strong> is confirmed.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
           style="margin:0 0 20px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;">
        <tr>
            <td style="padding:18px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Course</td>
                        <td align="right" style="font-size:13px;font-weight:700;color:#0f172a;padding:4px 0;">{{ $enrollment->course->title }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Instructor</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;">{{ $enrollment->course->instructor?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Enrolled on</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;">{{ $enrollment->enrolled_at?->format('F j, Y') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 16px;font-size:14px;color:#334155;line-height:1.7;">
        Finish 100% of the lessons and pass the certification exam to unlock your QR-verified certificate.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0">
        <tr>
            <td style="border-radius:10px;background:linear-gradient(120deg,#4f46e5,#7c3aed);">
                <a href="{{ route('student.learning.show', $enrollment->course->slug) }}"
                   style="display:inline-block;padding:13px 26px;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">
                    Start learning →
                </a>
            </td>
        </tr>
    </table>

@include('emails.partials.bottom')