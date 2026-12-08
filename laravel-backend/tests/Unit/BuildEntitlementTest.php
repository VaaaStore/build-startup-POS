<?php

namespace Tests\Unit;

use App\Models\BuildEntitlement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuildEntitlementTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_user_can_only_build_once(): void
    {
        $user = User::factory()->create();
        $entitlement = BuildEntitlement::create([
            'user_id' => $user->id,
            'status' => 'free',
            'monthly_limit' => 1,
            'lifetime_used' => 0,
        ]);

        $this->assertTrue($entitlement->canBuild());

        $entitlement->update(['lifetime_used' => 1]);
        $this->assertFalse($entitlement->canBuild());
    }

    public function test_premium_user_build_limits(): void
    {
        $user = User::factory()->create();
        $entitlement = BuildEntitlement::create([
            'user_id' => $user->id,
            'status' => 'premium',
            'starts_at' => now(),
            'expires_at' => now()->addDays(30),
            'monthly_limit' => 20,
            'monthly_used' => 19,
        ]);

        $this->assertTrue($entitlement->canBuild());

        $entitlement->update(['monthly_used' => 20]);
        $this->assertFalse($entitlement->canBuild());
    }

    public function test_expired_premium_user_cannot_build(): void
    {
        $user = User::factory()->create();
        $entitlement = BuildEntitlement::create([
            'user_id' => $user->id,
            'status' => 'premium',
            'starts_at' => now()->subDays(31),
            'expires_at' => now()->subDay(),
            'monthly_limit' => 20,
            'monthly_used' => 0,
        ]);

        $this->assertFalse($entitlement->canBuild());
    }
}
