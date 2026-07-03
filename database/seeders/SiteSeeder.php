<?php

namespace Database\Seeders;

use App\Enums\SiteStatus;
use App\Models\Site;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('sites.sites', []) as $siteKey => $config) {
            Site::query()->updateOrCreate(
                ['site_key' => $siteKey],
                [
                    'name' => $config['name'],
                    'domain' => $config['domain'] ?: null,
                    'subdomain' => $config['subdomain'] ?: null,
                    'path_prefix' => $config['path_prefix'] ?? '',
                    'logo' => $config['logo'] ?? null,
                    'theme_color' => $config['theme_color'] ?? null,
                    'status' => SiteStatus::Active,
                ],
            );
        }
    }
}
