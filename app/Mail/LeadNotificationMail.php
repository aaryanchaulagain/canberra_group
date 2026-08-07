<?php

namespace App\Mail;

use App\Models\Lead;
use App\Support\EnquiryMailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public EnquiryMailData $enquiry;

    public function __construct(
        public Lead $lead,
    ) {
        $this->enquiry = EnquiryMailData::from($lead);
    }

    public function envelope(): Envelope
    {
        $siteName = $this->enquiry->siteName();

        return new Envelope(
            subject: __('New :site Enquiry — :name', [
                'site' => $siteName,
                'name' => $this->lead->name,
            ]),
            from: new Address(
                (string) config('mail.from.address'),
                (string) (config('mail.from.name') ?: 'Canberra Financial Group'),
            ),
            replyTo: [
                new Address($this->lead->email, $this->lead->name),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.lead-notification',
        );
    }
}
