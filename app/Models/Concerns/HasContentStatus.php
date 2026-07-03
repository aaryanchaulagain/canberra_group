<?php

namespace App\Models\Concerns;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Builder;

trait HasContentStatus
{
    public function scopePublished(Builder $query): Builder
    {
        return $query->where($this->getTable().'.status', ContentStatus::Published->value);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where($this->getTable().'.status', ContentStatus::Draft->value);
    }
}
