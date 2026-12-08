<?php

namespace Tests\Unit;

use App\Models\BuildEntitlement;
use App\Models\User;
use App\Services\UserRoleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_developer_email_wins_over_entitlement(): void
    {
        config(['services.developer_emails' => ['dev@example.com']]);
        $user = User::factory()->create(['email' => 'DEV@example.com']);
        BuildEntitlement::create(['user_id' => $user->id, 'status' => 'premium', 'expires_at' => now()->addDay()]);
        $this->assertSame('DEVELOPER', app(UserRoleService::class)->resolve($user));
    }

    public function test_active_premium_is_detected(): void
    {
        $user = User::factory()->create(['email' => 'user@example.com']);
        BuildEntitlement::create(['user_id' => $user->id, 'status' => 'premium', 'expires_at' => now()->addDay()]);
        $this->assertSame('PREMIUM', app(UserRoleService::class)->resolve($user));
    }

    public function test_expired_or_missing_premium_is_user(): void
    {
        $expired = User::factory()->create(['email' => 'expired@example.com']);
        BuildEntitlement::create(['user_id' => $expired->id, 'status' => 'premium', 'expires_at' => now()->subSecond()]);
        $this->assertSame('USER', app(UserRoleService::class)->resolve($expired));
        $this->assertSame('USER', app(UserRoleService::class)->resolve(User::factory()->create(['email' => 'plain@example.com'])));
    }
}