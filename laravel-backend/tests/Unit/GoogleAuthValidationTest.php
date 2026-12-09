<?php

namespace Tests\Unit;

use App\Http\Controllers\GoogleAuthController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAuthValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_google_email_is_rejected(): void
    {
        $google = new SocialiteUser;
        $google->setRaw(['id' => 'sub-1', 'email' => 'user@example.com', 'name' => 'User', 'verified_email' => false])->map(['id' => 'sub-1', 'email' => 'user@example.com', 'name' => 'User']);
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(GoogleAuthController::class)->callback($google);
    }

    public function test_verified_google_email_creates_user_and_entitlement(): void
    {
        $google = new SocialiteUser;
        $google->setRaw(['id' => 'sub-2', 'email' => 'user@example.com', 'name' => 'User', 'verified_email' => true])->map(['id' => 'sub-2', 'email' => 'user@example.com', 'name' => 'User']);
        $response = app(GoogleAuthController::class)->callback($google);
        $this->assertSame(url('/dashboard'), $response->getTargetUrl());
        $this->assertDatabaseHas('users', ['google_sub' => 'sub-2', 'email' => 'user@example.com']);
        $this->assertDatabaseCount('build_entitlements', 1);
    }
}