<?php

namespace Tests\Feature;

use App\Models\BuildEntitlement;
use App\Models\CashierAccount;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_and_update_cashier_and_store_settings(): void
    {
        $owner = User::factory()->create();
        BuildEntitlement::create(['user_id' => $owner->id]);
        $store = Store::create(['user_id' => $owner->id, 'name' => 'Toko Settings']);

        $this->actingAs($owner)->put('/settings/store', [
            'qris_string' => '000201...', 'opening_cash' => 150000,
        ])->assertRedirect();
        $this->assertDatabaseHas('stores', ['id' => $store->id, 'opening_cash' => 150000, 'qris_string' => '000201...']);

        $this->actingAs($owner)->post('/cashiers', [
            'username' => 'kasir1', 'password' => 'password-rahasia',
            'permissions' => ['transaction.create', 'report.view'],
        ])->assertRedirect();
        $cashier = CashierAccount::firstOrFail();
        $this->assertNotSame('password-rahasia', $cashier->getRawOriginal('password'));
        $this->assertSame(['transaction.create', 'report.view'], $cashier->permissions);

        $this->actingAs($owner)->put('/cashiers/'.$cashier->id, [
            'password' => 'password-baru', 'is_active' => 0,
            'permissions' => ['receipt.print'],
        ])->assertRedirect();
        $this->assertFalse($cashier->fresh()->is_active);
        $this->assertSame(['receipt.print'], $cashier->fresh()->permissions);
    }

    public function test_owner_cannot_manage_another_stores_cashier(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        BuildEntitlement::create(['user_id' => $owner->id]);
        $store = Store::create(['user_id' => $other->id, 'name' => 'Toko Lain']);
        $cashier = CashierAccount::create(['store_id' => $store->id, 'username' => 'kasir', 'password' => 'password-rahasia']);

        $this->actingAs($owner)->put('/cashiers/'.$cashier->id, [
            'is_active' => 0, 'permissions' => [],
        ])->assertNotFound();
    }
}