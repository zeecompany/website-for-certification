@include('emails.partials.top', ['title' => 'Payment confirmed'])

    <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
        Hi {{ $payment->payer_name ?: ($payment->user?->name ?? 'there') }} — we have received and confirmed your payment.
        Your access is active immediately.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
           style="margin:0 0 20px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;">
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
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Amount</td>
                        <td align="right" style="font-size:15px;font-weight:800;color:#059669;padding:4px 0;">{{ money($payment->amount, $payment->currency) }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Method</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;text-transform:uppercase;">{{ $payment->method }}</td>
                    </tr>
                    <tr>
                        <td style="font-size:12px;color:#64748b;padding:4px 0;">Confirmed on</td>
                        <td align="right" style="font-size:13px;color:#0f172a;padding:4px 0;">{{ ($payment->paid_at ?? $payment->updated_at)?->format('F j, Y \a\t H:i') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    @if($payment->course)
        <table role="presentation" cellpadding="0" cellspacing="0">
            <tr>
                <td style="border-radius:10px;background:linear-gradient(120deg,#4f46e5,#7c3aed);">
                    <a href="{{ route('student.learning.show', $payment->course->slug) }}"
                       style="display:inline-block;padding:13px 26px;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">
                        Go to my course →
                    </a>
                </td>
            </tr>
        </table>
    @endif

@include('emails.partials.bottom')