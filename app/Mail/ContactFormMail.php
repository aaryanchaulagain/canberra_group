<?php

namespace App\Mail;

use App\Models\Contact;
use App\Support\EnquiryMailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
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
            subject: __('[:site] New consultation enquiry :ref', [
                'site' => $siteName,
                'ref' => $this->enquiry->reference(),
            ]),
            from: new \Illuminate\Mail\Mailables\Address(
                (string) config('mail.from.address'),
                $siteName,
            ),
            replyTo: [$this->contact->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-form',
        );
    }
}
