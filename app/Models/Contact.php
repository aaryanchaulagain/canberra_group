<?php

namespace App\Models;

use App\Enums\ContactStatus;
use App\Models\Concerns\BelongsToSite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    /** @use HasFactory<\Database\Factories\ContactFactory> */
    use BelongsToSite, HasFactory;

    protected $fillable = [
        'site_key',
        'source_host',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
        'notification_recipient',
        'notification_status',
        'notification_sent_at',
        'notification_error',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContactStatus::class,
            'reviewed_at' => 'datetime',
            'notification_sent_at' => 'datetime',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_key', 'site_key');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function websiteLabel(): string
    {
        return (string) (config("sites.sites.{$this->site_key}.name")
            ?? $this->site?->name
            ?? $this->site_key);
    }

    public function scopeNewStatus($query)
    {
        return $query->where('status', ContactStatus::New);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', ContactStatus::Approved);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', ContactStatus::Rejected);
    }
}
