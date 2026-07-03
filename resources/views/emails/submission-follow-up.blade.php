@php
    $site = $enquiry?->siteName() ?? $siteName;
    $name = $enquiry?->submission->name ?? $recipientName;
    $reference = $enquiry?->reference();
    $service = $enquiry?->service();
    $message = $enquiry?->messageBody();
    $submittedAt = $enquiry?->submittedAt();
    $acknowledgedAt = $enquiry?->acknowledgedAt();
    $supportEmail = $enquiry?->supportEmail() ?? config('mail.from.address');
    $supportPhone = $enquiry?->supportPhone();
    $logoUrl = $enquiry?->logoUrl();
    $status = strtolower($statusLabel);
    $referenceText = $reference ? ' (reference '.$reference.')' : '';
    $approvedTitle = $site.' — Your enquiry has been approved';
    $updateTitle = $site.' — Update on your enquiry';
@endphp

@if ($status === 'approved')
    <x-emails.branded
        :title="$approvedTitle"
        :site-name="$site"
        :logo-url="$logoUrl"
    >
        <p style="margin:0 0 14px;">Dear {{ $name }},</p>

        <p style="margin:0 0 14px;">
            Great news — your enquiry with <strong>{{ $site }}</strong>{{ $referenceText }}
            has been <strong>approved</strong>.
        </p>

        <p style="margin:0 0 14px;">
            Our team will connect with you soon to discuss the next steps.
        </p>

        @if ($service)
            <p style="margin:0 0 14px;"><strong>Service of interest:</strong> {{ $service }}</p>
        @endif

        @if ($submittedAt)
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7f8;border:1px solid #d9e4e6;border-radius:12px;margin:0 0 20px;">
                <tr>
                    <td style="padding:16px 18px;font-size:14px;line-height:1.7;color:#0f172a;">
                        <p style="margin:0 0 6px;"><strong>Submitted:</strong> {{ $submittedAt }}</p>
                        <p style="margin:0;"><strong>Approved:</strong> {{ $acknowledgedAt }}</p>
                    </td>
                </tr>
            </table>
        @endif

        @if ($message)
            <p style="margin:0 0 8px;"><strong>Your message</strong></p>
            <p style="margin:0 0 20px;white-space:pre-wrap;">{{ $message }}</p>
        @endif

        <p style="margin:0 0 8px;"><strong>Questions?</strong></p>
        <p style="margin:0 0 8px;">
            Reply to this email or contact us at
            <a href="mailto:{{ $supportEmail }}" style="color:#0f5c57;text-decoration:none;">{{ $supportEmail }}</a>.
        </p>

        @if ($supportPhone)
            <p style="margin:0 0 20px;">Phone: {{ $supportPhone }}</p>
        @endif

        <p style="margin:0 0 4px;">Warm regards,</p>
        <p style="margin:0;font-weight:700;">The {{ $site }} Team</p>
    </x-emails.branded>
@elseif ($status === 'rejected')
    <x-emails.branded
        :title="$updateTitle"
        :site-name="$site"
        :logo-url="$logoUrl"
    >
        <p style="margin:0 0 14px;">Dear {{ $name }},</p>

        <p style="margin:0 0 14px;">
            Thank you for contacting <strong>{{ $site }}</strong>.
            Your enquiry{{ $referenceText }}
            has been reviewed and was not approved at this time.
        </p>

        <p style="margin:0 0 20px;">
            If you would like to provide more information or discuss this further, please reply to this email and our team will be happy to help.
        </p>

        <p style="margin:0 0 4px;">Warm regards,</p>
        <p style="margin:0;font-weight:700;">The {{ $site }} Team</p>
    </x-emails.branded>
@else
    <x-emails.branded
        :title="$updateTitle"
        :site-name="$site"
        :logo-url="$logoUrl"
    >
        <p style="margin:0 0 14px;">Dear {{ $name }},</p>
        <p style="margin:0 0 20px;">
            Your {{ $submissionType }} submission to <strong>{{ $site }}</strong> has been reviewed and marked as <strong>{{ $statusLabel }}</strong>.
        </p>
        <p style="margin:0 0 4px;">Warm regards,</p>
        <p style="margin:0;font-weight:700;">The {{ $site }} Team</p>
    </x-emails.branded>
@endif
