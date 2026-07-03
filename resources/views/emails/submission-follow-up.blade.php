<x-emails.layout>
    <h1 style="margin: 0 0 16px; font-size: 20px;">{{ __('Hello :name', ['name' => $recipientName]) }}</h1>

    <p style="margin: 0 0 16px;">
        {{ __('Your :type submission to :site has been reviewed and marked as :status.', [
            'type' => $submissionType,
            'site' => $siteName,
            'status' => $statusLabel,
        ]) }}
    </p>

    <p style="margin: 0; color: #64748b; font-size: 14px;">
        {{ __('If you have further questions, reply to this email or contact us through our website.') }}
    </p>
</x-emails.layout>
