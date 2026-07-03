<?php

namespace App\Http\Controllers\CBRHomeLoan;

use App\Enums\ContactStatus;
use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Requests\HomeLoanApplyRequest;
use App\Mail\AutoReplyMail;
use App\Mail\ContactFormMail;
use App\Models\Contact;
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
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'subject' => 'Home Loan Application — '.$data['loan_purpose'],
            'message' => implode("\n", $messageLines),
            'status' => ContactStatus::New,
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
        $ownerEmails = owner_notification_emails($siteKey);

        dispatch(function () use ($contactId, $ownerEmails): void {
            $contact = Contact::query()->find($contactId);

            if (! $contact) {
                return;
            }

            if ($ownerEmails !== []) {
                Mail::to($ownerEmails)->send(new ContactFormMail($contact));
            }

            Mail::to($contact->email)->send(new AutoReplyMail(
                $contact->name,
                $contact->site?->name ?? $contact->site_key,
                'contact',
                $contact,
            ));
        })->afterResponse();

        return redirect()
            ->back()
            ->with('success', __('Thank you for your application. A mortgage specialist will contact you shortly.'));
    }
}
