<?php

namespace Tests\Unit;

use App\Models\BuildEntitlement;
use App\Models\Store;
use App\Models\User;
use App\Services\EntitlementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class EntitlementServiceTest extends TestCase
{
    use RefreshDatabase;

    private function owner(string $email = 'user@example.com'): array
    {
        $user = User::factory()->create(['email' => $email]);
        $store = Store::create(['user_id' => $user->id, 'name' => 'Toko Entitlement']);
        return [$user, $store];
    }

    public function test_free_user_reserves_one_build_and_second_is_rejected(): void
    {
        [$user, $store] = $this->owner();
        BuildEntitlement::create(['user_id' => $user->id, 'status' => 'free']);
        $service = app(EntitlementService::class);

        $job = $service->reserve($user, $store);
        $this->assertSame('reserved', $job->status);
        $this->assertDatabaseHas('build_entitlements', ['user_id' => $user->id, 'lifetime_used' => 1]);
        $this->expectException(RuntimeException::class);
        $service->reserve($user, $store);
    }

    public function test_premium_has_twenty_build_capacity_with_period_checks(): void
    {
        [$user, $store] = $this->owner();
        BuildEntitlement::create(['user_id' => $user->id, 'status' => 'premium', 'starts_at' => now()->subDay(), 'expires_at' => now()->addDays(30), 'monthly_limit' => 20]);
        $service = app(EntitlementService::class);
        for ($i = 0; $i < 20; $i++) $service->reserve($user, $store);
        $this->expectException(RuntimeException::class);
        $service->reserve($user, $store);
    }

    public function test_developer_email_is_unlimited(): void
    {
        config(['services.developer_emails' => ['dev@example.com']]);
        [$user, $store] = $this->owner('dev@example.com');
        $service = app(EntitlementService::class);
        for ($i = 0; $i < 3; $i++) $this->assertSame('reserved', $service->reserve($user, $store)->status);
        $this->assertDatabaseMissing('build_entitlements', ['user_id' => $user->id]);
    }

    public function test_premium_not_started_or_expired_is_rejected(): void
    {
        [$future, $futureStore] = $this->owner('future@example.com');
        BuildEntitlement::create(['user_id' => $future->id, 'status' => 'premium', 'starts_at' => now()->addMinute(), 'expires_at' => now()->addDays(30), 'monthly_limit' => 20]);
        $service = app(EntitlementService::class);
        try {
            $service->reserve($future, $futureStore);
            $this->fail('Future premium unexpectedly reserved.');
        } catch (RuntimeException) {
            $this->assertTrue(true);
        }

        [$expired, $expiredStore] = $this->owner('expired@example.com');
        BuildEntitlement::create(['user_id' => $expired->id, 'status' => 'premium', 'starts_at' => now()->subDays(31), 'expires_at' => now()->subMinute(), 'monthly_limit' => 20]);
        try {
            $service->reserve($expired, $expiredStore);
            $this->fail('Expired premium unexpectedly reserved.');
        } catch (RuntimeException) {
            $this->assertTrue(true);
        }
    }

    public function test_failed_build_releases_reserved_quota(): void
    {
        [$user, $store] = $this->owner();
        BuildEntitlement::create(['user_id' => $user->id, 'status' => 'free']);
        $service = app(EntitlementService::class);
        $job = $service->reserve($user, $store);
        $service->markFailed($job, 'worker failed');
        $this->assertDatabaseHas('build_entitlements', ['user_id' => $user->id, 'lifetime_used' => 0]);
        $this->assertDatabaseHas('build_jobs', ['id' => $job->id, 'status' => 'failed']);
        $this->assertSame('reserved', $service->reserve($user, $store)->status);
    }

    public function test_second_reservation_is_rejected_after_first_reservation(): void
    {
        [$user, $store] = $this->owner();
        BuildEntitlement::create(['user_id' => $user->id, 'status' => 'free']);
        $service = app(EntitlementService::class);
        $service->reserve($user, $store);
        try {
            $service->reserve($user, $store);
            $this->fail('Second reservation unexpectedly succeeded.');
        } catch (RuntimeException $e) {
            $this->assertSame('Kuota build habis.', $e->getMessage());
        }
        $this->assertSame(1, User::find($user->id)->entitlement->lifetime_used);
    }
}
