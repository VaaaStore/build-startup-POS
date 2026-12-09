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
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\BuildController;
use App\Http\Controllers\DeveloperController;
use Illuminate\Support\Facades\RateLimiter;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('auth.google');

Route::get('/login', fn () => redirect()->route('auth.google'))->name('login');

Route::get('/auth/google/callback', function (GoogleAuthController $controller) {
    $key = 'google-login:'.request()->ip();
    abort_unless(RateLimiter::attempt($key, 10, fn () => true, 60), 429, 'Terlalu banyak percobaan login.');
    try {
        return $controller->callback(Socialite::driver('google')->stateless()->user());
    } catch (\Throwable $e) {
        report($e);
        return redirect('/?error=google_login_failed');
    }
})->middleware('throttle:10,1')->name('auth.google.callback');

Route::middleware(['auth'])->group(function () {
    Route::middleware('developer')->prefix('developer')->name('developer.')->group(function () {
        Route::get('/', [DeveloperController::class, 'index'])->name('index');
        Route::post('/premium-by-email', [DeveloperController::class, 'activateByEmail'])->name('premium.email');
        Route::put('/users/{user}/premium', [DeveloperController::class, 'updatePremium'])->name('premium.update');
    });
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $isDeveloper = $user->effectiveRole() === 'DEVELOPER';
        $developerUsers = $isDeveloper
            ? \App\Models\User::query()->with('entitlement')->withCount('buildJobs')->orderBy('email')->paginate(25, ['*'], 'developer_page')->withQueryString()
            : null;
        $store = $user->stores()->first();
        if (!$store && !$isDeveloper) return view('onboarding', compact('user'));
        $entitlement = $user->entitlement;
        $stats = [
            'products' => $store?->products()->count() ?? 0,
            'categories' => $store?->categories()->count() ?? 0,
            'products_with_photos' => $store?->products()->whereNotNull('image_path')->count() ?? 0,
            'products_with_stock' => $store?->products()->where('stock', '>', 0)->count() ?? 0,
            'cashiers' => $store?->cashierAccounts()->count() ?? 0,
            'qris_configured' => (bool) ($store?->qris_string || $store?->qris_image_path),
            'identity_complete' => (bool) ($store && $store->name && $store->address && $store->phone && $store->receipt_footer),
            'builds' => $store?->buildJobs()->count() ?? 0,
            'latest_build' => $store?->buildJobs()->latest()->first(),
        ];
        return view('dashboard', compact('user', 'store', 'entitlement', 'stats', 'developerUsers', 'isDeveloper'));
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
    Route::get('/builds', [BuildController::class, 'index'])->name('builds.index');
    Route::post('/builds', [BuildController::class, 'store'])->name('builds.store');
    Route::get('/builds/{buildJob}', [BuildController::class, 'show'])->name('builds.show');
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

