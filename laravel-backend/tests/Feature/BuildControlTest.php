<?php

namespace Tests\Feature;

use App\Models\BuildEntitlement;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuildControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_build_snapshot_is_hashed_and_immutable(): void
    {
        $user = User::factory()->create();
        $store = Store::create(['user_id' => $user->id, 'name' => 'Toko Lama']);
        BuildEntitlement::create(['user_id' => $user->id, 'status' => 'free']);
        $category = Category::create(['store_id' => $store->id, 'name' => 'Minuman']);
        Product::create(['store_id' => $store->id, 'category_id' => $category->id, 'name' => 'Kopi', 'price' => 1000, 'cost_price' => 500, 'stock' => 2]);

        $this->actingAs($user)->post('/builds')->assertRedirect();
        $job = $user->buildJobs()->firstOrFail();
        $oldHash = $job->snapshot_hash;
        $this->assertSame(hash('sha256', json_encode($job->config_snapshot, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)), $oldHash);

        $store->update(['name' => 'Toko Baru']);
        Product::first()->update(['price' => 2000]);
        $this->assertSame('Toko Lama', $job->fresh()->config_snapshot['store']['name']);
        $this->assertSame($oldHash, $job->fresh()->snapshot_hash);
    }

    public function test_build_requires_owned_store_and_entitlement(): void
    {
        $user = User::factory()->create();
        Store::create(['user_id' => $user->id, 'name' => 'Toko']);
        $this->actingAs($user)->post('/builds')->assertSessionHasErrors();

        $other = User::factory()->create();
        $foreign = Store::create(['user_id' => $other->id, 'name' => 'Asing']);
        BuildEntitlement::create(['user_id' => $user->id, 'status' => 'free']);
        $this->actingAs($user)->get('/builds/'.$other->id)->assertNotFound();
        $this->assertDatabaseMissing('build_jobs', ['store_id' => $foreign->id]);
    }
}