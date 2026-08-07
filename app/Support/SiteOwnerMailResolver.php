<?php

namespace App\Support;

use App\Enums\SiteKey;
use App\Support\SiteManager;

class SiteOwnerMailResolver
{
    public function __construct(
        protected SiteManager $sites,
    ) {}

    /**
     * Trusted owner notification recipients for a site.
     *
     * Never accepts a client-supplied email address.
     *
     * @return array<int, string>
     */
    public function recipientsFor(SiteKey|string|null $site = null): array
    {
        $override = config('notifications.contact_email_override');

        if (is_string($override) && filter_var($override, FILTER_VALIDATE_EMAIL)) {
            $forceOverride = (bool) config('notifications.force_contact_email_override', false);

            if ($forceOverride || ! app()->environment('production')) {
                return [$override];
            }
        }

        $siteKey = $this->normalizeSiteKey($site);

        $emails = collect();

        if ($siteKey !== null) {
            $configured = config("sites.sites.{$siteKey}.owner_notification_email")
                ?? config("sites.sites.{$siteKey}.contact_email");

            if (is_string($configured) && filter_var($configured, FILTER_VALIDATE_EMAIL)) {
                $emails->push($configured);
            } else {
                $settingEmail = site_setting('contact_email', null, $siteKey);
                if (is_string($settingEmail) && filter_var($settingEmail, FILTER_VALIDATE_EMAIL)) {
                    $emails->push($settingEmail);
                }
            }
        }

        if ($emails->isEmpty()) {
            $adminEmail = config('notifications.admin_email');
            if (is_string($adminEmail) && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                $emails->push($adminEmail);
            }
        } elseif (config('notifications.cc_admin_on_enquiries')) {
            $adminEmail = config('notifications.admin_email');
            if (is_string($adminEmail) && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                $emails->push($adminEmail);
            }
        }

        return $emails->unique()->values()->all();
    }

    public function primaryRecipient(SiteKey|string|null $site = null): ?string
    {
        return $this->recipientsFor($site)[0] ?? null;
    }

    protected function normalizeSiteKey(SiteKey|string|null $site): ?string
    {
        if ($site instanceof SiteKey) {
            return $site->value;
        }

        if (is_string($site) && $site !== '' && isset(config('sites.sites')[$site])) {
            return $site;
        }

        if ($site === null) {
            try {
                return $this->sites->currentOrFail()->value;
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }
}
