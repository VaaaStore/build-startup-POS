# PROGRES.md

- [x] Phase 0: Audit dan spesifikasi
    - [x] Baca AGENT.md
    - [x] Keputusan OPEN DECISIONS (Diterima)
    - [x] Audit repository `https://github.com/VaaaStore/POS`
    - [x] Inventaris fitur dan dependensi (UI/JS Vanilla, IndexedDB, QRIS logic)
    - [x] Identifikasi komponen yang dapat digunakan kembali (logika POS & UI)
    - [x] Usulan struktur proyek (monorepo/folder terpisah)
    - [x] Diagram alur Owner Builder -> API -> Build Queue -> APK -> Cashier
    - [x] Finalisasi OPEN DECISIONS
- [x] Phase 1: Laravel foundation
    - [x] Setup project Laravel (`laravel-backend`)
    - [x] Konfigurasi database MariaDB/SQLite & `.env.example`
    - [x] Migrations users, stores, categories, products, cashier_accounts, build_entitlements, build_jobs, audit_logs
    - [x] Eloquent models & relationships
    - [x] Unit test entitlement (5 tests, 7 assertions)
- [/] Phase 2: Owner Builder website
    - [x] Install `laravel/socialite`
    - [x] Google Login route & callback; auto-provision user/free entitlement
    - [x] Welcome/landing view with Google Login button and responsive brand design
    - [x] Onboarding setup toko pertama dengan route `POST /stores`
    - [x] Dashboard owner dengan desain referensi dan statistik konfigurasi backend
    - [x] Store create/update form with ownership validation
    - [x] Feature tests guest access, store creation, cross-owner protection
    - [ ] Google OAuth integration test with real provider credentials
    - [x] Product & Category CRUD
    - [x] QRIS settings, opening cash, Cashier Account management, dan permission capability dasar
    - [x] APK config snapshot generator dan endpoint download
    - [x] Effective website role resolver: `DEVELOPER` dari `DEVELOPER_EMAILS`, `PREMIUM` dari entitlement aktif, fallback `USER`
    - [x] EntitlementService: reservasi atomic, periode starts/expires, release saat build gagal, riwayat pada `build_jobs`
    - [x] Google OAuth hardening dasar: verified email, valid subject/email, rate limit callback, session regeneration
    - [x] Snapshot immutable saat build: JSON + SHA-256, ownership, entitlement reservation, riwayat/status build
    - [x] Dashboard build control: halaman build, submit queue, riwayat, detail snapshot/status
    - [x] Phase 2A: Developer panel, premium activation/renewal/deactivation, 30-day period, audit log, server-side developer middleware
- [/] Phase 3: APK template & local POS
    - [x] Menyalin template POS lama ke `pos-template/`
    - [x] Menetapkan metadata template: Android minimum API 29 (Android 10), schema config v1
    - [x] Menambahkan `config.schema.json` untuk snapshot konfigurasi toko
    - [x] Menambahkan contoh snapshot `config.snapshot.example.json`
    - [x] Menambahkan validator runnable `validate-config.mjs`
    - [x] Integrasi snapshot Laravel ke template (service, endpoint download, kategori/produk/QRIS/kasir/permission)
    - [x] Test integrasi snapshot terhadap kontrak template (10 tests, 29 assertions total)
    - [x] Product & Category CRUD website
    - [x] Upload, preview, dan penghapusan foto produk pada storage lokal privat
    - [x] Validasi harga jual, HPP, stok, barcode, kategori, dan ownership
    - [x] Snapshot diperluas dengan stok; hash akun kasir tetap terpisah dari password website
    - [x] Test CRUD, foto, validasi, ownership, relasi, dan snapshot
    - [/] Phase 3 Tahap 3: importer snapshot v1 ke template, validasi runtime, katalog/identitas/QRIS/produk aktif, persistence IndexedDB
    - [x] Test loader snapshot valid, rusak, versi berbeda, kosong, dan permission dasar
    - [x] Login kasir offline bcrypt Laravel dengan `bcryptjs` lokal, lockout, logout, dan permission session dasar
    - [x] Checkout prototype: validasi stok, pengurangan stok IndexedDB, dan snapshot HPP pada transaction item
    - [ ] Migrasi penyimpanan transaksi ke SQLite native Android
    - [x] Build APK debug installable dengan Capacitor/Gradle; diuji pada LDPlayer dan HP
    - [ ] Login kasir username/password, permission capability
    - [ ] Checkout, stok, laporan kas, backup/restore native
    - [ ] Printer Bluetooth ESC/POS

Catatan Phase 3: template tetap web offline berbasis IndexedDB. Backend aktual memakai bcrypt; `bcryptjs` v3.0.3 BSD-3-Clause dibundel lokal tanpa CDN untuk verifikasi offline browser/WebView. Argon2 belum dibutuhkan karena bukan driver backend aktual. Foto privat offline, browser automation, dan SQLite/Capacitor belum selesai.
- [/] Phase 4: APK Build Engine & Entitlement Queue
    - [x] Queued `BuildApkJob` lifecycle boundary
    - [x] Worker failure returns reserved quota safely
    - [x] Capacitor/Android SDK/Gradle/JDK dan artifact debug APK lokal
    - [ ] Worker server nyata: snapshot injection, Gradle build, release signing, artifact storage/download
- [ ] Phase 5: Bluetooth Printer integration
- [ ] Phase 6: Developer Panel & Hardening

Catatan: Google OAuth belum diuji live tanpa credentials di `.env`; tidak ada secret di repository.

Keputusan produk:
- Website memakai Google OIDC/ID token terverifikasi server, lalu session/token aplikasi. Role: `DEVELOPER`, `PREMIUM`, `USER`.
- APK memakai login lokal `username + password`.
- APK boleh dipasang pada banyak perangkat; konfigurasi di APK immutable setelah import.
- Perubahan konfigurasi wajib melalui APK baru.
- Build tambahan wajib melalui entitlement/kuota premium; tidak ada bypass dari APK.
- Premium berlaku 30 hari sejak aktivasi.
- Free quota berlaku 1 build per akun Google.

Validasi terbaru: PHPUnit 31 tests, 100 assertions — PASS. Frontend npm test — PASS. Blade view cache — PASS. Capacitor sync dan Gradle debug build — PASS; APK debug ter-install di LDPlayer/HP. Dashboard/onboarding/katalog/build UI memakai route Laravel dan data backend. Open: browser E2E, SQLite native, native media, worker APK server, release signing, artifact storage/download, Bluetooth printer.

