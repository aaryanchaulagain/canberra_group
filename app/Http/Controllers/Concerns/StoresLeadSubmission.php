<?php

namespace App\Http\Controllers\Concerns;

use App\Enums\LeadStatus;
use App\Http\Requests\LeadRequest;
use App\Mail\AutoReplyMail;
use App\Mail\LeadNotificationMail;
use App\Models\Lead;
use App\Services\FormSubmissionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

trait StoresLeadSubmission
{
    protected function storeLead(LeadRequest $request): RedirectResponse
    {
        $siteKey = $this->resolveSiteKey()->value;

        $lead = Lead::query()->create([
            'site_key' => $siteKey,
            'service_type' => $request->validated('service_type'),
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'message' => $request->validated('message'),
            'status' => LeadStatus::New,
        ]);

        app(FormSubmissionLogger::class)->logLead($request, $siteKey, $lead->id);

        $leadId = $lead->id;

        dispatch(function () use ($leadId, $siteKey): void {
            $lead = Lead::query()->find($leadId);

            if (! $lead) {
                return;
            }

            $ownerEmails = owner_notification_emails($siteKey);

            if ($ownerEmails !== []) {
                Mail::to($ownerEmails)->send(new LeadNotificationMail($lead));
            }

            Mail::to($lead->email)->send(new AutoReplyMail(
                $lead->name,
                $lead->site?->name ?? $lead->site_key,
                'lead',
                $lead,
            ));
        })->afterResponse();

        return redirect()
            ->back()
            ->with('success', __('Thank you for your enquiry. Our team will contact you soon.'));
    }
}
