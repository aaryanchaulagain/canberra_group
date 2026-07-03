@props([
    'title',
    'siteName',
    'logoUrl' => null,
    'footerNote' => null,
])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background:#eef2f6;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f6;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #dbe3ec;">
                    <tr>
                        <td style="background:linear-gradient(90deg,#0b3b3f 0%,#0f5c57 55%,#147a6b 100%);padding:22px 28px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="vertical-align:middle;width:72px;">
                                        @if ($logoUrl)
                                            <img src="{{ $logoUrl }}" alt="{{ $siteName }}" width="52" height="52" style="display:block;border-radius:10px;background:#ffffff;padding:4px;">
                                        @else
                                            <div style="width:52px;height:52px;border-radius:10px;background:#ffffff;color:#0f5c57;font-weight:700;font-size:14px;line-height:52px;text-align:center;">
                                                {{ strtoupper(substr($siteName, 0, 2)) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td style="vertical-align:middle;padding-left:14px;">
                                        <h1 style="margin:0;font-size:28px;line-height:1.2;color:#ffffff;font-weight:700;">{{ $title }}</h1>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 28px 10px 28px;font-size:15px;line-height:1.65;color:#1e293b;">
                            {{ $slot }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 28px 24px 28px;background:#f8fafc;border-top:1px solid #e2e8f0;font-size:12px;line-height:1.6;color:#94a3b8;text-align:center;">
                            {{ $footerNote ?? __('This is a transactional message from :site.', ['site' => $siteName]) }}
                            <br>
                            &copy; {{ date('Y') }} {{ $siteName }}. {{ __('All rights reserved.') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
