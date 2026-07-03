<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AutoReplyMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $recipientName,
        public string $siteName,
        public string $formType = 'contact',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Thank you for contacting :site', ['site' => $this->siteName]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.auto-reply',
        );
    }
}
