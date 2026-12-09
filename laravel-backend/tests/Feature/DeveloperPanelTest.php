<?php

namespace Tests\Feature;

use App\Models\BuildEntitlement;
use App\Models\User;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeveloperPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_developer_can_access_panel(): void
    {
        config(['services.developer_emails' => ['dev@example.com']]);
        $developer = User::factory()->create(['email' => 'dev@example.com']);
        $user = User::factory()->create(['email' => 'user@example.com']);
        BuildEntitlement::create(['user_id' => $user->id, 'status' => 'free']);
        $this->actingAs($developer)->get('/developer')->assertOk();
        $this->actingAs($user)->get('/developer')->assertForbidden();
    }

    public function test_developer_can_open_owner_dashboard(): void
    {
        config(['services.developer_emails' => ['dev@example.com']]);
        $developer = User::factory()->create(['email' => 'dev@example.com']);
        Store::create(['user_id' => $developer->id, 'name' => 'Developer Store']);

        $this->actingAs($developer)->get('/dashboard')->assertOk()->assertViewIs('dashboard');
    }

    public function test_developer_can_activate_renew_and_deactivate_premium_with_audit(): void
    {
        config(['services.developer_emails' => ['dev@example.com']]);
        $developer = User::factory()->create(['email' => 'dev@example.com']);
        $target = User::factory()->create(['email' => 'target@example.com']);

        $this->actingAs($developer)->put('/developer/users/'.$target->id.'/premium', [
            'action' => 'activate', 'starts_at' => now()->toDateTimeString(), 'expires_at' => now()->addDays(30)->toDateTimeString(),
        ])->assertRedirect();
        $this->assertDatabaseHas('build_entitlements', ['user_id' => $target->id, 'status' => 'premium', 'monthly_limit' => 20]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'entitlement.activate', 'user_id' => $developer->id]);

        $this->actingAs($developer)->put('/developer/users/'.$target->id.'/premium', ['action' => 'renew'])->assertRedirect();
        $this->actingAs($developer)->put('/developer/users/'.$target->id.'/premium', ['action' => 'deactivate'])->assertRedirect();
        $this->assertDatabaseHas('build_entitlements', ['user_id' => $target->id, 'status' => 'free']);
        $this->assertSame(3, \App\Models\AuditLog::count());
    }

    public function test_developer_cannot_change_another_developer(): void
    {
        config(['services.developer_emails' => ['dev@example.com', 'other@example.com']]);
        $developer = User::factory()->create(['email' => 'dev@example.com']);
        $other = User::factory()->create(['email' => 'other@example.com']);
        $this->actingAs($developer)->put('/developer/users/'.$other->id.'/premium', ['action' => 'deactivate'])->assertForbidden();
    }
}