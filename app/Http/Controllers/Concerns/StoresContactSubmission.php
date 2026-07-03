<?php

namespace App\Http\Controllers\Concerns;

use App\Enums\ContactStatus;
use App\Http\Requests\ContactRequest;
use App\Mail\AutoReplyMail;
use App\Mail\ContactFormMail;
use App\Models\Contact;
use App\Services\FormSubmissionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

trait StoresContactSubmission
{
    protected function storeContact(ContactRequest $request): RedirectResponse
    {
        $siteKey = $this->resolveSiteKey()->value;

        $subject = $request->validated('subject') ?: $request->validated('service_interested');
        $message = $request->validated('message');

        if ($company = $request->validated('company')) {
            $message = "Company: {$company}\n\n{$message}";
        }

        $contact = Contact::query()->create([
            'site_key' => $siteKey,
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'subject' => $subject,
            'message' => $message,
            'status' => ContactStatus::New,
        ]);

        app(FormSubmissionLogger::class)->logContact($request, $siteKey, $contact->id);

        $adminEmail = config('notifications.admin_email');

        if (is_string($adminEmail) && $adminEmail !== '') {
            Mail::to($adminEmail)->send(new ContactFormMail($contact));
        }

        Mail::to($contact->email)->send(new AutoReplyMail(
            $contact->name,
            site_config('name'),
            'contact',
        ));

        return redirect()
            ->to(site_route('contact'))
            ->with('success', __('Thank you for your message. We will be in touch shortly.'));
    }
}
