<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    /** @use HasFactory<\Database\Factories\SettingFactory> */
    use HasFactory;

    protected $fillable = [
        'site_key',
        'key',
        'value',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_key', 'site_key');
    }
}
