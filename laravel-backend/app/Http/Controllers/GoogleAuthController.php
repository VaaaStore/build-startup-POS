<?php

namespace App\Http\Controllers;

use App\Models\BuildEntitlement;
use App\Models\User;
use App\Services\UserRoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Contracts\User as GoogleUser;

class GoogleAuthController extends Controller
{
    public function callback(GoogleUser $googleUser): RedirectResponse
    {
        $raw = method_exists($googleUser, 'getRaw') ? $googleUser->getRaw() : [];
        $verified = $raw['verified_email'] ?? $raw['email_verified'] ?? false;
        $googleSub = trim((string) $googleUser->getId());
        $email = strtolower(trim((string) $googleUser->getEmail()));

        abort_unless($googleSub !== '' && filter_var($email, FILTER_VALIDATE_EMAIL), 403, 'Identitas Google tidak valid.');
        abort_unless($verified === true || $verified === 'true' || $verified === 1, 403, 'Email Google belum terverifikasi.');

        $user = User::updateOrCreate(['google_sub' => $googleSub], [
            'name' => $googleUser->getName() ?: $email,
            'email' => $email,
            'avatar' => $googleUser->getAvatar(),
            'email_verified_at' => now(),
            'role' => 'user',
        ]);

        BuildEntitlement::firstOrCreate(['user_id' => $user->id], [
            'status' => 'free', 'monthly_limit' => 1, 'monthly_used' => 0, 'lifetime_used' => 0,
        ]);

        $effectiveRole = app(UserRoleService::class)->resolve($user);
        $user->update(['role' => strtolower($effectiveRole)]);
        Auth::login($user);
        if (request()->hasSession()) request()->session()->regenerate();

        return redirect('/dashboard');
    }
}