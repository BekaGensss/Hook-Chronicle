<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\RolePermission;
use App\Models\UserAiSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        if ($projects->isEmpty()) {
            $project = Project::create([
                'user_id' => $request->user()->id,
                'name' => 'Payment Gateway Demo',
                'slug' => 'demo-'.Str::lower(Str::random(6)),
                'target_url' => url('/api/mock-webhook-receiver'),
                'mode' => 'proxy_forward',
                'is_active' => true,
            ]);
            $projects = collect([$project]);
        }

        $ai = UserAiSetting::firstOrCreate(['user_id' => $request->user()->id]);
        $savedKeys = $ai->keys_json ?? [];
        $maskedKeys = collect(['gemini', 'deepseek', 'openrouter', '9router', 'claude', 'openai', 'custom'])
            ->mapWithKeys(function ($k) use ($savedKeys) {
                $val = (string) ($savedKeys[$k] ?? '');
                if ($val === '') {
                    return [$k => null];
                }
                $len = strlen($val);
                $masked = $len > 10 ? substr($val, 0, 6).'••••••••'.substr($val, -4) : str_repeat('•', $len);

                return [$k => $masked];
            })
            ->toArray();

        return view('dashboard', [
            'projects' => $projects,
            'engineUrl' => rtrim((string) env('PYTHON_ENGINE_URL', 'http://127.0.0.1:8001'), '/'),
            'permissions' => RolePermission::forUser($request->user()),
            'aiConfig' => [
                'active_provider' => $ai->active_provider,
                'custom_base_url' => $ai->custom_base_url,
                'custom_model' => $ai->custom_model,
                'masked_keys' => $maskedKeys,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $perms = RolePermission::forUser($request->user());
        abort_if(! $perms['can_create_project'], 403, 'Admin menonaktifkan izin buat project untuk role User.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'target_url' => ['nullable', 'url:http,https', 'max:255'],
            'mode' => ['required', 'in:capture_only,proxy_forward'],
        ]);
        $this->assertSafeUrl($validated['target_url'] ?? null);

        $project = Project::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(5)),
            'target_url' => $validated['target_url'] ?? null,
            'mode' => $validated['mode'],
            'is_active' => true,
        ]);

        return response()->json(['project' => $project], 201);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        abort_if($project->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'target_url' => ['nullable', 'url:http,https', 'max:255'],
            'mode' => ['sometimes', 'in:capture_only,proxy_forward'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
        $this->assertSafeUrl($validated['target_url'] ?? null);

        $project->update($validated);

        return response()->json(['project' => $project->fresh()]);
    }

    public function destroy(Request $request, Project $project): JsonResponse
    {
        abort_if($project->user_id !== $request->user()->id, 403);
        $project->delete();

        return response()->json(['deleted' => true]);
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
