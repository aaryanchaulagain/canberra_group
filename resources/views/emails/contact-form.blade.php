<x-emails.layout>
    <h1 style="margin: 0 0 16px; font-size: 20px;">{{ __('New Contact Form Submission') }}</h1>

    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px;">
        <tr>
            <td style="padding: 8px 0; color: #64748b; width: 120px;">{{ __('Site') }}</td>
            <td style="padding: 8px 0;">{{ $contact->site_key }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b;">{{ __('Name') }}</td>
            <td style="padding: 8px 0;">{{ $contact->name }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b;">{{ __('Email') }}</td>
            <td style="padding: 8px 0;"><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
        </tr>
        @if ($contact->phone)
            <tr>
                <td style="padding: 8px 0; color: #64748b;">{{ __('Phone') }}</td>
                <td style="padding: 8px 0;">{{ $contact->phone }}</td>
            </tr>
        @endif
        @if ($contact->subject)
            <tr>
                <td style="padding: 8px 0; color: #64748b;">{{ __('Subject') }}</td>
                <td style="padding: 8px 0;">{{ $contact->subject }}</td>
            </tr>
        @endif
        <tr>
            <td style="padding: 8px 0; color: #64748b; vertical-align: top;">{{ __('Message') }}</td>
            <td style="padding: 8px 0; white-space: pre-wrap;">{{ $contact->message }}</td>
        </tr>
    </table>
</x-emails.layout>
