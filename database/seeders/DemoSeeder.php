<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ReplayRun;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Services\WebhookAnalyzerService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();
        if (! $user) {
            return;
        }

        $project = Project::firstOrCreate(
            ['user_id' => $user->id, 'name' => 'Payment Gateway Demo'],
            [
                'slug' => 'demo-'.Str::lower(Str::random(6)),
                'target_url' => 'http://127.0.0.1:8000/api/mock-webhook-receiver',
                'mode' => 'proxy_forward',
                'is_active' => true,
            ]
        );

        if ($project->events()->count() > 0) {
            return;
        }

        $analyzer = app(WebhookAnalyzerService::class);
        $body1 = [
            'order_id' => 'INV-2026-1001',
            'transaction_status' => 'settlement',
            'gross_amount' => 150000,
            'payment_type' => 'qris',
        ];
        $project->update(['baseline_schema_json' => $analyzer->inferSchema($body1)]);

        $ev1 = WebhookEvent::create([
            'project_id' => $project->id,
            'request_uuid' => (string) Str::uuid(),
            'method' => 'POST',
            'path' => '/webhooks/midtrans',
            'headers_json' => ['Content-Type' => 'application/json', 'Authorization' => 'Bearer sk_live_demo_991'],
            'body_raw' => json_encode($body1, JSON_PRETTY_PRINT),
            'body_json' => $body1,
            'source_ip' => '127.0.0.1',
            'has_schema_drift' => false,
            'schema_drift_details_json' => [],
        ]);

        ReplayRun::create([
            'webhook_event_id' => $ev1->id,
            'is_original' => true,
            'target_url' => $project->target_url,
            'request_method' => 'POST',
            'request_headers_json' => $ev1->headers_json,
            'request_body_raw' => $ev1->body_raw,
            'response_status' => 200,
            'response_body_raw' => json_encode(['status' => 200, 'settled' => true, 'order_id' => 'INV-2026-1001'], JSON_PRETTY_PRINT),
            'latency_ms' => 14.2,
        ]);

        $body2 = [
            'order_id' => 'INV-2026-1002',
            'transaction_status' => 'settlement',
            'gross_amount' => '150000',
            'extra_gateway_fee' => 2500,
        ];
        $drifts = $analyzer->detectDrift($project->baseline_schema_json, $analyzer->inferSchema($body2));

        $ev2 = WebhookEvent::create([
            'project_id' => $project->id,
            'request_uuid' => (string) Str::uuid(),
            'method' => 'POST',
            'path' => '/webhooks/midtrans',
            'headers_json' => ['Content-Type' => 'application/json', 'X-Signature-Key' => 'sha512=drift_991'],
            'body_raw' => json_encode($body2, JSON_PRETTY_PRINT),
            'body_json' => $body2,
            'source_ip' => '127.0.0.1',
            'has_schema_drift' => true,
            'schema_drift_details_json' => $drifts,
        ]);

        ReplayRun::create([
            'webhook_event_id' => $ev2->id,
            'is_original' => true,
            'target_url' => $project->target_url,
            'request_method' => 'POST',
            'request_headers_json' => $ev2->headers_json,
            'request_body_raw' => $ev2->body_raw,
            'response_status' => 500,
            'response_body_raw' => json_encode(['status' => 500, 'error' => 'TypeError: gross_amount must be integer, string given'], JSON_PRETTY_PRINT),
            'latency_ms' => 312.5,
            'diagnostic_hint' => 'Target mengembalikan HTTP 500 (Server Error). Cek tipe data gross_amount.',
        ]);

        ReplayRun::create([
            'webhook_event_id' => $ev2->id,
            'is_original' => false,
            'target_url' => $project->target_url,
            'request_method' => 'POST',
            'request_headers_json' => $ev2->headers_json,
            'request_body_raw' => json_encode(['order_id' => 'INV-2026-1002', 'transaction_status' => 'settlement', 'gross_amount' => 150000], JSON_PRETTY_PRINT),
            'response_status' => 200,
            'response_body_raw' => json_encode(['status' => 200, 'settled' => true, 'order_id' => 'INV-2026-1002'], JSON_PRETTY_PRINT),
            'latency_ms' => 12.8,
        ]);
    }
}
