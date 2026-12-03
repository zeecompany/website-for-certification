@include('emails.partials.top', ['title' => 'Application update'])

    <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
        Hi {{ $application->applicant->name }} — there is an update on your application.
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
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">New status</td>
                        <td align="right" style="padding:4px 0;">
                            @php
                                $badgeColor = match($application->status) {
                                    'hired' => '#059669',
                                    'shortlisted' => '#4f46e5',
                                    'rejected' => '#dc2626',
                                    default => '#0891b2',
                                };
                            @endphp
                            <span style="display:inline-block;padding:4px 12px;border-radius:999px;background:#ffffff;border:1px solid #e2e8f0;font-size:12px;font-weight:800;color:{{ $badgeColor }};text-transform:uppercase;">
                                {{ str_replace('_', ' ', $application->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Updated</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;">{{ ($application->reviewed_at ?? $application->updated_at)?->format('F j, Y \a\t H:i') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table role="presentation" cellpadding="0" cellspacing="0">
        <tr>
            <td style="border-radius:10px;background:linear-gradient(120deg,#4f46e5,#7c3aed);">
                <a href="{{ route('student.applications.index') }}"
                   style="display:inline-block;padding:13px 26px;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">
                    View my applications →
                </a>
            </td>
        </tr>
    </table>

@include('emails.partials.bottom')