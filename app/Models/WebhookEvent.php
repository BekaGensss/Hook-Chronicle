<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WebhookEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'request_uuid',
        'method',
        'path',
        'query_params_json',
        'headers_json',
        'body_raw',
        'body_json',
        'content_type',
        'source_ip',
        'has_schema_drift',
        'schema_drift_details_json',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'query_params_json' => 'array',
            'headers_json' => 'array',
            'body_json' => 'array',
            'has_schema_drift' => 'boolean',
            'schema_drift_details_json' => 'array',
            'received_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function runs(): HasMany
    {
        return $this->hasMany(ReplayRun::class)->orderByDesc('executed_at');
    }
}
