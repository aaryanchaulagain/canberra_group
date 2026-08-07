<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\BelongsToSite;
use App\Models\Concerns\HasContentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamMember extends Model
{
    /** @use HasFactory<\Illuminate\Database\Eloquent\Factories\Factory> */
    use BelongsToSite, HasContentStatus, HasFactory, SoftDeletes;

    protected $fillable = [
        'site_key',
        'name',
        'slug',
        'position',
        'bio',
        'email',
        'linkedin_url',
        'image',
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

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];

        return strtoupper(collect($parts)
            ->filter(fn (string $part) => $part !== '' && ! str_contains($part, ','))
            ->take(2)
            ->map(fn (string $part) => mb_substr($part, 0, 1))
            ->implode(''));
    }
}
