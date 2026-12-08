<?php

namespace App\Services;

use App\Models\Store;
use Illuminate\Support\Str;

class ConfigSnapshotService
{
    public function make(Store $store): array
    {
        $store->load(['categories', 'products', 'cashierAccounts']);

        return [
            'schema_version' => 1,
            'generated_at' => now()->toISOString(),
            'store' => [
                'name' => $store->name,
                'address' => $store->address ?? '',
                'phone' => $store->phone ?? '',
                'receipt_footer' => $store->receipt_footer ?? '',
                'qris_string' => $store->qris_string,
            ],
            'categories' => $store->categories->map(fn ($category) => [
                'id' => (int) $category->id,
                'name' => $category->name,
            ])->values()->all(),
            'products' => $store->products->map(fn ($product) => [
                'id' => (int) $product->id,
                'category_id' => $product->category_id ? (int) $product->category_id : null,
                'name' => $product->name,
                'price' => (int) $product->price,
                'cost_price' => (int) $product->cost_price,
                'stock' => (int) $product->stock,
                'barcode' => $product->barcode,
                'image_path' => $product->image_path,
                'is_active' => (bool) $product->is_active,
            ])->values()->all(),
            'cashiers' => $store->cashierAccounts->map(fn ($cashier) => [
                'username' => $cashier->username,
                'password_hash' => $cashier->getRawOriginal('password'),
                'is_active' => (bool) $cashier->is_active,
                'is_super_cashier' => (bool) $cashier->is_super_cashier,
                'permissions' => array_values(array_filter($cashier->permissions ?? [], fn ($permission) => is_string($permission) && Str::length($permission) <= 100)),
            ])->values()->all(),
        ];
    }
}
