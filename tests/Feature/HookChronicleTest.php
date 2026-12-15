<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HookChronicleTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_login_and_register_pages_render(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('HookChronicle');
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_user_can_request_account_be_approved_by_admin_and_login(): void
    {
        $res = $this->post('/register', [
            'name' => 'Dev User',
            'email' => 'dev@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $res->assertRedirect('/login');
        $this->assertGuest();

        // Pending user cannot login yet
        $this->post('/login', [
            'email' => 'dev@example.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Primary admin approves the account request
        $primaryAdmin = User::factory()->create([
            'email' => 'admin@gmail.com',
            'role' => 'admin',
            'status' => 'active',
        ]);
        $pendingUser = User::where('email', 'dev@example.com')->firstOrFail();

        $this->actingAs($primaryAdmin)
            ->patchJson("/admin/users/{$pendingUser->id}/approve")
            ->assertOk()
            ->assertJsonPath('ok', true);

        // Now user can log in and access dashboard
        $this->post('/login', [
            'email' => 'dev@example.com',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->get('/dashboard')->assertStatus(200)->assertSee('Payment Gateway Demo');

        // Another admin cannot delete or demote primary admin (admin@gmail.com)
        $otherAdmin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($otherAdmin)
            ->deleteJson("/admin/users/{$primaryAdmin->id}")
            ->assertStatus(422);
        $this->actingAs($otherAdmin)
            ->patchJson("/admin/users/{$primaryAdmin->id}/toggle-role")
            ->assertStatus(422);

        // Admin can directly create a new admin or user account
        $this->actingAs($primaryAdmin)
            ->postJson('/admin/users', [
                'name' => 'New Admin',
                'email' => 'newadmin@example.com',
                'password' => 'secret1234',
                'role' => 'admin',
            ])
            ->assertCreated()
            ->assertJsonPath('user.role', 'admin');
    }

    public function test_normal_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->actingAs($user)->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_admin_can_toggle_role_permissions_and_enforce_them(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Test Project',
            'slug' => 'test-proj-1',
            'target_url' => 'http://127.0.0.1:8000/api/mock-webhook-receiver',
            'mode' => 'capture_only',
        ]);

        // Admin turns off can_create_project & can_delete_events for user role
        $this->actingAs($admin)
            ->patchJson('/admin/permissions', [
                'can_create_project' => false,
                'can_delete_events' => false,
            ])
            ->assertOk()
            ->assertJsonPath('permissions.can_create_project', false);

        // User is now blocked from creating a project
        $this->actingAs($user)
            ->postJson('/dashboard/api/projects', [
                'name' => 'Blocked Project',
                'mode' => 'capture_only',
            ])
            ->assertStatus(403);

        // User is also blocked from deleting all events
        $this->actingAs($user)
            ->deleteJson("/dashboard/api/projects/{$project->id}/events")
            ->assertStatus(403);
    }

    public function test_capture_drift_diff_and_delete_events_flow(): void
    {
        Http::fake([
            '*' => Http::response(['status' => 200, 'settled' => true], 200),
        ]);

        $user = User::factory()->create(['role' => 'user']);
        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Demo Webhook',
            'slug' => 'demo-hook',
            'target_url' => 'http://127.0.0.1:8000/api/mock-webhook-receiver',
            'mode' => 'capture_only',
        ]);

        // 1. Send normal Midtrans event (sets baseline)
        $ev1 = $this->actingAs($user)
            ->postJson("/dashboard/api/projects/{$project->id}/test-event", ['preset' => 'midtrans'])
            ->assertCreated()
            ->json('event');

        $this->assertFalse($ev1['has_schema_drift']);

        // 2. Send Drift event (gross_amount string instead of integer)
        $ev2 = $this->actingAs($user)
            ->postJson("/dashboard/api/projects/{$project->id}/test-event", ['preset' => 'drift'])
            ->assertCreated()
            ->json('event');

        $this->assertTrue($ev2['has_schema_drift']);

        // 3. Check metrics in events list
        $this->actingAs($user)
            ->getJson("/dashboard/api/projects/{$project->id}/events")
            ->assertOk()
            ->assertJsonPath('metrics.total_events', 2)
            ->assertJsonPath('metrics.drift_count', 1);

        // 3.5 AI Error Explainer (offline heuristic mode)
        $this->actingAs($user)
            ->postJson("/dashboard/api/events/{$ev2['id']}/analyze-ai", [])
            ->assertOk()
            ->assertJsonPath('mode', 'local-heuristic');

        // 4. Delete single event and delete all
        $this->actingAs($user)
            ->deleteJson("/dashboard/api/events/{$ev1['id']}")
            ->assertOk()
            ->assertJsonPath('deleted', true);

        $this->actingAs($user)
            ->deleteJson("/dashboard/api/projects/{$project->id}/events")
            ->assertOk()
            ->assertJsonPath('deleted_all', true);
    }

    public function test_security_headers_ssrf_sqli_and_internal_secret_are_enforced(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Sec Project',
            'slug' => 'sec-proj',
            'mode' => 'capture_only',
            'is_active' => true,
        ]);

        // Security headers present on web responses
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        // SSRF metadata host blocked
        $this->actingAs($user)
            ->postJson('/dashboard/api/projects', [
                'name' => 'SSRF Test',
                'target_url' => 'http://169.254.169.254/latest/meta-data',
                'mode' => 'proxy_forward',
            ])
            ->assertStatus(422);

        // SQLi payload in search safely returns 200 with 0 results
        $this->actingAs($user)
            ->getJson("/dashboard/api/projects/{$project->id}/events?search=".urlencode("' OR 1=1 -- %_"))
            ->assertOk()
            ->assertJsonPath('metrics.total_events', 0);

        // Internal engine route rejects invalid secret
        $this->getJson('/api/internal/projects/sec-proj', [
            'X-Internal-Secret' => 'wrong-secret',
        ])->assertStatus(401);
    }
}
