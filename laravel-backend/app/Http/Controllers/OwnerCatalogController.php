<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OwnerCatalogController extends Controller
{
    public function index(): View
    {
        $store = Auth::user()->stores()->first();
        if (!$store) {
            return view('catalog.index', ['store' => null, 'categories' => collect(), 'products' => collect()]);
        }
        return view('catalog.index', [
            'store' => $store,
            'categories' => $store->categories()->orderBy('name')->get(),
            'products' => $store->products()->with('category')->latest()->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $this->store()->categories()->create($data);
        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        abort_unless($category->store_id === $this->store()->id, 403);
        $category->update($request->validate(['name' => ['required', 'string', 'max:255']]));
        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        abort_unless($category->store_id === $this->store()->id, 403);
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $store = $this->store();
        $product = $store->products()->create($this->productData($request, $store));
        $this->saveImage($request, $product);
        return back()->with('success', 'Produk ditambahkan.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $store = $this->store();
        abort_unless($product->store_id === $store->id, 403);
        $product->update($this->productData($request, $store));
        $this->saveImage($request, $product);
        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $this->deleteImage($product);
        }
        return back()->with('success', 'Produk diperbarui.');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        abort_unless($product->store_id === $this->store()->id, 403);
        $this->deleteImage($product);
        $product->delete();
        return back()->with('success', 'Produk dihapus.');
    }

    public function image(Product $product)
    {
        abort_unless($product->store_id === $this->store()->id, 403);
        abort_unless($product->image_path && Storage::disk('local')->exists($product->image_path), 404);
        return response()->file(Storage::disk('local')->path($product->image_path));
    }

    private function store(): Store
    {
        return Auth::user()->stores()->firstOrFail();
    }

    private function productData(Request $request, Store $store): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:0'],
            'cost_price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'barcode' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ]);
        if (!empty($data['category_id']) && !Category::where('id', $data['category_id'])->where('store_id', $store->id)->exists()) {
            abort(422, 'Kategori bukan milik toko ini.');
        }
        return collect($data)->except(['image', 'remove_image'])->all();
    }

    private function saveImage(Request $request, Product $product): void
    {
        if (!$request->hasFile('image')) return;
        $this->deleteImage($product);
        $product->update(['image_path' => $request->file('image')->store('product-images')]);
    }

    private function deleteImage(Product $product): void
    {
        if ($product->image_path) Storage::disk('local')->delete($product->image_path);
        $product->update(['image_path' => null]);
    }
}
