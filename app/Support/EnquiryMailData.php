<?php

namespace App\Support;

use App\Models\Contact;
use App\Models\Lead;
use App\Models\Site;
use Illuminate\Support\Str;

class EnquiryMailData
{
    public function __construct(
        public readonly Contact|Lead $submission,
    ) {}

    public static function from(Contact|Lead $submission): self
    {
        return new self($submission);
    }

    public function siteName(): string
    {
        $fromConfig = config("sites.sites.{$this->submission->site_key}.name");

        if (is_string($fromConfig) && $fromConfig !== '') {
            return $fromConfig;
        }

        return (string) (Site::query()
            ->where('site_key', $this->submission->site_key)
            ->value('name') ?? $this->submission->site_key);
    }

    public function logoUrl(): ?string
    {
        $logo = site_config('logo', $this->submission->site_key);

        if (! is_string($logo) || $logo === '' || ! is_file(public_path($logo))) {
            return null;
        }

        return asset($logo);
    }

    public function reference(): string
    {
        return enquiry_reference($this->submission->id);
    }

    public function service(): string
    {
        if ($this->submission instanceof Lead) {
            return $this->submission->service_type ?: 'General enquiry';
        }

        return $this->submission->subject ?: 'General enquiry';
    }

    public function company(): string
    {
        if ($this->submission instanceof Lead) {
            return 'Not provided';
        }

        if (preg_match('/^Company:\s*(.+)$/mi', (string) $this->submission->message, $matches)) {
            return trim($matches[1]) ?: 'Not provided';
        }

        return 'Not provided';
    }

    public function messageBody(): string
    {
        $message = (string) ($this->submission->message ?? '');

        $message = preg_replace('/^(Preferred contact method|Business stage|Company):\s*.+$/mi', '', $message) ?? $message;

        return trim(preg_replace("/\n{3,}/", "\n\n", $message) ?? $message) ?: 'No message provided.';
    }

    public function submittedAt(): string
    {
        return $this->submission->created_at
            ?->timezone(config('app.timezone'))
            ->format('d M Y, g:i A T') ?? now()->format('d M Y, g:i A T');
    }

    public function acknowledgedAt(): string
    {
        return now()->timezone(config('app.timezone'))->format('d M Y, g:i A T');
    }

    public function adminReviewUrl(): ?string
    {
        $siteSlug = admin_slug_for_site_key($this->submission->site_key);

        if (! $siteSlug) {
            return null;
        }

        if ($this->submission instanceof Contact) {
            return url("/admin/{$siteSlug}/contacts/{$this->submission->id}");
        }

        return url("/admin/leads/{$this->submission->id}");
    }

    public function supportEmail(): string
    {
        return site_setting('contact_email', config('mail.from.address'), $this->submission->site_key)
            ?: (string) config('mail.from.address');
    }

    public function supportPhone(): ?string
    {
        return site_setting('contact_phone', null, $this->submission->site_key);
    }

    public function enquiryTypeLabel(): string
    {
        return $this->submission instanceof Lead ? 'lead enquiry' : 'consultation request';
    }
}
