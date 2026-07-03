<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
</head>
<body style="font-family: Inter, Arial, sans-serif; line-height: 1.6; color: #0f172a; background: #f8fafc; margin: 0; padding: 24px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0;">
        <tr>
            <td style="background: #0f172a; color: #ffffff; padding: 20px 24px; font-size: 18px; font-weight: 600;">
                {{ config('app.name') }}
            </td>
        </tr>
        <tr>
            <td style="padding: 24px;">
                {{ $slot }}
            </td>
        </tr>
        <tr>
            <td style="padding: 16px 24px; background: #f8fafc; font-size: 12px; color: #64748b;">
                &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}
            </td>
        </tr>
    </table>
</body>
</html>
