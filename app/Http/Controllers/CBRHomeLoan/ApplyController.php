<?php

namespace App\Http\Controllers\CBRHomeLoan;

use App\Enums\ContactStatus;
use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Requests\HomeLoanApplyRequest;
use App\Models\Contact;
use App\Models\Lead;
use App\Services\ContactNotificationService;
use App\Services\FormSubmissionLogger;
use Illuminate\Http\RedirectResponse;

class ApplyController extends Controller
{
    use LoadsSiteContent;

    public function store(HomeLoanApplyRequest $request): RedirectResponse
    {
        $siteKey = $this->resolveSiteKey()->value;
        $data = $request->validated();

        $messageLines = array_filter([
            'Loan purpose: '.$data['loan_purpose'],
            'Employment type: '.$data['employment_type'],
            ! empty($data['property_price']) ? 'Property price: '.$data['property_price'] : null,
            ! empty($data['deposit_amount']) ? 'Deposit amount: '.$data['deposit_amount'] : null,
            ! empty($data['message']) ? "\n".$data['message'] : null,
        ]);

        $contact = Contact::query()->create([
            'site_key' => $siteKey,
            'source_host' => strtolower($request->getHost()),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'subject' => 'Home Loan Application — '.$data['loan_purpose'],
            'message' => implode("\n", $messageLines),
            'status' => ContactStatus::New,
            'notification_status' => 'pending',
        ]);

        Lead::query()->create([
            'site_key' => $siteKey,
            'service_type' => 'Home Loan Application',
            'loan_purpose' => $data['loan_purpose'],
            'property_price' => $data['property_price'] ?? null,
            'deposit_amount' => $data['deposit_amount'] ?? null,
            'employment_type' => $data['employment_type'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => $data['message'] ?? null,
            'status' => LeadStatus::New,
        ]);

        app(FormSubmissionLogger::class)->logContact($request, $siteKey, $contact->id);

        $contactId = $contact->id;

        dispatch(function () use ($contactId): void {
            $contact = Contact::query()->find($contactId);

            if (! $contact) {
                return;
            }

            app(ContactNotificationService::class)->notifyAfterSave($contact);
        })->afterResponse();

        return redirect()
            ->back()
            ->with('success', __('Thank you for your application. A mortgage specialist will contact you shortly.'));
    }
}
