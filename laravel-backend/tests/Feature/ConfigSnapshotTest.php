<?php

namespace Tests\Feature;

use App\Models\BuildEntitlement;
use App\Models\CashierAccount;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfigSnapshotTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_snapshot_matches_template_contract(): void
    {
        $user = User::factory()->create();
        BuildEntitlement::create(['user_id' => $user->id]);
        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Toko Snapshot',
            'address' => 'Jl. Test',
            'qris_string' => null,
        ]);
        $category = Category::create(['store_id' => $store->id, 'name' => 'Minuman']);
        Product::create([
            'store_id' => $store->id,
            'category_id' => $category->id,
            'name' => 'Kopi',
            'price' => 12000,
            'cost_price' => 5000,
            'is_active' => true,
        ]);
        CashierAccount::create([
            'store_id' => $store->id,
            'username' => 'kasir',
            'password' => 'rahasia',
            'is_super_cashier' => false,
            'permissions' => ['transaction.create', 'receipt.print'],
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->getJson('/stores/'.$store->id.'/config-snapshot');
        $response->assertOk()->assertHeader('Content-Disposition');
        $response->assertJsonStructure([
            'schema_version', 'generated_at', 'store', 'categories', 'products', 'cashiers',
        ]);

        $snapshot = $response->json();
        $this->assertSame(1, $snapshot['schema_version']);
        $this->assertSame('Toko Snapshot', $snapshot['store']['name']);
        $this->assertSame('Minuman', $snapshot['categories'][0]['name']);
        $this->assertSame(12000, $snapshot['products'][0]['price']);
        $this->assertSame(['transaction.create', 'receipt.print'], $snapshot['cashiers'][0]['permissions']);
        $this->assertNotSame('rahasia', $snapshot['cashiers'][0]['password_hash']);
    }

    public function test_owner_cannot_download_another_users_snapshot(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $store = Store::create(['user_id' => $other->id, 'name' => 'Toko Lain']);

        $this->actingAs($owner)->getJson('/stores/'.$store->id.'/config-snapshot')->assertForbidden();
    }
}
