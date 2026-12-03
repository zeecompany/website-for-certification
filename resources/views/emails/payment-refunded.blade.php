@include('emails.partials.top', ['title' => 'Payment refunded'])

    <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
        Hi {{ $payment->payer_name ?: ($payment->user?->name ?? 'there') }} — a refund has been processed for your payment.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
           style="margin:0 0 20px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;">
        <tr>
            <td style="padding:18px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Invoice</td>
                        <td align="right" style="font-size:13px;font-weight:700;color:#0f172a;padding:4px 0;font-family:'JetBrains Mono',monospace;">{{ $payment->invoice_number }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Course</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;">{{ $payment->course?->title ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Amount refunded</td>
                        <td align="right" style="font-size:15px;font-weight:800;color:#dc2626;padding:4px 0;">{{ money($payment->amount, $payment->currency) }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Reason</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;max-width:320px;">{{ $reason }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 8px;font-size:14px;color:#334155;line-height:1.7;">
        The refund will appear on your statement according to your bank's timeline (typically 5–10 business days).
        Your enrollment status for this course has been updated accordingly.
    </p>
    <p style="margin:0;font-size:13px;color:#64748b;line-height:1.6;">
        If you did not expect this, please contact
        <a href="mailto:{{ setting('support_email', config('wazifiq.support_email')) }}" style="color:#4f46e5;text-decoration:none;">{{ setting('support_email', config('wazifiq.support_email')) }}</a>.
    </p>

@include('emails.partials.bottom')