<?php

namespace App\Models\Concerns;

use App\Enums\SiteKey;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToSite
{
    public function scopeForSite(Builder $query, SiteKey|string $siteKey): Builder
    {
        $key = $siteKey instanceof SiteKey ? $siteKey->value : $siteKey;

        return $query->where($this->getTable().'.site_key', $key);
    }
}
