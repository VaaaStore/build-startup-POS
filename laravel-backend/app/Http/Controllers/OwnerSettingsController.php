<?php

namespace App\Http\Controllers;

use App\Models\CashierAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerSettingsController extends Controller
{
    public function edit(): View
    {
        $store = auth()->user()->stores()->firstOrFail();
        return view('settings.index', [
            'store' => $store,
            'cashiers' => $store->cashierAccounts()->orderBy('username')->get(),
        ]);
    }

    public function updateStore(Request $request): RedirectResponse
    {
        $store = auth()->user()->stores()->firstOrFail();
        $store->update($request->validate([
            'qris_string' => ['nullable', 'string', 'max:2000'],
            'opening_cash' => ['required', 'integer', 'min:0'],
        ]));
        return back()->with('success', 'Pengaturan toko disimpan.');
    }

    public function storeCashier(Request $request): RedirectResponse
    {
        $store = auth()->user()->stores()->firstOrFail();
        $data = $request->validate([
            'username' => ['required', 'string', 'max:255', 'alpha_dash'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
            'is_super_cashier' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'max:100'],
        ]);
        $store->cashierAccounts()->create([
            'username' => $data['username'],
            'password' => $data['password'],
            'is_super_cashier' => (bool) ($data['is_super_cashier'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? true),
            'permissions' => array_values($data['permissions'] ?? []),
        ]);
        return back()->with('success', 'Akun kasir dibuat.');
    }

    public function updateCashier(Request $request, CashierAccount $cashier): RedirectResponse
    {
        $store = auth()->user()->stores()->firstOrFail();
        abort_unless($cashier->store_id === $store->id, 403);
        $data = $request->validate([
            'password' => ['nullable', 'string', 'min:8', 'max:255'],
            'is_super_cashier' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'max:100'],
        ]);
        $cashier->forceFill([
            'is_super_cashier' => (bool) ($data['is_super_cashier'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? false),
            'permissions' => array_values($data['permissions'] ?? []),
        ]);
        if (!empty($data['password'])) $cashier->password = $data['password'];
        $cashier->save();
        return back()->with('success', 'Akun kasir diperbarui.');
    }

    public function destroyCashier(CashierAccount $cashier): RedirectResponse
    {
        $store = auth()->user()->stores()->firstOrFail();
        abort_unless($cashier->store_id === $store->id, 403);
        $cashier->delete();
        return back()->with('success', 'Akun kasir dihapus.');
    }
}