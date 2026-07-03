<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Enums\ContactStatus;
use App\Enums\LeadStatus;
use App\Mail\SubmissionFollowUpMail;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\Site;
use Illuminate\Support\Facades\Mail;

trait NotifiesSubmissionFollowUp
{
    protected function notifySubmissionFollowUp(
        Contact|Lead $submission,
        ContactStatus|LeadStatus|null $previousStatus,
        ContactStatus|LeadStatus|null $newStatus,
        string $type,
    ): void {
        if ($newStatus === null || $previousStatus === $newStatus) {
            return;
        }

        $shouldNotify = match (true) {
            $submission instanceof Contact => $newStatus === ContactStatus::Replied,
            $submission instanceof Lead => in_array($newStatus, [LeadStatus::Contacted, LeadStatus::Converted], true),
            default => false,
        };

        if (! $shouldNotify) {
            return;
        }

        $siteName = Site::query()
            ->where('site_key', $submission->site_key)
            ->value('name') ?? $submission->site_key;

        Mail::to($submission->email)->send(new SubmissionFollowUpMail(
            $submission->name,
            (string) $siteName,
            $type,
            ucfirst($newStatus->value),
        ));
    }
}
