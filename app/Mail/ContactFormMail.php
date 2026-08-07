<?php

namespace App\Mail;

use App\Models\Contact;
use App\Support\EnquiryMailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public EnquiryMailData $enquiry;

    public function __construct(
        public Contact $contact,
    ) {
        $this->enquiry = EnquiryMailData::from($contact);
    }

    public function envelope(): Envelope
    {
        $siteName = $this->enquiry->siteName();

        return new Envelope(
            subject: __('New :site Enquiry — :name', [
                'site' => $siteName,
                'name' => $this->contact->name,
            ]),
            from: new Address(
                (string) config('mail.from.address'),
                (string) (config('mail.from.name') ?: 'Canberra Financial Group'),
            ),
            replyTo: [
                new Address($this->contact->email, $this->contact->name),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-form',
        );
    }
}
