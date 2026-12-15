<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReplayRun extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'webhook_event_id',
        'is_original',
        'target_url',
        'request_method',
        'request_headers_json',
        'request_body_raw',
        'response_status',
        'response_headers_json',
        'response_body_raw',
        'latency_ms',
        'error_message',
        'diagnostic_hint',
        'executed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_original' => 'boolean',
            'request_headers_json' => 'array',
            'response_headers_json' => 'array',
            'latency_ms' => 'float',
            'executed_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(WebhookEvent::class, 'webhook_event_id');
    }
}
