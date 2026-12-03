@include('emails.partials.top', ['title' => 'New contact message'])

    <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
        Someone submitted the contact form. Reply directly to this email — it is addressed to the sender.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
           style="margin:0 0 20px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;">
        <tr>
            <td style="padding:18px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">From</td>
                        <td align="right" style="font-size:13px;font-weight:700;color:#0f172a;padding:4px 0;">{{ $name }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Email</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;">{{ $email }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div style="margin:0 0 8px;padding:18px 20px;background:#ffffff;border:1px solid #e2e8f0;border-left:4px solid #4f46e5;border-radius:10px;font-size:14px;color:#334155;line-height:1.7;white-space:pre-wrap;">{{ $message }}</div>

@include('emails.partials.bottom')