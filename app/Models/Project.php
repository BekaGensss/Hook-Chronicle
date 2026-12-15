<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'target_url',
        'mode',
        'is_active',
        'baseline_schema_json',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'baseline_schema_json' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(WebhookEvent::class)->orderByDesc('received_at');
    }
}
