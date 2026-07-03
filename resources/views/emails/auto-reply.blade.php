<x-emails.layout>
    <h1 style="margin: 0 0 16px; font-size: 20px;">{{ __('Thank you, :name', ['name' => $recipientName]) }}</h1>

    @if ($formType === 'lead')
        <p style="margin: 0 0 16px;">{{ __('We have received your enquiry at :site. A member of our team will contact you shortly.', ['site' => $siteName]) }}</p>
    @else
        <p style="margin: 0 0 16px;">{{ __('We have received your message at :site. We typically respond within one business day.', ['site' => $siteName]) }}</p>
    @endif

    <p style="margin: 0; color: #64748b; font-size: 14px;">{{ __('This is an automated confirmation. Please do not reply to this email.') }}</p>
</x-emails.layout>
