<x-emails.layout>
    <h1 style="margin: 0 0 16px; font-size: 20px;">{{ __('New Lead Enquiry') }}</h1>

    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px;">
        <tr>
            <td style="padding: 8px 0; color: #64748b; width: 120px;">{{ __('Site') }}</td>
            <td style="padding: 8px 0;">{{ $lead->site_key }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b;">{{ __('Service') }}</td>
            <td style="padding: 8px 0;">{{ $lead->service_type }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b;">{{ __('Name') }}</td>
            <td style="padding: 8px 0;">{{ $lead->name }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #64748b;">{{ __('Email') }}</td>
            <td style="padding: 8px 0;"><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></td>
        </tr>
        @if ($lead->phone)
            <tr>
                <td style="padding: 8px 0; color: #64748b;">{{ __('Phone') }}</td>
                <td style="padding: 8px 0;">{{ $lead->phone }}</td>
            </tr>
        @endif
        @if ($lead->message)
            <tr>
                <td style="padding: 8px 0; color: #64748b; vertical-align: top;">{{ __('Message') }}</td>
                <td style="padding: 8px 0; white-space: pre-wrap;">{{ $lead->message }}</td>
            </tr>
        @endif
    </table>
</x-emails.layout>
