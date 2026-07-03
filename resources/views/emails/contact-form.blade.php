<x-emails.branded
    :title="$enquiry->siteName() . ' — New consultation enquiry'"
    :site-name="$enquiry->siteName()"
    :logo-url="$enquiry->logoUrl()"
    :footer-note="__('Internal notification from the :site website contact form.', ['site' => $enquiry->siteName()])"
>
    <p style="margin:0 0 14px;">Hello,</p>

    <p style="margin:0 0 18px;">
        A new <strong>consultation request</strong> was submitted on the website
        (<strong style="color:#0f5c57;">reference {{ $enquiry->reference() }}</strong>).
        Please review the details below.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7f8;border:1px solid #d9e4e6;border-radius:12px;margin:0 0 20px;">
        <tr>
            <td style="padding:18px 20px;font-size:14px;line-height:1.7;color:#0f172a;">
                <p style="margin:0 0 8px;"><strong>Name:</strong> {{ $contact->name }}</p>
                <p style="margin:0 0 8px;"><strong>Email:</strong> <a href="mailto:{{ $contact->email }}" style="color:#0f5c57;text-decoration:none;">{{ $contact->email }}</a></p>
                <p style="margin:0 0 8px;"><strong>Phone:</strong> {{ $contact->phone ?: 'Not provided' }}</p>
                <p style="margin:0 0 8px;"><strong>Company:</strong> {{ $enquiry->company() }}</p>
                <p style="margin:0 0 8px;"><strong>Service:</strong> {{ $enquiry->service() }}</p>
                <p style="margin:0;"><strong>Submitted:</strong> {{ $enquiry->submittedAt() }}</p>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 8px;"><strong>Message</strong></p>
    <p style="margin:0 0 24px;white-space:pre-wrap;">{{ $enquiry->messageBody() }}</p>

    @if ($enquiry->adminReviewUrl())
        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 22px;">
            <tr>
                <td style="background:#0f5c57;border-radius:8px;">
                    <a href="{{ $enquiry->adminReviewUrl() }}" style="display:inline-block;padding:14px 22px;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;">
                        Review in Admin Panel
                    </a>
                </td>
            </tr>
        </table>
    @endif

    <p style="margin:0 0 8px;font-size:13px;color:#475569;">
        Reply to this email to contact the client directly at
        <a href="mailto:{{ $contact->email }}" style="color:#0f5c57;text-decoration:none;">{{ $contact->email }}</a>.
    </p>
    <p style="margin:0;font-weight:700;">{{ $enquiry->siteName() }} — Admin</p>
</x-emails.branded>
