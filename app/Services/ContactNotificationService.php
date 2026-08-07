<?php

namespace App\Services;

use App\Mail\AutoReplyMail;
use App\Mail\ContactFormMail;
use App\Models\Contact;
use App\Support\SiteOwnerMailResolver;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ContactNotificationService
{
    public function __construct(
        protected SiteOwnerMailResolver $owners,
    ) {}

    /**
     * Persist routing metadata and notify site owners after the enquiry is saved.
     * SMTP/queue failures must not erase the enquiry.
     */
    public function notifyAfterSave(Contact $contact): void
    {
        $recipients = $this->owners->recipientsFor($contact->site_key);
        $recipientList = implode(', ', $recipients);

        if ($recipients === []) {
            $contact->forceFill([
                'notification_status' => 'failed',
                'notification_recipient' => null,
                'notification_error' => 'No trusted owner notification email is configured for this site.',
            ])->save();

            $this->sendAutoReply($contact);

            return;
        }

        $contact->forceFill([
            'notification_status' => 'pending',
            'notification_recipient' => $recipientList,
            'notification_error' => null,
        ])->save();

        try {
            Mail::to($recipients)->send(new ContactFormMail($contact));

            $contact->forceFill([
                'notification_status' => 'sent',
                'notification_sent_at' => now(),
                'notification_recipient' => $recipientList,
                'notification_error' => null,
            ])->save();
        } catch (Throwable $exception) {
            report($exception);

            $contact->forceFill([
                'notification_status' => 'failed',
                'notification_recipient' => $recipientList,
                'notification_error' => Str::limit($exception->getMessage(), 500),
            ])->save();
        }

        $this->sendAutoReply($contact);
    }

    protected function sendAutoReply(Contact $contact): void
    {
        try {
            Mail::to($contact->email)->send(new AutoReplyMail(
                $contact->name,
                $contact->site?->name ?? $contact->site_key,
                'contact',
                $contact,
            ));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
