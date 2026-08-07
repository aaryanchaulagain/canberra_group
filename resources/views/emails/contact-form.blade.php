<x-emails.branded
    :title="$enquiry->siteName() . ' — New Contact Enquiry'"
    :site-name="$enquiry->siteName()"
    :logo-url="$enquiry->logoUrl()"
    :footer-note="__('This notification was generated automatically from the :site website.', ['site' => $enquiry->siteName()])"
>
    <p style="margin:0 0 14px;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:#64748b;font-weight:700;">
        {{ __('New Contact Enquiry') }}
    </p>

    <p style="margin:0 0 18px;">
        A new enquiry has been submitted through
        <strong style="color:#0f5c57;">{{ $enquiry->siteName() }}</strong>
        (<span style="color:#64748b;">(reference {{ $enquiry->reference() }})</span>.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7f8;border:1px solid #d9e4e6;border-radius:12px;margin:0 0 20px;">
        <tr>
            <td style="padding:18px 20px;font-size:14px;line-height:1.7;color:#0f172a;">
                <p style="margin:0 0 8px;"><strong>{{ __('Customer') }}:</strong> {{ $contact->name }}</p>
                <p style="margin:0 0 8px;"><strong>{{ __('Email') }}:</strong> <a href="mailto:{{ $contact->email }}" style="color:#0f5c57;text-decoration:none;">{{ $contact->email }}</a></p>
                <p style="margin:0 0 8px;"><strong>{{ __('Phone') }}:</strong> {{ $contact->phone ?: 'Not provided' }}</p>
                <p style="margin:0 0 8px;"><strong>{{ __('Business') }}:</strong> {{ $enquiry->company() }}</p>
                <p style="margin:0 0 8px;"><strong>{{ __('Type') }}:</strong> {{ $enquiry->service() }}</p>
                <p style="margin:0;"><strong>{{ __('Submitted') }}:</strong> {{ $enquiry->submittedAt() }}</p>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 8px;"><strong>{{ __('Message') }}</strong></p>
    <p style="margin:0 0 24px;white-space:pre-wrap;">{{ $enquiry->messageBody() }}</p>

    @if ($enquiry->adminReviewUrl())
        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 22px;">
            <tr>
                <td style="background:#0f5c57;border-radius:8px;">
                    <a href="{{ $enquiry->adminReviewUrl() }}" style="display:inline-block;padding:14px 22px;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;">
                        {{ __('View Enquiry') }}
                    </a>
                </td>
            </tr>
        </table>
    @endif

    <p style="margin:0 0 8px;font-size:13px;color:#475569;">
        Reply to this email to contact the client directly at
        <a href="mailto:{{ $contact->email }}" style="color:#0f5c57;text-decoration:none;">{{ $contact->email }}</a>.
    </p>
    <p style="margin:0;font-weight:700;">{{ $enquiry->siteName() }}</p>
</x-emails.branded>
