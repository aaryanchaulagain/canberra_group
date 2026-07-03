<?php

namespace App\Models;

use App\Enums\SiteStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    /** @use HasFactory<\Database\Factories\SiteFactory> */
    use HasFactory;

    protected $fillable = [
        'site_key',
        'name',
        'domain',
        'subdomain',
        'path_prefix',
        'logo',
        'theme_color',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => SiteStatus::class,
        ];
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class, 'site_key', 'site_key');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'site_key', 'site_key');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'site_key', 'site_key');
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class, 'site_key', 'site_key');
    }
}
