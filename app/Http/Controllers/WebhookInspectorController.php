<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ReplayRun;
use App\Models\RolePermission;
use App\Models\UserAiSetting;
use App\Models\WebhookEvent;
use App\Services\WebhookAnalyzerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WebhookInspectorController extends Controller
{
    public function __construct(private readonly WebhookAnalyzerService $analyzer) {}

    public function engineHealth(): JsonResponse
    {
        $url = rtrim((string) env('PYTHON_ENGINE_URL', 'http://127.0.0.1:8001'), '/');

        try {
            $res = Http::timeout(1)->get("{$url}/health");
            if ($res->successful()) {
                return response()->json(['online' => true, 'details' => $res->json()]);
            }
        } catch (\Throwable) {
            // Engine offline; fallback remains active in Laravel
        }

        return response()->json(['online' => false]);
    }

    public function events(Request $request, Project $project): JsonResponse
    {
        abort_if($project->user_id !== $request->user()->id, 403);

        $query = $project->events()->with(['runs' => fn ($q) => $q->limit(1)]);

        if ($search = $request->string('search')->trim()->toString()) {
            $search = mb_substr($search, 0, 120);
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped) {
                $q->where('path', 'like', "%{$escaped}%")
                    ->orWhere('body_raw', 'like', "%{$escaped}%");
            });
        }

        if ($method = $request->string('method')->trim()->toString()) {
            $query->where('method', strtoupper($method));
        }

        if ($request->boolean('drift_only')) {
            $query->where('has_schema_drift', true);
        }

        $events = $query->limit(50)->get();

        if ($statusGroup = $request->string('status_group')->trim()->toString()) {
            $events = $events->filter(function (WebhookEvent $ev) use ($statusGroup) {
                $status = $ev->runs->first()?->response_status;
                if ($status === null) {
                    return false;
                }

                return match ($statusGroup) {
                    '2xx' => $status >= 200 && $status < 300,
                    '4xx' => $status >= 400 && $status < 500,
                    '5xx' => $status >= 500,
                    default => true,
                };
            })->values();
        }

        $allEvents = $project->events()->with(['runs' => fn ($q) => $q->limit(1)])->get();
        $totalCount = $allEvents->count();
        $okCount = $allEvents->filter(fn ($e) => ($s = $e->runs->first()?->response_status) !== null && $s >= 200 && $s < 300)->count();
        $err5xxCount = $allEvents->filter(fn ($e) => ($s = $e->runs->first()?->response_status) === null || $s >= 500)->count();
        $driftCount = $allEvents->where('has_schema_drift', true)->count();
        $avgLatency = $allEvents->map(fn ($e) => $e->runs->first()?->latency_ms)->filter()->avg();

        return response()->json([
            'events' => $events,
            'baseline_schema' => $project->baseline_schema_json,
            'metrics' => [
                'total_events' => $totalCount,
                'success_rate' => $totalCount > 0 ? round(($okCount / $totalCount) * 100, 1) : 100.0,
                'avg_latency_ms' => $avgLatency ? round((float) $avgLatency, 1) : 0,
                'error_5xx_count' => $err5xxCount,
                'drift_count' => $driftCount,
            ],
        ]);
    }

    public function replayFailed(Request $request, Project $project): JsonResponse
    {
        abort_if($project->user_id !== $request->user()->id, 403);
        $perms = RolePermission::forUser($request->user());
        abort_if(! $perms['can_replay'], 403, 'Admin menonaktifkan izin Replay untuk role User.');

        if (! $project->target_url) {
            return response()->json(['message' => 'Target URL belum diatur pada project ini.'], 422);
        }

        $failedEvents = $project->events()->with(['runs' => fn ($q) => $q->limit(1)])->get()
            ->filter(fn (WebhookEvent $e) => ($s = $e->runs->first()?->response_status) === null || $s >= 500);

        $replayed = 0;
        foreach ($failedEvents as $ev) {
            $this->executeForward($ev, $project->target_url, $ev->method, $ev->headers_json ?? [], $ev->body_raw, false);
            $replayed++;
        }

        return response()->json(['replayed_count' => $replayed]);
    }

    public function showEvent(Request $request, WebhookEvent $event): JsonResponse
    {
        abort_if($event->project->user_id !== $request->user()->id, 403);

        $event->load(['runs', 'project']);

        return response()->json(['event' => $event]);
    }

    public function sendTestEvent(Request $request, Project $project): JsonResponse
    {
        abort_if($project->user_id !== $request->user()->id, 403);

        $preset = $request->input('preset', 'midtrans');
        $presets = [
            'midtrans' => [
                'path' => '/webhooks/midtrans',
                'headers' => [
                    'Content-Type' => 'application/json',
                    'X-Signature-Key' => 'sha512=a9f8d3c1e2b774019c',
                    'Authorization' => 'Bearer sk_live_hookchronicle_9821',
                    'User-Agent' => 'Veritrans-Webhook/2.0',
                ],
                'body' => [
                    'order_id' => 'INV-'.rand(1000, 9999),
                    'transaction_status' => 'settlement',
                    'gross_amount' => 150000,
                    'payment_type' => 'qris',
                    'currency' => 'IDR',
                ],
            ],
            'github' => [
                'path' => '/webhooks/github-push',
                'headers' => [
                    'Content-Type' => 'application/json',
                    'X-GitHub-Event' => 'push',
                    'X-Hub-Signature-256' => 'sha256=8f12bc3499a1',
                    'User-Agent' => 'GitHub-Hookshot/7f9b1',
                ],
                'body' => [
                    'ref' => 'refs/heads/main',
                    'repository' => 'hookchronicle/core-engine',
                    'commits_count' => 3,
                    'pusher' => 'bara-dev',
                ],
            ],
            'drift' => [
                'path' => '/webhooks/midtrans',
                'headers' => [
                    'Content-Type' => 'application/json',
                    'X-Signature-Key' => 'sha512=drift_test_991',
                    'User-Agent' => 'Veritrans-Webhook/2.1',
                ],
                'body' => [
                    'order_id' => 'INV-'.rand(1000, 9999),
                    'transaction_status' => 'settlement',
                    'gross_amount' => '150000',
                    'extra_gateway_fee' => 2500,
                ],
            ],
        ];

        $sample = $presets[$preset] ?? $presets['midtrans'];
        $bodyRaw = json_encode($sample['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        $event = $this->captureInternal(
            $project,
            'POST',
            $sample['path'],
            [],
            $sample['headers'],
            $bodyRaw,
            $sample['body'],
            $request->ip()
        );

        $this->notifyEngine($project->slug);

        return response()->json(['event' => $event->load('runs')], 201);
    }

    public function liveFire(Request $request, Project $project): JsonResponse
    {
        abort_if($project->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'method' => ['required', 'in:GET,POST,PUT,PATCH,DELETE'],
            'body_raw' => ['nullable', 'string'],
        ]);

        $engineUrl = rtrim((string) env('PYTHON_ENGINE_URL', 'http://127.0.0.1:8001'), '/');
        $ingestUrl = "{$engineUrl}/ingest/{$project->slug}";
        $method = strtoupper($validated['method']);
        $bodyRaw = $validated['body_raw'] ?? '';

        $start = microtime(true);
        try {
            $res = Http::timeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'User-Agent' => 'HookChronicle-LiveShooter/1.0',
                ])
                ->withBody($bodyRaw, 'application/json')
                ->send($method, $ingestUrl);

            $latencyMs = round((microtime(true) - $start) * 1000, 2);

            return response()->json([
                'ok' => true,
                'via' => 'python-fastapi',
                'ingest_url' => $ingestUrl,
                'status_code' => $res->status(),
                'latency_ms' => $latencyMs,
                'response_body' => $res->body(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Gagal menghubungi Python Engine: '.$e->getMessage(),
            ], 502);
        }
    }

    public function engineProjectConfig(Request $request, string $slug): JsonResponse
    {
        $secret = (string) env('HOOKCHRONICLE_INTERNAL_SECRET', 'hookchronicle-dev-secret');
        abort_if(! hash_equals($secret, (string) $request->header('X-Internal-Secret')), 401);

        $project = Project::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return response()->json([
            'id' => $project->id,
            'slug' => $project->slug,
            'mode' => $project->mode,
            'target_url' => $project->target_url,
        ]);
    }

    public function ingestFromEngine(Request $request, string $slug): JsonResponse
    {
        $secret = (string) env('HOOKCHRONICLE_INTERNAL_SECRET', 'hookchronicle-dev-secret');
        abort_if(! hash_equals($secret, (string) $request->header('X-Internal-Secret')), 401);

        $project = Project::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $data = $request->all();

        $bodyRaw = $data['body_raw'] ?? null;
        $bodyJson = is_string($bodyRaw) ? json_decode($bodyRaw, true) : null;
        $headers = is_array($data['headers'] ?? null) ? $data['headers'] : [];
        $method = strtoupper((string) ($data['method'] ?? 'POST'));
        $path = (string) ($data['path'] ?? "/ingest/{$slug}");

        $hasDrift = false;
        $driftDetails = [];
        if (is_array($bodyJson)) {
            $currentSchema = $this->analyzer->inferSchema($bodyJson);
            if (empty($project->baseline_schema_json)) {
                $project->update(['baseline_schema_json' => $currentSchema]);
            } else {
                $driftDetails = $this->analyzer->detectDrift($project->baseline_schema_json, $currentSchema);
                $hasDrift = count($driftDetails) > 0;
            }
        }

        $event = WebhookEvent::create([
            'project_id' => $project->id,
            'request_uuid' => (string) Str::uuid(),
            'method' => $method,
            'path' => $path,
            'query_params_json' => is_array($data['query_params'] ?? null) ? $data['query_params'] : [],
            'headers_json' => $headers,
            'body_raw' => $bodyRaw,
            'body_json' => is_array($bodyJson) ? $bodyJson : null,
            'content_type' => $headers['content-type'] ?? $headers['Content-Type'] ?? 'application/json',
            'source_ip' => $data['source_ip'] ?? null,
            'has_schema_drift' => $hasDrift,
            'schema_drift_details_json' => $driftDetails,
        ]);

        $runData = $data['run'] ?? [];
        $targetUrl = (string) ($runData['target_url'] ?? $project->target_url ?? 'capture-only');
        $status = $runData['status_code'] ?? null;
        $error = $runData['error_message'] ?? null;

        ReplayRun::create([
            'webhook_event_id' => $event->id,
            'is_original' => true,
            'target_url' => $targetUrl,
            'request_method' => $method,
            'request_headers_json' => $headers,
            'request_body_raw' => $bodyRaw,
            'response_status' => $status,
            'response_headers_json' => $runData['headers'] ?? [],
            'response_body_raw' => $runData['body_raw'] ?? null,
            'latency_ms' => $runData['latency_ms'] ?? null,
            'error_message' => $error,
            'diagnostic_hint' => $this->analyzer->buildDiagnosticHint($status, $error, $targetUrl),
        ]);

        return response()->json([
            'stored' => true,
            'event_id' => $event->id,
            'has_schema_drift' => $hasDrift,
        ], 201);
    }

    public function destroyEvent(Request $request, WebhookEvent $event): JsonResponse
    {
        abort_if($event->project->user_id !== $request->user()->id, 403);
        $perms = RolePermission::forUser($request->user());
        abort_if(! $perms['can_delete_events'], 403, 'Admin menonaktifkan izin hapus event.');

        $event->delete();

        return response()->json(['deleted' => true]);
    }

    public function destroyAllEvents(Request $request, Project $project): JsonResponse
    {
        abort_if($project->user_id !== $request->user()->id, 403);
        $perms = RolePermission::forUser($request->user());
        abort_if(! $perms['can_delete_events'], 403, 'Admin menonaktifkan izin hapus event.');

        $project->events()->delete();

        return response()->json(['deleted_all' => true]);
    }

    public function replay(Request $request, WebhookEvent $event): JsonResponse
    {
        abort_if($event->project->user_id !== $request->user()->id, 403);
        $perms = RolePermission::forUser($request->user());
        abort_if(! $perms['can_replay'], 403, 'Admin menonaktifkan izin Replay untuk role User.');

        $validated = $request->validate([
            'target_url' => ['nullable', 'url:http,https', 'max:255'],
            'method' => ['nullable', 'in:GET,POST,PUT,PATCH,DELETE'],
            'headers' => ['nullable', 'array'],
            'body_raw' => ['nullable', 'string'],
        ]);

        $targetUrl = $validated['target_url'] ?? $event->project->target_url;
        if (! $targetUrl) {
            return response()->json(['message' => 'Target URL belum diatur pada project ini.'], 422);
        }
        $this->assertSafeUrl($targetUrl);

        $method = $validated['method'] ?? $event->method;
        $headers = $validated['headers'] ?? $event->headers_json ?? [];
        $bodyRaw = $validated['body_raw'] ?? $event->body_raw;

        $run = $this->executeForward($event, $targetUrl, $method, $headers, $bodyRaw, false);

        return response()->json(['run' => $run]);
    }

    public function stressReplay(Request $request, WebhookEvent $event): JsonResponse
    {
        abort_if($event->project->user_id !== $request->user()->id, 403);
        $perms = RolePermission::forUser($request->user());
        abort_if(! $perms['can_stress_test'], 403, 'Admin menonaktifkan izin Stress Test untuk role User.');

        $validated = $request->validate([
            'count' => ['required', 'integer', 'min:2', 'max:20'],
            'target_url' => ['nullable', 'url:http,https', 'max:255'],
        ]);

        $targetUrl = $validated['target_url'] ?? $event->project->target_url;
        if (! $targetUrl) {
            return response()->json(['message' => 'Target URL belum diatur.'], 422);
        }
        $this->assertSafeUrl($targetUrl);

        $count = (int) $validated['count'];
        $engineUrl = rtrim((string) env('PYTHON_ENGINE_URL', 'http://127.0.0.1:8001'), '/');
        $secret = (string) env('HOOKCHRONICLE_INTERNAL_SECRET', 'hookchronicle-dev-secret');

        // Try Python FastAPI async stress-replay first
        try {
            $res = Http::timeout(15)
                ->withHeaders(['X-Internal-Secret' => $secret])
                ->post("{$engineUrl}/internal/stress-replay", [
                    'target_url' => $targetUrl,
                    'method' => $event->method,
                    'headers' => $event->headers_json ?? [],
                    'body_raw' => $event->body_raw,
                    'count' => $count,
                ]);

            if ($res->successful()) {
                $data = $res->json();
                foreach ($data['runs'] ?? [] as $r) {
                    ReplayRun::create([
                        'webhook_event_id' => $event->id,
                        'is_original' => false,
                        'target_url' => $targetUrl,
                        'request_method' => $event->method,
                        'request_headers_json' => $event->headers_json ?? [],
                        'request_body_raw' => $event->body_raw,
                        'response_status' => $r['status_code'] ?? null,
                        'response_headers_json' => $r['headers'] ?? [],
                        'response_body_raw' => $r['body_raw'] ?? null,
                        'latency_ms' => $r['latency_ms'] ?? null,
                        'error_message' => $r['error_message'] ?? null,
                        'diagnostic_hint' => $this->analyzer->buildDiagnosticHint($r['status_code'] ?? null, $r['error_message'] ?? null, $targetUrl),
                    ]);
                }

                return response()->json($data);
            }
        } catch (\Throwable) {
            // Fallback to Laravel execution
        }

        $runs = [];
        for ($i = 0; $i < $count; $i++) {
            $runs[] = $this->executeForward($event, $targetUrl, $event->method, $event->headers_json ?? [], $event->body_raw, false);
        }

        $latencies = collect($runs)->pluck('latency_ms')->filter()->values();
        $statuses = collect($runs)->pluck('response_status')->map(fn ($s) => (string) ($s ?? 'ERR'))->countBy()->toArray();
        $uniqueBodies = collect($runs)->pluck('response_body_raw')->unique()->count();

        return response()->json([
            'engine' => 'laravel-fallback',
            'count' => $count,
            'status_counts' => $statuses,
            'avg_latency_ms' => round((float) $latencies->avg(), 2),
            'min_latency_ms' => round((float) $latencies->min(), 2),
            'max_latency_ms' => round((float) $latencies->max(), 2),
            'is_idempotent' => $uniqueBodies <= 1 && ! array_key_exists('ERR', $statuses),
        ]);
    }

    public function diff(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'left_run_id' => ['required', 'integer', 'exists:replay_runs,id'],
            'right_run_id' => ['required', 'integer', 'exists:replay_runs,id'],
        ]);

        $left = ReplayRun::with('event.project')->findOrFail($validated['left_run_id']);
        $right = ReplayRun::with('event.project')->findOrFail($validated['right_run_id']);

        abort_if($left->event->project->user_id !== $request->user()->id, 403);
        abort_if($right->event->project->user_id !== $request->user()->id, 403);

        $leftJson = json_decode((string) $left->response_body_raw, true);
        $rightJson = json_decode((string) $right->response_body_raw, true);

        $changes = (is_array($leftJson) && is_array($rightJson))
            ? $this->analyzer->diffJson($leftJson, $rightJson)
            : [];

        return response()->json([
            'left' => $left,
            'right' => $right,
            'changes' => $changes,
        ]);
    }

    public function saveAiSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'active_provider' => ['required', 'in:local,gemini,deepseek,openrouter,9router,claude,openai,custom'],
            'keys' => ['nullable', 'array'],
            'custom_base_url' => ['nullable', 'url:http,https', 'max:255'],
            'custom_model' => ['nullable', 'string', 'max:120'],
        ]);

        $allowedProviders = ['gemini', 'deepseek', 'openrouter', '9router', 'claude', 'openai', 'custom'];
        if (! empty($validated['custom_base_url'])) {
            $this->assertSafeUrl($validated['custom_base_url']);
        }

        $setting = UserAiSetting::firstOrCreate(['user_id' => $request->user()->id]);
        $currentKeys = $setting->keys_json ?? [];

        foreach (($validated['keys'] ?? []) as $provider => $val) {
            if (! in_array($provider, $allowedProviders, true)) {
                continue;
            }
            $trimmed = trim((string) $val);
            if ($trimmed !== '') {
                $currentKeys[$provider] = $trimmed;
            }
        }

        $setting->update([
            'active_provider' => $validated['active_provider'],
            'keys_json' => $currentKeys,
            'custom_base_url' => $validated['custom_base_url'] ?? $setting->custom_base_url,
            'custom_model' => $validated['custom_model'] ?? $setting->custom_model,
        ]);

        $maskedKeys = collect(['gemini', 'deepseek', 'openrouter', '9router', 'claude', 'openai', 'custom'])
            ->mapWithKeys(function ($k) use ($currentKeys) {
                $val = (string) ($currentKeys[$k] ?? '');
                if ($val === '') {
                    return [$k => null];
                }
                $len = strlen($val);

                return [$k => $len > 10 ? substr($val, 0, 6).'••••••••'.substr($val, -4) : str_repeat('•', $len)];
            })
            ->toArray();

        return response()->json([
            'ok' => true,
            'active_provider' => $setting->active_provider,
            'masked_keys' => $maskedKeys,
        ]);
    }

    public function deleteAiKey(Request $request, string $provider): JsonResponse
    {
        abort_unless(in_array($provider, ['gemini', 'deepseek', 'openrouter', '9router', 'claude', 'openai', 'custom'], true), 404);

        $setting = UserAiSetting::firstOrCreate(['user_id' => $request->user()->id]);
        $keys = $setting->keys_json ?? [];
        unset($keys[$provider]);

        $newActive = $setting->active_provider === $provider ? 'local' : $setting->active_provider;
        $setting->update([
            'keys_json' => $keys,
            'active_provider' => $newActive,
        ]);

        return response()->json([
            'ok' => true,
            'active_provider' => $newActive,
        ]);
    }

    public function analyzeErrorWithAi(Request $request, WebhookEvent $event): JsonResponse
    {
        abort_if($event->project->user_id !== $request->user()->id, 403);

        $event->load('runs');
        $latestRun = $event->runs->first();

        $aiSetting = UserAiSetting::where('user_id', $request->user()->id)->first();
        $savedKeys = $aiSetting?->keys_json ?? [];
        $provider = $request->input('provider') ?: ($aiSetting?->active_provider ?? 'local');
        $inlineKey = trim((string) $request->input('api_key', ''));
        $apiKey = $inlineKey !== '' ? $inlineKey : trim((string) ($savedKeys[$provider] ?? ''));

        $context = [
            'method' => $event->method,
            'path' => $event->path,
            'request_body' => $event->body_raw,
            'schema_drift' => $event->schema_drift_details_json,
            'status_code' => $latestRun?->response_status,
            'response_body' => mb_substr((string) ($latestRun?->response_body_raw ?? ''), 0, 2000),
            'error_message' => $latestRun?->error_message,
        ];

        $prompt = "Kamu adalah Senior Backend Engineer. Ringkas penyebab error webhook berikut dalam bahasa Indonesia yang singkat, jelas, dan berikan langkah perbaikannya (maksimal 4 poin). Tulis langsung dalam teks biasa yang rapi tanpa simbol Markdown seperti **, *, #, atau backtick:\n"
            .json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        $httpClient = fn () => Http::withOptions(['verify' => ! app()->isLocal()])->timeout(15);
        $llmError = null;

        // 1. Gemini (supports both AIza... and AQ... keys)
        if (($provider === 'gemini' || ($inlineKey !== '' && (str_starts_with($inlineKey, 'AIza') || str_starts_with($inlineKey, 'AQ.')))) && $apiKey !== '') {
            foreach (['gemini-3.5-flash-lite', 'gemini-2.5-flash'] as $geminiModel) {
                try {
                    $res = $httpClient()->post(
                        "https://generativelanguage.googleapis.com/v1beta/models/{$geminiModel}:generateContent?key={$apiKey}",
                        ['contents' => [['parts' => [['text' => $prompt]]]]]
                    );
                    if ($res->successful() && ($text = $res->json('candidates.0.content.parts.0.text'))) {
                        return response()->json(['mode' => $geminiModel, 'analysis' => $text]);
                    }
                    $llmError = "Gemini ({$geminiModel}) HTTP {$res->status()}: ".($res->json('error.message') ?? mb_substr($res->body(), 0, 180));
                } catch (\Throwable $e) {
                    $llmError = 'Gemini error: '.$e->getMessage();
                }
            }
        }

        // 2. Claude / Anthropic
        if ($provider === 'claude' && $apiKey !== '') {
            try {
                $res = $httpClient()->withHeaders([
                    'x-api-key' => $apiKey,
                    'anthropic-version' => '2023-06-01',
                ])->post('https://api.anthropic.com/v1/messages', [
                    'model' => 'claude-3-5-sonnet-latest',
                    'max_tokens' => 600,
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                ]);
                if ($res->successful() && ($text = $res->json('content.0.text'))) {
                    return response()->json(['mode' => 'claude-3.5-sonnet', 'analysis' => $text]);
                }
                $llmError = "Claude HTTP {$res->status()}: ".($res->json('error.message') ?? mb_substr($res->body(), 0, 180));
            } catch (\Throwable $e) {
                $llmError = 'Claude error: '.$e->getMessage();
            }
        }

        // 3. OpenAI-Compatible Providers (DeepSeek, OpenRouter, 9Router, OpenAI, Custom)
        $openAiEndpoints = [
            'deepseek' => ['https://api.deepseek.com/chat/completions', 'deepseek-chat'],
            'openrouter' => ['https://openrouter.ai/api/v1/chat/completions', 'openai/gpt-4o-mini'],
            '9router' => ['https://9router.com/api/v1/chat/completions', 'gpt-4o-mini'],
            'openai' => ['https://api.openai.com/v1/chat/completions', 'gpt-4o-mini'],
            'custom' => [rtrim((string) ($aiSetting?->custom_base_url ?? ''), '/').'/chat/completions', $aiSetting?->custom_model ?: 'gpt-4o-mini'],
        ];

        if (isset($openAiEndpoints[$provider]) && $apiKey !== '') {
            [$endpoint, $model] = $openAiEndpoints[$provider];
            try {
                $res = $httpClient()->withToken($apiKey)->post($endpoint, [
                    'model' => $model,
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                ]);
                if ($res->successful() && ($text = $res->json('choices.0.message.content'))) {
                    return response()->json(['mode' => "{$provider} ({$model})", 'analysis' => $text]);
                }
                $llmError = "{$provider} HTTP {$res->status()}: ".($res->json('error.message') ?? mb_substr($res->body(), 0, 180));
            } catch (\Throwable $e) {
                $llmError = "{$provider} error: ".$e->getMessage();
            }
        }

        // 4. Local Heuristic Fallback
        $status = $latestRun?->response_status;
        $drifts = $event->schema_drift_details_json ?? [];
        $lines = [];
        if ($llmError) {
            $lines[] = "[Info Provider: {$llmError}]";
            $lines[] = '';
        }
        $lines[] = 'Ringkasan Analisis Lokal (Offline Mode):';
        if ($status === null) {
            $lines[] = '- Koneksi ke target gagal/timeout: '.($latestRun?->error_message ?: 'Target tidak merespons.');
        } elseif ($status >= 500) {
            $lines[] = "- Server target mengembalikan HTTP {$status} (Internal Server Error).";
            $lines[] = '- Pesan respons: '.mb_substr(strip_tags((string) ($latestRun?->response_body_raw ?? '-')), 0, 220);
        } elseif ($status >= 400) {
            $lines[] = "- Request ditolak dengan HTTP {$status}. Periksa validasi payload atau header signature.";
        } else {
            $lines[] = "- Eksekusi terakhir sukses dengan HTTP {$status}.";
        }

        if (count($drifts) > 0) {
            $driftFields = collect($drifts)->map(fn ($d) => ($d['path'] ?? '?').' ('.($d['type'] ?? '').')')->implode(', ');
            $lines[] = "- Terdeteksi Schema Drift pada field: {$driftFields}.";
            $lines[] = '- Saran: Perbaiki tipe data di Edit & Replay lalu bandingkan di Diff Viewer.';
        }

        return response()->json([
            'mode' => 'local-heuristic',
            'analysis' => implode("\n", $lines),
        ]);
    }

    private function notifyEngine(string $slug): void
    {
        $engineUrl = rtrim((string) env('PYTHON_ENGINE_URL', 'http://127.0.0.1:8001'), '/');
        $secret = (string) env('HOOKCHRONICLE_INTERNAL_SECRET', 'hookchronicle-dev-secret');

        try {
            Http::timeout(0.5)->withHeaders(['X-Internal-Secret' => $secret])->post("{$engineUrl}/internal/notify/{$slug}");
        } catch (\Throwable) {
            // Engine offline; ignore silently
        }
    }

    private function captureInternal(
        Project $project,
        string $method,
        string $path,
        array $queryParams,
        array $headers,
        ?string $bodyRaw,
        ?array $bodyJson,
        ?string $sourceIp
    ): WebhookEvent {
        $hasDrift = false;
        $driftDetails = [];

        if (is_array($bodyJson)) {
            $currentSchema = $this->analyzer->inferSchema($bodyJson);
            if (empty($project->baseline_schema_json)) {
                $project->update(['baseline_schema_json' => $currentSchema]);
            } else {
                $driftDetails = $this->analyzer->detectDrift($project->baseline_schema_json, $currentSchema);
                $hasDrift = count($driftDetails) > 0;
            }
        }

        $event = WebhookEvent::create([
            'project_id' => $project->id,
            'request_uuid' => (string) Str::uuid(),
            'method' => strtoupper($method),
            'path' => $path,
            'query_params_json' => $queryParams,
            'headers_json' => $headers,
            'body_raw' => $bodyRaw,
            'body_json' => $bodyJson,
            'content_type' => $headers['Content-Type'] ?? 'application/json',
            'source_ip' => $sourceIp,
            'has_schema_drift' => $hasDrift,
            'schema_drift_details_json' => $driftDetails,
        ]);

        if ($project->mode === 'proxy_forward' && $project->target_url) {
            $this->executeForward($event, $project->target_url, $method, $headers, $bodyRaw, true);
        } else {
            ReplayRun::create([
                'webhook_event_id' => $event->id,
                'is_original' => true,
                'target_url' => $project->target_url ?? 'capture-only',
                'request_method' => strtoupper($method),
                'request_headers_json' => $headers,
                'request_body_raw' => $bodyRaw,
                'response_status' => 200,
                'response_headers_json' => ['Content-Type' => 'application/json'],
                'response_body_raw' => json_encode(['captured' => true, 'mode' => 'capture_only'], JSON_PRETTY_PRINT),
                'latency_ms' => 1.2,
            ]);
        }

        return $event;
    }

    private function executeForward(
        WebhookEvent $event,
        string $targetUrl,
        string $method,
        array $headers,
        ?string $bodyRaw,
        bool $isOriginal
    ): ReplayRun {
        $engineUrl = rtrim((string) env('PYTHON_ENGINE_URL', 'http://127.0.0.1:8001'), '/');
        $secret = (string) env('HOOKCHRONICLE_INTERNAL_SECRET', 'hookchronicle-dev-secret');

        // 1. Prefer Python FastAPI Engine if online
        try {
            $engineRes = Http::timeout(6)
                ->withHeaders(['X-Internal-Secret' => $secret])
                ->post("{$engineUrl}/internal/replay", [
                    'target_url' => $targetUrl,
                    'method' => strtoupper($method),
                    'headers' => $headers,
                    'body_raw' => $bodyRaw,
                ]);

            if ($engineRes->successful()) {
                $r = $engineRes->json();

                return ReplayRun::create([
                    'webhook_event_id' => $event->id,
                    'is_original' => $isOriginal,
                    'target_url' => $targetUrl,
                    'request_method' => strtoupper($method),
                    'request_headers_json' => $headers,
                    'request_body_raw' => $bodyRaw,
                    'response_status' => $r['status_code'] ?? null,
                    'response_headers_json' => $r['headers'] ?? [],
                    'response_body_raw' => $r['body_raw'] ?? null,
                    'latency_ms' => $r['latency_ms'] ?? null,
                    'error_message' => $r['error_message'] ?? null,
                    'diagnostic_hint' => $this->analyzer->buildDiagnosticHint($r['status_code'] ?? null, $r['error_message'] ?? null, $targetUrl),
                ]);
            }
        } catch (\Throwable) {
            // Python engine offline -> graceful fallback
        }

        // 2. Fallback HTTP forward via Laravel
        $start = microtime(true);
        $status = null;
        $respHeaders = [];
        $respBody = null;
        $error = null;

        try {
            $filteredHeaders = collect($headers)
                ->reject(fn ($v, $k) => in_array(strtolower((string) $k), ['host', 'content-length'], true))
                ->toArray();

            $res = Http::timeout(8)
                ->withHeaders($filteredHeaders)
                ->withBody($bodyRaw ?? '', $headers['Content-Type'] ?? 'application/json')
                ->send(strtoupper($method), $targetUrl);

            $status = $res->status();
            $respHeaders = $res->headers();
            $respBody = $res->body();
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }

        $latencyMs = round((microtime(true) - $start) * 1000, 2);

        return ReplayRun::create([
            'webhook_event_id' => $event->id,
            'is_original' => $isOriginal,
            'target_url' => $targetUrl,
            'request_method' => strtoupper($method),
            'request_headers_json' => $headers,
            'request_body_raw' => $bodyRaw,
            'response_status' => $status,
            'response_headers_json' => $respHeaders,
            'response_body_raw' => $respBody,
            'latency_ms' => $latencyMs,
            'error_message' => $error,
            'diagnostic_hint' => $this->analyzer->buildDiagnosticHint($status, $error, $targetUrl),
        ]);
    }

    private function assertSafeUrl(?string $url): void
    {
        if (! $url) {
            return;
        }
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        abort_if(! in_array($scheme, ['http', 'https'], true), 422, 'Skema URL harus http atau https.');
        abort_if(
            $host === '' || $host === '0.0.0.0' || str_starts_with($host, '169.254.') || $host === 'metadata.google.internal',
            422,
            'Target host diblokir demi keamanan.'
        );
    }
}
