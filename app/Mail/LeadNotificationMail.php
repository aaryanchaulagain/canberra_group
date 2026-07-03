<?php

namespace App\Mail;

use App\Models\Lead;
use App\Support\EnquiryMailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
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
            subject: __('[:site] New consultation enquiry :ref', [
                'site' => $siteName,
                'ref' => $this->enquiry->reference(),
            ]),
            from: new \Illuminate\Mail\Mailables\Address(
                (string) config('mail.from.address'),
                $siteName,
            ),
            replyTo: [$this->lead->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.lead-notification',
        );
    }
}
