<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - UsahaKita POSvaaa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap">
    <style>
        body { font-family: 'DM Sans', sans-serif; background: #f4f6f8; margin: 0; color: #111; }
        header { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        h1 { font-size: 20px; margin: 0; color: #1943eb; }
        .container { max-width: 900px; margin: 32px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); margin-bottom: 24px; }
        .btn { background: #1943eb; color: #fff; border: none; padding: 10px 16px; border-radius: 8px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn:hover { background: #1233bd; }
        .btn-outline { background: #fff; color: #333; border: 1px solid #d1d5db; }
        .btn-outline:hover { background: #f9fafb; }
        .flex { display: flex; gap: 16px; align-items: center; }
        .badge { background: #e0e7ff; color: #3730a3; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; }
        label { display: block; font-size: 13px; font-weight: 500; margin: 12px 0 5px; }
        input { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #d1d5db; border-radius: 7px; }
        .alert { padding: 12px; border-radius: 8px; background: #dcfce7; color: #166534; margin-bottom: 16px; }
        .error { color: #b91c1c; font-size: 13px; }
    </style>
</head>
<body>
    <header>
        <h1>UsahaKita POSvaaa</h1>
        <div class="flex">
            <span>Halo, <b>{{ $user->name }}</b></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline">Keluar</button>
            </form>
        </div>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="card error">{{ $errors->first() }}</div>
        @endif
        @if(!$store)
            <div class="card">
                <p><span class="badge">Paket: {{ $user->effectiveRole() }}</span></p>
                <h2>Buat toko pertama</h2>
                <p>Data ini menjadi identitas aplikasi kasir dan struk.</p>
                <form action="{{ route('stores.store') }}" method="POST">
                    @csrf
                    <label for="name">Nama toko</label><input id="name" name="name" required maxlength="255">
                    <label for="address">Alamat</label><input id="address" name="address" maxlength="1000">
                    <label for="phone">Nomor telepon</label><input id="phone" name="phone" maxlength="50">
                    <label for="receipt_footer">Catatan kaki struk</label><input id="receipt_footer" name="receipt_footer" maxlength="255" value="Terima kasih telah berbelanja">
                    <br><br><button class="btn" type="submit">Simpan toko</button>
                </form>
            </div>
        @else
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <span class="badge">Toko Aktif</span>
                        <h2>{{ $store->name }}</h2>
                        <p>{{ $store->address ?: 'Alamat belum diisi' }} | {{ $store->phone ?: 'Telp belum diisi' }}</p>
                    </div>
                    <details>
                        <summary class="btn btn-outline">Ubah Toko</summary>
                        <form action="{{ route('stores.update', $store) }}" method="POST" style="margin-top: 16px; min-width: 280px;">
                            @csrf @method('PUT')
                            <label for="edit-name">Nama toko</label><input id="edit-name" name="name" value="{{ $store->name }}" required maxlength="255">
                            <label for="edit-address">Alamat</label><input id="edit-address" name="address" value="{{ $store->address }}" maxlength="1000">
                            <label for="edit-phone">Nomor telepon</label><input id="edit-phone" name="phone" value="{{ $store->phone }}" maxlength="50">
                            <label for="edit-footer">Catatan kaki struk</label><input id="edit-footer" name="receipt_footer" value="{{ $store->receipt_footer }}" maxlength="255">
                            <br><br><button class="btn" type="submit">Simpan perubahan</button>
                        </form>
                    </details>
                </div>
            </div>

            <div class="card">
                <h3>Owner Builder</h3>
                <p>Kelola kategori, produk, harga, HPP, stok, barcode, dan foto.</p>
                <a class="btn" href="{{ route('catalog.index') }}">Buka katalog</a>
                <a class="btn" href="{{ route('builds.index') }}">Build APK</a>
            </div>

            <div class="card">
                <h3>Kuota Build APK Anda</h3>
                <p>Status: <b>{{ $user->effectiveRole() }}</b></p>
                @if($user->effectiveRole() === 'DEVELOPER')
                    <p>Developer: unlimited build</p>
                @elseif(!$entitlement || $entitlement->status === 'free')
                    <p>Sisa Kuota: <b>{{ 1 - $entitlement->lifetime_used }}</b> (1 kali build seumur hidup)</p>
                @else
                    <p>Sisa Kuota Bulan Ini: <b>{{ $entitlement->monthly_limit - $entitlement->monthly_used }}</b> dari {{ $entitlement->monthly_limit }} build</p>
                @endif
                <p style="font-size: 13px; color: #666; margin-top: 12px;">Ingin upgrade ke Premium? Hubungi Developer via WhatsApp: <b>088216183968</b></p>
            </div>
        @endif
    </div>
</body>
</html>
