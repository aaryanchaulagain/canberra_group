<?php

namespace App\Enums;

enum SiteKey: string
{
    case MainSite = 'main-site';
    case CanberraAccount = 'canberra-account';
    case CbrHomeLoan = 'cbr-home-loan';
    case CbrAdvisory = 'cbr-advisory';

    /**
     * @return array<string, mixed>
     */
    public function config(): array
    {
        return config("sites.sites.{$this->value}", []);
    }

    public function viewNamespace(): string
    {
        return $this->config()['view_namespace'] ?? $this->value;
    }

    public function assetKey(): string
    {
        return $this->config()['asset_key'] ?? $this->value;
    }

    public function routeName(string $name): string
    {
        return "{$this->value}.{$name}";
    }

    public function javascriptEntry(): string
    {
        return match ($this) {
            self::MainSite => 'main.js',
            self::CanberraAccount => 'account.js',
            self::CbrHomeLoan => 'homeloan.js',
            self::CbrAdvisory => 'advisory.js',
        };
    }
}
