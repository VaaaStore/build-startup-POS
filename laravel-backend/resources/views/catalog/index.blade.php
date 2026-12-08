<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Katalog - UsahaKita POSvaaa</title>
<style>
body{font-family:Arial,sans-serif;background:#f4f6f8;margin:0;color:#111}header{background:#fff;padding:16px 24px;border-bottom:1px solid #ddd;display:flex;justify-content:space-between}main{max-width:1000px;margin:24px auto;padding:0 16px}.card{background:#fff;border-radius:12px;padding:20px;margin-bottom:20px;box-shadow:0 2px 10px #0000000d}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px}input,select{box-sizing:border-box;width:100%;padding:10px;margin:5px 0 10px;border:1px solid #ccd2da;border-radius:7px}button,.btn{border:0;border-radius:7px;padding:10px 14px;background:#1943eb;color:#fff;cursor:pointer;text-decoration:none}button.danger{background:#b91c1c}button.muted{background:#687386}.row{display:flex;gap:8px;align-items:center;justify-content:space-between;border-top:1px solid #eee;padding:10px 0}.thumb{width:52px;height:52px;object-fit:cover;border-radius:7px}.muted-text{color:#667085;font-size:13px}label{font-size:13px;font-weight:bold}@media(max-width:600px){header{padding:14px 16px}main{margin:12px auto}.row{align-items:flex-start;flex-wrap:wrap}}
</style>
</head>
<body>
<header><b>UsahaKita POSvaaa / Katalog</b><a class="btn" href="{{ route('dashboard') }}">Dashboard</a></header>
<main>
@if(session('success'))<div class="card" style="color:#166534">{{ session('success') }}</div>@endif
@if($errors->any())<div class="card" style="color:#b91c1c">{{ $errors->first() }}</div>@endif
<div class="grid">
<section class="card"><h2>Kategori</h2>
<form method="POST" action="{{ route('categories.store') }}">@csrf<label>Nama kategori</label><input name="name" required maxlength="255"><button>Tambah kategori</button></form>
@forelse($categories as $category)<div class="row"><span>{{ $category->name }} <small class="muted-text">({{ $category->products_count ?? $category->products()->count() }} produk)</small></span><form method="POST" action="{{ route('categories.destroy',$category) }}">@csrf @method('DELETE')<button class="danger" onclick="return confirm('Hapus kategori?')">Hapus</button></form></div>@empty<p class="muted-text">Belum ada kategori.</p>@endforelse
</section>
<section class="card"><h2>Tambah produk</h2>
<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">@csrf
<label>Nama produk</label><input name="name" required maxlength="255"><label>Kategori</label><select name="category_id"><option value="">Tanpa kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>
<label>Harga jual (rupiah)</label><input name="price" type="number" min="0" step="1" required><label>HPP (rupiah)</label><input name="cost_price" type="number" min="0" step="1" required><label>Stok</label><input name="stock" type="number" min="0" step="1" required><label>Barcode</label><input name="barcode" maxlength="100"><label>Foto</label><input name="image" type="file" accept="image/jpeg,image/png,image/webp"><button>Simpan produk</button></form>
</section></div>
<section class="card"><h2>Produk</h2>
@forelse($products as $product)<div class="row">@if($product->image_path)<img class="thumb" src="{{ route('products.image',$product) }}" alt="Foto {{ $product->name }}">@endif<div style="flex:1"><b>{{ $product->name }}</b><br><span class="muted-text">{{ $product->category?->name ?? 'Tanpa kategori' }} · Rp {{ number_format($product->price,0,',','.') }} · Stok {{ $product->stock }}</span></div><details><summary class="btn muted">Edit</summary><form method="POST" action="{{ route('products.update',$product) }}" enctype="multipart/form-data">@csrf @method('PUT')<input name="name" value="{{ $product->name }}" required><select name="category_id"><option value="">Tanpa kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected($product->category_id===$category->id)>{{ $category->name }}</option>@endforeach</select><input name="price" type="number" min="0" value="{{ $product->price }}" required><input name="cost_price" type="number" min="0" value="{{ $product->cost_price }}" required><input name="stock" type="number" min="0" value="{{ $product->stock }}" required><input name="barcode" value="{{ $product->barcode }}"><input name="image" type="file" accept="image/jpeg,image/png,image/webp"><label><input name="remove_image" type="checkbox" value="1"> Hapus foto</label><button>Simpan</button></form></details><form method="POST" action="{{ route('products.destroy',$product) }}">@csrf @method('DELETE')<button class="danger" onclick="return confirm('Hapus produk?')">Hapus</button></form></div>@empty<p class="muted-text">Belum ada produk.</p>@endforelse
</section>
</main></body></html>
