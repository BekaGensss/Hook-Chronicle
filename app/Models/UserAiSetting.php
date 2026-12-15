<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAiSetting extends Model
{
    protected $fillable = [
        'user_id',
        'active_provider',
        'keys_json',
        'custom_base_url',
        'custom_model',
    ];

    protected function casts(): array
    {
        return [
            'keys_json' => 'encrypted:array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
