<?php



namespace App\Http\Controllers\Concerns;



use App\Enums\ContactStatus;

use App\Http\Requests\ContactRequest;

use App\Models\Contact;

use App\Services\ContactNotificationService;

use App\Services\FormSubmissionLogger;

use Illuminate\Http\RedirectResponse;



trait StoresContactSubmission

{

    protected function storeContact(ContactRequest $request, string $redirectRoute = 'contact'): RedirectResponse

    {

        $siteKey = $this->resolveSiteKey()->value;

        $data = $request->safe()->all();



        $subject = ($data['subject'] ?? null) ?: ($data['service_interested'] ?? null);

        $message = $data['message'];



        $extraLines = [];



        foreach ([

            'company' => 'Company',

            'abn' => 'ABN',

            'finance_type' => 'Finance type',

            'service_slug' => 'Service',

            'asset_type' => 'Asset type',

            'asset_description' => 'Asset description',

            'asset_condition' => 'Asset condition',

            'estimated_purchase_price' => 'Estimated purchase price',

            'deposit_contribution' => 'Deposit / contribution',

            'business_trading_time' => 'Business trading time',

            'business_stage' => 'Business stage',

            'preferred_contact_method' => 'Preferred contact method',

            'best_time_to_contact' => 'Best time to contact',

        ] as $field => $label) {

            $value = $data[$field] ?? null;

            if ($value) {

                $extraLines[] = "{$label}: {$value}";

            }

        }



        if ($extraLines !== []) {

            $message = implode("\n", $extraLines)."\n\n{$message}";

        }



        $contact = Contact::query()->create([

            'site_key' => $siteKey,

            'source_host' => strtolower($request->getHost()),

            'name' => $data['name'],

            'email' => $data['email'],

            'phone' => $data['phone'] ?? null,

            'subject' => $subject,

            'message' => $message,

            'status' => ContactStatus::New,

            'notification_status' => 'pending',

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

            ->to(site_route($redirectRoute))

            ->with('success', __('Thank you for your message. We will be in touch shortly.'));

    }

}

