<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\BuildEntitlement;
use Illuminate\Support\Facades\Auth;
use App\Services\ConfigSnapshotService;
use App\Http\Controllers\OwnerCatalogController;
use App\Http\Controllers\OwnerSettingsController;
use App\Services\UserRoleService;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('auth.google');

Route::get('/login', function () {
    return redirect()->route('auth.google');
})->name('login');

Route::get('/auth/google/callback', function () {
    try {
        $googleUser = Socialite::driver('google')->stateless()->user();
        
        $user = User::updateOrCreate([
            'google_sub' => $googleUser->getId(),
        ], [
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
            'avatar' => $googleUser->getAvatar(),
            'email_verified_at' => now(),
            'role' => 'user',
        ]);

        // Ensure user has build entitlement
        BuildEntitlement::firstOrCreate([
            'user_id' => $user->id,
        ], [
            'status' => 'free',
            'monthly_limit' => 1,
            'monthly_used' => 0,
            'lifetime_used' => 0,
        ]);

        $user->update(['role' => app(UserRoleService::class)->resolve($user) === 'DEVELOPER' ? 'developer' : (app(UserRoleService::class)->resolve($user) === 'PREMIUM' ? 'premium' : 'user')]);

        Auth::login($user);

        return redirect('/dashboard');
    } catch (\Exception $e) {
        return redirect('/?error=google_login_failed');
    }
})->name('auth.google.callback');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $store = $user->stores()->first();
        $entitlement = $user->entitlement;
        return view('dashboard', compact('user', 'store', 'entitlement'));
    })->name('dashboard');

    Route::post('/stores', function (\Illuminate\Http\Request $request) {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'receipt_footer' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();
        abort_if($user->stores()->exists(), 403, 'Akun hanya dapat memiliki satu toko.');
        $user->stores()->create($data);

        return redirect()->route('dashboard')->with('success', 'Toko berhasil dibuat.');
    })->name('stores.store');

    Route::put('/stores/{store}', function (\Illuminate\Http\Request $request, \App\Models\Store $store) {
        abort_unless($store->user_id === Auth::id(), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'receipt_footer' => ['nullable', 'string', 'max:255'],
        ]);
        $store->update($data);

        return redirect()->route('dashboard')->with('success', 'Identitas toko diperbarui.');
    })->name('stores.update');

    Route::get('/catalog', [OwnerCatalogController::class, 'index'])->name('catalog.index');
    Route::get('/settings', [OwnerSettingsController::class, 'edit'])->name('settings.index');
    Route::put('/settings/store', [OwnerSettingsController::class, 'updateStore'])->name('settings.store');
    Route::post('/cashiers', [OwnerSettingsController::class, 'storeCashier'])->name('cashiers.store');
    Route::put('/cashiers/{cashier}', [OwnerSettingsController::class, 'updateCashier'])->name('cashiers.update');
    Route::delete('/cashiers/{cashier}', [OwnerSettingsController::class, 'destroyCashier'])->name('cashiers.destroy');
    Route::post('/categories', [OwnerCatalogController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [OwnerCatalogController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [OwnerCatalogController::class, 'destroyCategory'])->name('categories.destroy');
    Route::post('/products', [OwnerCatalogController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{product}', [OwnerCatalogController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [OwnerCatalogController::class, 'destroyProduct'])->name('products.destroy');
    Route::get('/products/{product}/image', [OwnerCatalogController::class, 'image'])->name('products.image');

    Route::get('/stores/{store}/config-snapshot', function (\App\Models\Store $store, ConfigSnapshotService $snapshots) {
        abort_unless($store->user_id === Auth::id(), 403);

        return response()->json($snapshots->make($store))
            ->header('Content-Disposition', 'attachment; filename="usahakita-config-'.$store->id.'.json"');
    })->name('stores.snapshot');

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});

