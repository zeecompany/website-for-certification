@include('emails.partials.top', ['title' => 'Application received'])

    <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
        Hi {{ $application->applicant->name }} — your application was submitted successfully.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
           style="margin:0 0 20px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;">
        <tr>
            <td style="padding:18px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Position</td>
                        <td align="right" style="font-size:13px;font-weight:700;color:#0f172a;padding:4px 0;">{{ $application->jobPosting->title }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Company</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;">{{ $application->jobPosting->organization?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Submitted</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;">{{ $application->applied_at?->format('F j, Y \a\t H:i') }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Status</td>
                        <td align="right" style="font-size:13px;font-weight:700;color:#4f46e5;padding:4px 0;text-transform:uppercase;">{{ str_replace('_', ' ', $application->status) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 8px;font-size:14px;color:#334155;line-height:1.7;">
        You can track this application — and every future one — from your applications page.
        The employer will be able to see your verified certificates alongside your CV.
    </p>

    <table role="presentation" cellpadding="0" cellspacing="0">
        <tr>
            <td style="border-radius:10px;background:linear-gradient(120deg,#4f46e5,#7c3aed);">
                <a href="{{ route('student.applications.index') }}"
                   style="display:inline-block;padding:13px 26px;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">
                    Track my application →
                </a>
            </td>
        </tr>
    </table>

@include('emails.partials.bottom')