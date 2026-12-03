{{-- Email shell header. Expects $title (string) and optional $preheader. --}}
@php
    $mailSiteName = $mailSiteName ?? setting('site_name', 'Wazifiq');
    $mailSupport = $mailSupport ?? setting('support_email', config('wazifiq.support_email'));
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Inter',-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:linear-gradient(120deg,#4f46e5 0%,#7c3aed 55%,#06b6d4 100%);padding:26px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="color:#ffffff;font-size:20px;font-weight:800;letter-spacing:-.02em;">
                                        {{ $mailSiteName }}
                                    </td>
                                    <td align="right" style="color:rgba(255,255,255,.85);font-size:12px;font-weight:600;">
                                        Learn · Certify · Get hired
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <h1 style="margin:0 0 6px;font-size:22px;font-weight:800;letter-spacing:-.02em;color:#0f172a;">{{ $title }}</h1>