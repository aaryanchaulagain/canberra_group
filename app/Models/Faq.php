<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\BelongsToSite;
use App\Models\Concerns\HasContentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends Model
{
    /** @use HasFactory<\Database\Factories\FaqFactory> */
    use BelongsToSite, HasContentStatus, HasFactory, SoftDeletes;

    protected $fillable = [
        'site_key',
        'question',
        'answer',
        'display_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'status' => ContentStatus::class,
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_key', 'site_key');
    }
}
