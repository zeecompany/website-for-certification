                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background:#f8fafc;border-top:1px solid #e2e8f0;">
                            <p style="margin:0;font-size:12px;color:#64748b;line-height:1.6;">
                                You are receiving this email because you have an account on {{ $mailSiteName ?? setting('site_name', 'Wazifiq') }}.
                                Questions? Reply to this email or write to
                                <a href="mailto:{{ $mailSupport ?? setting('support_email', config('wazifiq.support_email')) }}" style="color:#4f46e5;text-decoration:none;">{{ $mailSupport ?? setting('support_email', config('wazifiq.support_email')) }}</a>.
                            </p>
                            <p style="margin:10px 0 0;font-size:11px;color:#94a3b8;">Developed by Zain Shami.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>