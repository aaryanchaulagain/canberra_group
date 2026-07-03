<?php

namespace App\Mail;

use App\Models\Contact;
use App\Models\Lead;
use App\Support\EnquiryMailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubmissionFollowUpMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public ?EnquiryMailData $enquiry = null;

    public function __construct(
        public string $recipientName,
        public string $siteName,
        public string $submissionType,
        public string $statusLabel,
        public Contact|Lead|null $submission = null,
    ) {
        if ($submission) {
            $this->enquiry = EnquiryMailData::from($submission);
            $this->siteName = $this->enquiry->siteName();
            $this->recipientName = $submission->name;
        }
    }

    public function envelope(): Envelope
    {
        $status = strtolower($this->statusLabel);

        $subject = match ($status) {
            'approved' => __('[:site] Your enquiry has been approved', ['site' => $this->siteName]),
            'rejected' => __('[:site] Update on your enquiry', ['site' => $this->siteName]),
            default => __('[:site] Update on your :type enquiry', [
                'site' => $this->siteName,
                'type' => $this->submissionType,
            ]),
        };

        return new Envelope(
            subject: $subject,
            from: new \Illuminate\Mail\Mailables\Address(
                (string) config('mail.from.address'),
                $this->siteName,
            ),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.submission-follow-up',
        );
    }
}
