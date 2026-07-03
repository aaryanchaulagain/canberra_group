<?php

namespace App\Http\Controllers\CBRHomeLoan;

use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Requests\HomeLoanApplyRequest;
use App\Mail\AutoReplyMail;
use App\Mail\LeadNotificationMail;
use App\Models\Lead;
use App\Services\FormSubmissionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ApplyController extends Controller
{
    use LoadsSiteContent;

    public function store(HomeLoanApplyRequest $request): RedirectResponse
    {
        $siteKey = $this->resolveSiteKey()->value;

        $lead = Lead::query()->create([
            'site_key' => $siteKey,
            'service_type' => 'Home Loan Application',
            'loan_purpose' => $request->validated('loan_purpose'),
            'property_price' => $request->validated('property_price'),
            'deposit_amount' => $request->validated('deposit_amount'),
            'employment_type' => $request->validated('employment_type'),
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'message' => $request->validated('message'),
            'status' => LeadStatus::New,
        ]);

        app(FormSubmissionLogger::class)->logLead($request, $siteKey, $lead->id);

        $adminEmail = config('notifications.admin_email');

        if (is_string($adminEmail) && $adminEmail !== '') {
            Mail::to($adminEmail)->send(new LeadNotificationMail($lead));
        }

        Mail::to($lead->email)->send(new AutoReplyMail(
            $lead->name,
            site_config('name'),
            'lead',
        ));

        return redirect()
            ->back()
            ->with('success', __('Thank you for your application. A mortgage specialist will contact you shortly.'));
    }
}
