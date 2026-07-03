<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FormSubmissionLogger
{
    public function logContact(Request $request, string $siteKey, int $contactId): void
    {
        Log::channel('form_submissions')->info('Contact form submitted', [
            'contact_id' => $contactId,
            'site_key' => $siteKey,
            'email' => $request->input('email'),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

    public function logLead(Request $request, string $siteKey, int $leadId): void
    {
        Log::channel('form_submissions')->info('Lead form submitted', [
            'lead_id' => $leadId,
            'site_key' => $siteKey,
            'service_type' => $request->input('service_type'),
            'email' => $request->input('email'),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
