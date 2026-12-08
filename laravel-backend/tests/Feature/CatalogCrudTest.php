<?php

namespace Tests\Feature;

use App\Models\BuildEntitlement;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogCrudTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): array
    {
        $user = User::factory()->create();
        BuildEntitlement::create(['user_id' => $user->id]);
        $store = Store::create(['user_id' => $user->id, 'name' => 'Toko Test']);
        return [$user, $store];
    }

    public function test_owner_can_crud_categories_and_products(): void
    {
        [$user, $store] = $this->owner();
        $response = $this->actingAs($user)->post('/categories', ['name' => 'Minuman']);
        $response->assertRedirect();
        $category = Category::firstOrFail();

        $response = $this->actingAs($user)->post('/products', [
            'name' => 'Kopi', 'category_id' => $category->id, 'price' => 12000,
            'cost_price' => 5000, 'stock' => 10, 'barcode' => '123',
        ]);
        $response->assertRedirect();
        $product = Product::firstOrFail();
        $this->assertSame($category->id, $product->category_id);
        $this->assertSame(10, $product->stock);

        $this->actingAs($user)->put('/products/'.$product->id, [
            'name' => 'Kopi Susu', 'category_id' => $category->id, 'price' => 15000,
            'cost_price' => 6000, 'stock' => 8,
        ])->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Kopi Susu', 'stock' => 8]);

        $this->actingAs($user)->delete('/products/'.$product->id)->assertRedirect();
        $this->actingAs($user)->delete('/categories/'.$category->id)->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_product_validation_and_private_image_lifecycle(): void
    {
        Storage::fake('local');
        [$user, $store] = $this->owner();
        $file = UploadedFile::fake()->create('kopi.jpg', 10, 'image/jpeg');

        $this->actingAs($user)->post('/products', [
            'name' => 'Kopi', 'price' => -1, 'cost_price' => 1, 'stock' => -1, 'image' => $file,
        ])->assertSessionHasErrors(['price', 'stock']);

        $this->actingAs($user)->post('/products', [
            'name' => 'Kopi', 'price' => 12000, 'cost_price' => 5000, 'stock' => 10, 'image' => $file,
        ])->assertRedirect();
        $product = Product::firstOrFail();
        Storage::disk('local')->assertExists($product->image_path);
        $this->actingAs($user)->get('/products/'.$product->id.'/image')->assertOk();

        $this->actingAs($user)->put('/products/'.$product->id, [
            'name' => 'Kopi', 'price' => 12000, 'cost_price' => 5000, 'stock' => 10, 'remove_image' => 1,
        ])->assertRedirect();
        $this->assertNull($product->fresh()->image_path);
    }

    public function test_owner_protection_and_snapshot_include_catalog_data(): void
    {
        [$user, $store] = $this->owner();
        $other = User::factory()->create();
        $foreignStore = Store::create(['user_id' => $other->id, 'name' => 'Toko Asing']);
        $foreignCategory = Category::create(['store_id' => $foreignStore->id, 'name' => 'Asing']);
        $this->actingAs($user)->post('/products', [
            'name' => 'Tidak boleh', 'category_id' => $foreignCategory->id, 'price' => 1,
            'cost_price' => 1, 'stock' => 1,
        ])->assertStatus(422);

        $category = Category::create(['store_id' => $store->id, 'name' => 'Minuman']);
        Product::create(['store_id' => $store->id, 'category_id' => $category->id, 'name' => 'Kopi', 'price' => 12000, 'cost_price' => 5000, 'stock' => 7]);
        $snapshot = $this->actingAs($user)->getJson('/stores/'.$store->id.'/config-snapshot')->assertOk()->json();
        $this->assertSame(7, $snapshot['products'][0]['stock']);
        $this->assertSame('Minuman', $snapshot['categories'][0]['name']);
    }
}
