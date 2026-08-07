<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\BelongsToSite;
use App\Models\Concerns\HasContentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    /** @use HasFactory<\Database\Factories\TestimonialFactory> */
    use BelongsToSite, HasContentStatus, HasFactory, SoftDeletes;

    protected $fillable = [
        'site_key',
        'name',
        'position',
        'company',
        'review',
        'rating',
        'image',
        'status',
        'is_featured',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'status' => ContentStatus::class,
            'is_featured' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_key', 'site_key');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];

        return strtoupper(collect($parts)
            ->filter(fn (string $part) => $part !== '')
            ->take(2)
            ->map(fn (string $part) => mb_substr($part, 0, 1))
            ->implode(''));
    }
}
