@include('emails.partials.top', ['title' => 'Welcome to '.setting('site_name', 'Wazifiq').', '.$user->name.'!'])

    <p style="margin:0 0 16px;font-size:15px;line-height:1.7;color:#334155;">
        Your account is ready. Here is what you can do right away:
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 20px;">
        @if($user->role === \App\Models\User::ROLE_STUDENT)
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">🎓 &nbsp;Enrol in courses and learn at your own pace</td></tr>
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">📜 &nbsp;Earn QR-verified certificates you can share anywhere</td></tr>
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">💼 &nbsp;Apply to real openings on the international job board</td></tr>
        @elseif($user->role === \App\Models\User::ROLE_INSTRUCTOR)
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">📚 &nbsp;Create your first course in minutes</td></tr>
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">✅ &nbsp;Submit it for review — approved courses go live immediately</td></tr>
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">💰 &nbsp;Track real earnings from confirmed student payments</td></tr>
        @elseif($user->role === \App\Models\User::ROLE_EMPLOYER)
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">🏢 &nbsp;Complete your company profile</td></tr>
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">📝 &nbsp;Post jobs — approved postings reach verified candidates</td></tr>
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">🔍 &nbsp;Review applicants with verified certificates on file</td></tr>
        @else
            <tr><td style="padding:8px 0;font-size:14px;color:#334155;">🛡️ &nbsp;You have full administrative access to the platform console</td></tr>
        @endif
    </table>

    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:4px 0 8px;">
        <tr>
            <td style="border-radius:10px;background:linear-gradient(120deg,#4f46e5,#7c3aed);">
                <a href="{{ url('/'.$user->homeRoute()) }}"
                   style="display:inline-block;padding:13px 26px;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">
                    Open my dashboard →
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:18px 0 0;font-size:13px;color:#64748b;line-height:1.6;">
        For your security, keep your password private. You can change it anytime from Profile settings.
    </p>

@include('emails.partials.bottom')