<?php

namespace Tests\Feature;

use App\Models\BuildEntitlement;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_owner_can_create_one_store(): void
    {
        $user = User::factory()->create();
        BuildEntitlement::create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->post('/stores', [
            'name' => 'Toko Mawar',
            'address' => 'Jl. Mawar 1',
            'phone' => '0800000000',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('stores', ['user_id' => $user->id, 'name' => 'Toko Mawar']);
    }

    public function test_owner_cannot_update_another_users_store(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $store = Store::create(['user_id' => $other->id, 'name' => 'Toko Lain']);

        $this->actingAs($owner)->put('/stores/'.$store->id, ['name' => 'Diretas'])
            ->assertForbidden();
        $this->assertDatabaseHas('stores', ['id' => $store->id, 'name' => 'Toko Lain']);
    }
}
