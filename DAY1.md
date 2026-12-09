# DAY 1 — Audit UsahaKita POS Builder

Tanggal audit: 2026-12-08

## Kesimpulan

Foundation Laravel dan MariaDB lokal sudah berjalan. Database `usahakita_pos` sempat memiliki tabel orphan `migrations`; database percobaan tersebut sudah di-backup lalu dibuat ulang sesuai persetujuan. Seluruh migration berhasil dijalankan pada MariaDB XAMPP.

Backend sudah memiliki owner/store/catalog/snapshot foundation. Template POS masih web offline berbasis IndexedDB. APK installable, Capacitor, SQLite native, Build Engine, dan printer Bluetooth belum dikerjakan.

## Status phase

### Phase 0 — Audit dan spesifikasi

Status: **selesai**.

- Audit POS lama.
- Inventaris fitur dan dependency.
- Rencana struktur project.
- Diagram Owner Builder → API → Build Queue → APK → Cashier.
- Open decisions dicatat.

### Phase 1 — Laravel foundation

Status: **selesai untuk foundation lokal; MariaDB terverifikasi**.

- Laravel 12.
- Konfigurasi XAMPP/MariaDB dan `.env.example`.
- Migration users, stores, categories, products, cashier accounts, entitlements, build jobs, audit logs.
- Eloquent models dan relationships.
- Socialite dependency.
- Entitlement tests.
- MariaDB `usahakita_pos` aktif.
- Semua 5 migration berstatus `Ran`.

Test backend:

```text
13 tests passed, 51 assertions
```

Catatan: PHPUnit menggunakan SQLite in-memory melalui `phpunit.xml`; migration dan struktur database diverifikasi langsung pada MariaDB.

### Phase 2 — Owner Builder website

Status: **parsial**.

Selesai:

- Google login route/callback.
- Provision user dan free entitlement.
- Dashboard.
- Store create/update dan ownership protection.
- Category/Product CRUD.
- Upload gambar privat.
- Validasi harga, HPP, stok, barcode, kategori, ownership.
- Config snapshot service dan endpoint.
- Test CRUD/foto/ownership/snapshot.

Belum selesai:

- Google OAuth live integration test.
- Cashier account management UI.
- Permission management UI.
- QRIS settings UI lengkap.
- Opening cash configuration.
- APK preview UI lengkap.
- Dashboard build control.

Phase 2 owner settings tambahan yang sudah tersedia:

- QRIS string dan opening cash.
- Cashier account create/update/delete.
- Password hashing Laravel.
- Permission capability dasar (`transaction.create`, `receipt.print`, `report.view`, `report.cost`, `catalog.manage`).
- Effective website role resolver: `DEVELOPER` dari `DEVELOPER_EMAILS`, `PREMIUM` dari entitlement aktif, fallback `USER`.

### Phase 3 — APK template dan local POS

Status: **parsial; belum memenuhi Definition of Done**.

Selesai:

- Template POS lama di `pos-template/`.
- IndexedDB dipertahankan.
- Config schema v1, example, dan validator.
- Snapshot Laravel ke template.
- Identitas toko, kategori, produk, QRIS string, status aktif.
- Runtime snapshot validation.
- Permission helper dan sebagian handler checks.
- Owner lockout.
- Node snapshot tests dan syntax checks.

Belum selesai:

- Login kasir offline dengan verifikasi bcrypt/Argon2 Laravel.
- Permission capability end-to-end.
- HPP/laporan biaya berdasarkan permission.
- Foto private Laravel ke Blob IndexedDB offline.
- Browser automation dan reload test.
- Cash session/opening cash/laporan kas.
- Transaction item snapshot untuk HPP/stok historis.
- Checkout prototype sekarang memvalidasi dan mengurangi stok IndexedDB serta menyimpan HPP item.
- SQLite native.
- Capacitor/APK installable.
- Printer Bluetooth ESC/POS.

### Phase 4 — APK Build Engine dan entitlement

Status: **belum dimulai**.

Belum tersedia queue/worker, template versioning, signing, artifact storage, quota ledger, build history, dan authorized download.

### Phase 5 — Bluetooth printer

Status: **belum dimulai**.

### Phase 6 — Developer panel dan hardening

Status: **belum dimulai**.

## Database lokal

- Apache XAMPP aktif.
- MariaDB XAMPP aktif, versi 10.4.32.
- Database: `usahakita_pos`.
- Semua migration Laravel berhasil.
- Backup kondisi sebelum recreate: `D:\project-pos\usahakita_pos-before-recreate.sql`.

## Test terakhir

Backend:

```powershell
C:\xampp\php\php.exe artisan test --no-coverage
```

Hasil:

```text
13 tests passed, 51 assertions
```

Template:

```text
node snapshot-loader.test.mjs — PASS
node validate-config.mjs config.snapshot.example.json — PASS
node --check snapshot-loader.js — PASS
node --check script.js — PASS
```

## Rencana besok

1. Rapikan Phase 2: cashier account, permission, QRIS, opening cash.
2. Tetapkan format login kasir offline dan verifier bcrypt/Argon2 yang aman.
3. Rancang paket snapshot + aset foto privat.
4. Tambahkan browser automation untuk import, login, permission, foto, reload IndexedDB, dan transaksi.
5. Jangan mulai Phase 4 sebelum gap keamanan dan persistence Phase 3 ditutup.

## Keputusan produk yang sudah ditetapkan

- Website memakai Google OIDC/ID token terverifikasi server; aplikasi membuat session/token sendiri. Role website: `DEVELOPER`, `PREMIUM`, `USER`.
- APK memakai login lokal `username + password`; password diverifikasi terhadap kredensial lokal yang aman.
- Satu APK boleh dipasang pada banyak perangkat.
- Isi/configuration APK immutable setelah import; kasir tidak dapat mengubah konfigurasi toko.
- Perubahan produk, permission, QRIS, atau identitas toko wajib melalui APK baru.
- Build APK wajib melewati entitlement/kuota; user harus upgrade premium melalui proses manual yang ditentukan sebelum build tambahan.

## Keputusan yang masih terbuka

- Backup manual atau sinkronisasi antarperangkat.
- Periode premium: **30 hari sejak aktivasi**.
- Free quota: **1 build per akun Google**.
- Target Android final dan arsitektur CPU.
- Lokasi build worker publik.

## Status jujur

Phase 1 foundation selesai. Phase 2 dan Phase 3 masih parsial. Project belum menghasilkan APK installable dan belum boleh masuk Phase 4 sebelum login kasir offline, foto offline, browser test, dan persistence end-to-end selesai. Keputusan produk untuk autentikasi, multi-device, dan konfigurasi immutable sudah ditetapkan.