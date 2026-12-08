# AGENT.md — UsahaKita POS Builder

> Dokumen instruksi utama untuk AI coding agent yang mengembangkan platform pembuat APK POS.
> Baca seluruh dokumen ini sebelum mengubah kode. Jangan langsung melakukan rewrite proyek.

## 1. Tujuan Produk

Bangun **UsahaKita POS Builder**, sebuah platform yang memungkinkan pemilik UMKM mengonfigurasi aplikasi kasir sendiri melalui website, lalu menghasilkan file Android APK yang dapat diinstal.

Produk terdiri dari tiga bagian:

1. **Website pelanggan (Owner Builder):** login Google, konfigurasi toko, produk, foto, QRIS, akun kasir, permission, modal awal, pratinjau aplikasi, dan pembuatan APK.
2. **Android POS APK:** aplikasi kasir khusus toko yang membawa konfigurasi toko dan data awal yang diperlukan. Data transaksi operasional disimpan secara lokal di perangkat menggunakan SQLite.
3. **Website Developer/Admin:** pengelolaan user, pemberian status premium, kuota build, pemantauan build, dan seluruh fungsi website pelanggan.

Model bisnis:
- User biasa: satu kali build APK berhasil (jatah seumur hidup).
- User premium: 20 kali build APK berhasil per periode bulanan.
- Developer: build tidak terbatas.
- Upgrade premium dilakukan secara manual melalui WhatsApp **088216183968**. Pelanggan mengirim akun/email Google yang digunakan; developer memverifikasi dan mengaktifkan premium dari panel admin.
- Jangan membuat pembayaran otomatis atau payment gateway untuk premium pada tahap awal.

## 2. Aturan Kerja Agent — WAJIB

1. **Audit repository terlebih dahulu.** Periksa seluruh file, struktur, dependensi, dan perilaku proyek POS lama sebelum mengubah apa pun.
2. Repository lama: `https://github.com/VaaaStore/POS`.
3. Pertahankan dan gunakan kembali kode/fitur yang masih layak, khususnya alur kasir, katalog, keranjang, transaksi, QRIS, struk, dan utilitas yang telah ada. Jangan menghapus fitur tanpa alasan teknis dan persetujuan.
4. Jangan mengklaim fitur sudah selesai sebelum implementasi dan pengujian benar-benar dilakukan.
5. Jangan membuat tombol atau menu palsu. Setiap kontrol UI harus bekerja atau diberi status “belum tersedia”.
6. Kerjakan bertahap. Setelah setiap tahap, jalankan test, lint/format bila tersedia, dan laporkan file yang diubah serta hasil pengujian.
7. Jangan mengubah konfigurasi produksi, menghapus database, mereset data, atau menjalankan migrasi destruktif tanpa persetujuan eksplisit.
8. Jangan memasukkan secret, password, Google client secret, database credential, JWT secret, atau Android signing key ke Git.
9. Sediakan `.env.example` tanpa nilai rahasia.
10. Jika ada ambiguitas penting, catat sebagai `OPEN DECISIONS` dan tanyakan sebelum membuat keputusan yang sulit dibalik.
11. Utamakan UI mobile-friendly, aksesibel, cepat, dan berbahasa Indonesia.
12. Buat dokumentasi setup lokal, build, deployment, backup, dan troubleshooting.

## 3. Teknologi dan Batasan Arsitektur

### Stack yang diminta
- Backend website/API: **Laravel (PHP)**.
- Database website: **MariaDB**.
- Lingkungan development lokal yang diinginkan: **XAMPP** (Apache/PHP/MariaDB).
- Android: APK yang dapat diinstal pada perangkat Android.
- Penyimpanan data aplikasi Android: **SQLite lokal**.
- Login website: Google OAuth 2.0 / OpenID Connect dengan verifikasi token di server.
- API authentication/session: JWT atau mekanisme token Laravel yang aman dan terdokumentasi.

### Catatan tentang “Laravel Rust”
Pengguna menyebut “Laravel Rust”. Jangan menebak bahwa Laravel dan Rust harus menjadi dua backend yang sama-sama menangani semua request.
- Gunakan Laravel sebagai backend utama dan sumber kebenaran untuk akun, konfigurasi toko, entitlement/kuota, serta build job.
- Tanyakan apakah Rust memang diwajibkan dan untuk komponen apa.
- Jika dikonfirmasi, Rust dapat dipertimbangkan sebagai worker/service khusus yang terisolasi (misalnya proses build atau utilitas performa), bukan menggandakan business logic Laravel.
- Jangan menambahkan Rust hanya demi terlihat menggunakan banyak teknologi.

### Android packaging
Proyek POS lama menggunakan HTML/CSS/JavaScript. Audit apakah UI dan logikanya dapat dipakai kembali sebagai aplikasi Android melalui **Capacitor** dengan plugin native yang diperlukan.
- Jangan menganggap website statis otomatis menjadi APK native yang lengkap.
- Bluetooth printer harus menggunakan plugin/native Android yang mendukung ESC/POS.
- Jika Capacitor tidak memenuhi kebutuhan, ajukan alternatif beserta alasan sebelum mengganti pendekatan.
- APK harus diuji sebagai file hasil build yang benar-benar dapat diinstal, bukan hanya preview web.

### Lingkungan lokal dan produksi
- XAMPP boleh digunakan untuk development lokal.
- XAMPP di komputer developer bukan hosting produksi yang dapat diakses pelanggan dari internet.
- Dokumentasikan kebutuhan server/hosting untuk deployment publik.
- Jangan membuka database MariaDB langsung ke internet. Akses database hanya melalui backend/API.

## 4. Arsitektur Produk

### 4.1 Website Owner Builder
Halaman dan modul:
- Login dengan Google.
- Onboarding/pembuatan toko pertama.
- Dashboard ringkasan.
- Identitas toko dan tampilan struk.
- Manajemen produk, kategori, harga, stok, barcode, dan foto.
- Pratinjau katalog sebagaimana tampil di APK.
- Pengaturan string QRIS statis dan pratinjau QR.
- Manajemen akun kasir.
- Pengaturan role dan permission kasir.
- Pengaturan modal awal/shift.
- Preview konfigurasi APK.
- Build APK, status build, riwayat build, dan unduh APK.
- Status kuota gratis/premium dan masa aktif premium.
- Instruksi upgrade premium melalui WhatsApp.

### 4.2 Website Developer/Admin
Developer memiliki seluruh fitur Owner Builder ditambah:
- Daftar dan pencarian pengguna berdasarkan email Google.
- Detail akun, toko, status akun, dan riwayat build.
- Aktivasi/nonaktifkan premium.
- Atur tanggal mulai dan berakhir premium.
- Atur kuota sesuai kebijakan sistem; default premium 20 build per bulan.
- Developer role mendapatkan unlimited build.
- Pantau antrean, log, kegagalan, dan hasil build.
- Batalkan atau tandai build yang gagal tanpa mengurangi kuota.
- Kelola versi template APK.
- Audit log tindakan admin.
- Pengaturan sistem dasar.
- Jangan pernah meminta atau menyimpan password Google pelanggan.

### 4.3 Android Cashier APK
Aplikasi dibundel dengan konfigurasi khusus toko:
- Identitas toko, logo, footer struk.
- Produk, kategori, foto, harga, dan data awal yang diperlukan.
- QRIS string yang dipasang oleh owner.
- Akun kasir dan permission yang telah ditentukan.
- Versi konfigurasi dan identitas build.

Fitur kasir:
- Login kasir.
- Katalog dan pencarian produk.
- Keranjang, ubah kuantitas, hapus item.
- Hitung subtotal, diskon (jika diaktifkan), total, uang diterima, dan kembalian.
- Pembayaran tunai dan QRIS.
- Simpan transaksi lokal.
- Riwayat transaksi harian sesuai batas akses.
- Lihat modal awal/uang kas yang ditetapkan.
- Cetak struk ke printer thermal Bluetooth ESC/POS.
- Logout dan penguncian sesi.

Fitur Super Kasir:
- Semua fitur kasir biasa.
- Dashboard aplikasi: omzet/profit harian, mingguan, bulanan.
- Pengaturan modal/shift sesuai permission.
- Pengaturan QRIS sesuai permission.
- Edit identitas toko/struk sesuai permission.
- Cetak struk.

**Penting:** definisikan permission sebagai capability terpisah, bukan hanya role yang mengunci seluruh aplikasi. Owner dapat mengaktifkan/nonaktifkan capability untuk setiap akun. Role default:
- `CASHIER`: transaksi, melihat transaksi harian miliknya, melihat modal, mencetak struk.
- `SUPER_CASHIER`: fitur cashier ditambah dashboard dan capability pengaturan yang diberikan.
- `OWNER`: hanya untuk website owner; tidak otomatis menjadi akun kasir.
- `DEVELOPER`: akses admin platform.

## 5. Aturan Data: Server vs Lokal

### Website MariaDB
MariaDB menyimpan:
- users dan identitas Google (sub/Google subject, email terverifikasi, nama, foto profil).
- stores dan owner-store relationship.
- konfigurasi toko.
- produk, kategori, metadata foto, harga, stok awal, barcode.
- akun kasir dan permission.
- status premium, masa aktif, kuota, dan penggunaan build.
- build jobs, build artifacts metadata, versi template.
- audit logs.

### Android SQLite lokal
SQLite menyimpan:
- konfigurasi toko yang dibundel/diimpor.
- produk dan kategori untuk pemakaian kasir.
- akun kasir lokal atau kredensial lokal yang aman.
- permission yang dibundel.
- transaksi dan item transaksi.
- sesi/modal kasir dan pergerakan kas.
- pengaturan printer.
- nomor transaksi lokal dan metadata.
- log cetak/operasi seperlunya.

### Batasan yang wajib dijelaskan di UI/dokumentasi
Karena transaksi disimpan lokal dan tidak ada sinkronisasi transaksi ke server pada tahap awal:
- Owner tidak dapat melihat transaksi APK secara real-time dari website.
- Data transaksi hanya ada di perangkat APK, kecuali pengguna melakukan export/backup.
- Jika APK dihapus atau perangkat rusak tanpa backup, data lokal dapat hilang.
- Produk/permission yang diubah di website tidak otomatis berubah di APK lama. User perlu membuat dan memasang APK baru atau mengimpor paket konfigurasi terbaru.
- Jangan menjanjikan cloud backup atau sinkronisasi sebelum fitur tersebut benar-benar dibuat.

Rancang format **export/import backup lokal** yang tervalidasi dan berversi. Jangan menimpa database lokal tanpa konfirmasi dan backup terlebih dahulu.

## 6. Autentikasi dan Keamanan

### Website Google login
- Gunakan Google OAuth 2.0 / OpenID Connect.
- Verifikasi ID token di backend: signature, issuer, audience/client ID, expiry, dan email verification.
- Gunakan Google `sub` sebagai identifier stabil, bukan email sebagai satu-satunya identitas.
- Setelah verifikasi, buat sesi/token aplikasi sendiri dengan expiry, rotation/revocation yang sesuai.
- Lindungi endpoint owner berdasarkan ownership store.
- Terapkan rate limit pada login dan endpoint sensitif.
- Jangan percaya role, owner ID, store ID, harga, kuota, atau permission yang dikirim dari browser tanpa validasi backend.

### Akun kasir lokal
- Jangan menyimpan password/PIN dalam bentuk plaintext di APK atau SQLite.
- Gunakan hash password/PIN yang sesuai; batasi percobaan login dan beri jeda/lockout.
- Jangan memasukkan PIN default yang sama pada semua toko.
- Pertimbangkan keterbatasan keamanan aplikasi offline: APK dan database pada perangkat dapat dianalisis oleh pengguna yang memiliki akses fisik/root. Jelaskan batasan ini.
- Permission harus diterapkan pada navigasi dan setiap aksi, bukan hanya menyembunyikan tombol.
- Jangan pernah membundel secret server, JWT signing secret, Google client secret, atau private key ke APK.

### Developer access
- Developer role harus diberikan melalui konfigurasi awal/seed yang aman atau proses admin yang terkontrol.
- Jangan membuat akun developer hanya karena seseorang mengetahui URL admin.
- Jangan memberikan akses developer kepada akun Google pelanggan.
- Semua tindakan pemberian premium dan perubahan kuota dicatat dalam audit log.

## 7. Model Kuota Build APK

Definisi:
- Free: `lifetime_successful_build_limit = 1`.
- Premium: `successful_build_limit = 20` untuk setiap periode bulanan.
- Developer: unlimited.

Aturan:
1. Kuota hanya dikonsumsi setelah build sukses, artifact lolos pemeriksaan, dan siap diunduh.
2. Build yang gagal, dibatalkan, atau tidak menghasilkan APK valid tidak mengurangi kuota.
3. Reservasi kuota harus atomik/transactional untuk mencegah dua build paralel memakai kuota terakhir.
4. Simpan ledger penggunaan build; jangan hanya mengandalkan angka counter yang dapat berubah tanpa jejak.
5. Tentukan timezone periode premium secara konsisten (default `Asia/Jakarta`).
6. Tetapkan definisi bulan premium: kalender bulanan atau 30 hari sejak aktivasi. Default yang disarankan: periode kalender berdasarkan tanggal aktivasi atau periode bulanan yang ditetapkan admin; keputusan final harus konsisten dan ditampilkan ke user.
7. Perubahan produk/konfigurasi yang tidak menghasilkan APK tidak menggunakan kuota.
8. Build ulang untuk memperbaiki kegagalan sistem tidak boleh membebani user.
9. Cegah penyalahgunaan dengan build queue, rate limit, dan validasi kepemilikan toko.

Tampilkan kepada user:
- Paket aktif.
- Sisa kuota.
- Periode reset/masa berlaku premium.
- Status build.
- Riwayat build dan tombol unduh yang masih berlaku.

## 8. APK Build Engine

Membangun APK adalah pekerjaan server-side yang berat. Jangan menjalankan proses build Android secara langsung dalam HTTP request yang menunggu lama.

Desain yang disarankan:
1. User menekan tombol “Buat APK”.
2. Backend memvalidasi user, store ownership, konfigurasi, versi, dan kuota.
3. Backend membuat snapshot konfigurasi yang immutable.
4. Backend membuat build job dan memasukkannya ke queue.
5. Worker mengambil job dan membangun APK dari template Android.
6. Worker menjalankan validasi hasil: file ada, ukuran masuk akal, signature valid, package ID sesuai, dan metadata build cocok.
7. Jika sukses, simpan artifact dan tandai job berhasil.
8. Konsumsi kuota secara atomik setelah hasil valid.
9. Jika gagal, simpan log aman dan jangan mengurangi kuota.
10. User dapat mengunduh APK melalui URL yang memiliki otorisasi/masa berlaku.

Persyaratan build:
- Gunakan template APK yang terkontrol dan berversi.
- Jangan menyisipkan input user mentah ke shell command.
- Isolasi setiap build job; batasi CPU, memori, waktu, dan ukuran upload.
- Bersihkan direktori sementara setelah job selesai.
- Simpan signing key di secret manager/environment aman, bukan di repository atau source APK.
- Lindungi artifact agar hanya pemilik dan developer berwenang yang dapat mengunduh.
- Buat package/application ID yang unik dan valid untuk setiap aplikasi toko.
- Hindari konflik jika user membuat APK berulang kali.
- Dokumentasikan proses signing dan kebijakan update APK.
- Jangan mengklaim “unlimited” tanpa batas operasional yang wajar; developer bypass kuota produk, tetapi sistem tetap dapat menerapkan proteksi penyalahgunaan/infrastruktur.

## 9. QRIS dan Pembayaran

- Pada tahap awal, owner memasukkan string QRIS statis milik tokonya.
- Validasi struktur/format dan tampilkan preview QR sebelum disimpan.
- Jangan menyatakan pembayaran berhasil hanya karena QR ditampilkan atau pelanggan menunjukkan screenshot.
- QRIS statis tidak otomatis mengonfirmasi nominal/penerimaan pembayaran.
- Jika format QRIS mendukung penambahan nominal, implementasikan secara hati-hati dan uji kompatibilitas dengan aplikasi pembayaran.
- Status transaksi QRIS pada tahap awal harus memiliki alur konfirmasi manual yang jelas.
- Jangan menyimpan kredensial merchant atau data rahasia payment gateway dalam APK.
- Integrasi payment gateway otomatis adalah fase terpisah dan harus menggunakan PJP yang berizin.

## 10. Kasir, Modal, dan Perhitungan Keuangan

Bedakan secara tegas:
- Penjualan/omzet.
- Modal/HPP produk.
- Laba kotor.
- Pengeluaran kas.
- Uang modal awal laci.
- Uang tunai hasil penjualan.
- Pembayaran QRIS/non-tunai.
- Uang kas yang seharusnya tersedia.
- Uang fisik hasil hitung kasir.
- Selisih kas.

Rumus dasar:
- `gross_sales = jumlah nilai penjualan item setelah diskon item/transaksi sesuai aturan`.
- `cogs = jumlah (qty x harga_modal_snapshot)`.
- `gross_profit = gross_sales - cogs`.
- `expected_cash = opening_cash + cash_sales - cash_refunds - cash_expenses + cash_in`.
- Penjualan QRIS/non-tunai **tidak** ditambahkan ke uang fisik laci.
- Kembalian mengurangi uang tunai yang diterima dan tidak boleh dihitung sebagai penjualan tambahan.

Simpan harga jual dan harga modal sebagai snapshot di `transaction_items` agar laporan historis tidak berubah ketika harga produk diedit.

Gunakan integer rupiah (bukan floating point) untuk nilai uang.

Sediakan status transaksi: pending, completed, cancelled/refunded sesuai kebutuhan. Jangan menghapus transaksi selesai secara permanen; gunakan void/refund dengan jejak audit.

Nomor transaksi harus unik dalam satu toko/perangkat/periode dan tetap aman saat offline.

## 11. Printer Bluetooth dan Struk

- Target printer thermal Bluetooth ESC/POS 58 mm dan 80 mm.
- APK harus mendukung scan/pilih perangkat, izin Bluetooth Android yang sesuai versi OS, koneksi, cetak, dan penanganan disconnect.
- Jangan mengandalkan `window.print()` untuk direct Bluetooth printing.
- Cetak teks struk dengan encoding yang kompatibel; uji karakter Rupiah, huruf Indonesia, dan pemotongan kertas.
- Sediakan preview struk dan opsi cetak ulang dari riwayat.
- Simpan status cetak terpisah dari status pembayaran agar kegagalan printer tidak membuat transaksi hilang/gagal.
- Pengguna harus bisa mencoba test print.

## 12. Struktur Modul yang Disarankan

Sesuaikan dengan hasil audit dan konvensi Laravel, tetapi pisahkan tanggung jawab:

- Authentication & Google identity
- Users, roles, permissions
- Stores & store settings
- Products, categories, product images
- QRIS settings
- Cashier accounts
- Cash sessions & opening cash
- APK configuration snapshots
- Build quota & entitlement
- APK build jobs & artifacts
- Developer/admin panel
- Audit logs
- Local Android POS database/repositories
- POS checkout & payment methods
- Receipt/ESC-POS printing
- Local backup/restore

Gunakan migrations, seeders, form requests/validation, policies/gates, services, jobs/queues, dan API resources sesuai kebutuhan Laravel. Hindari menaruh semua business logic dalam controller.

## 13. UX dan Desain

Website:
- Dashboard modern, profesional, bersih, dan konsisten.
- Sidebar yang jelas.
- Responsif desktop/tablet/mobile.
- Alur onboarding sederhana.
- Form produk mudah digunakan, termasuk upload/preview foto.
- Preview APK/katalog.
- Status build dan kuota terlihat jelas.
- Bahasa utama Indonesia.

APK:
- Prioritaskan penggunaan satu tangan dan layar kecil.
- Tombol produk/checkout cukup besar.
- Alur transaksi cepat dengan jumlah tap minimal.
- Kontras dan ukuran teks mudah dibaca.
- Hindari menu owner pada akun kasir biasa.
- Tampilkan identitas toko dan kasir aktif.
- Sediakan empty state, loading, error, dan konfirmasi tindakan destruktif.

## 14. Pengujian Minimum

### Website
- Login Google valid/invalid.
- User tidak dapat membuka toko milik orang lain.
- CRUD produk dan upload foto.
- Permission owner/admin.
- Pembuatan akun kasir.
- Premium activation dan expiry.
- Kuota free satu kali.
- Kuota premium 20 per periode.
- Developer unlimited.
- Dua build paralel tidak menghabiskan kuota secara salah.
- Build gagal tidak mengurangi kuota.
- Unduh APK hanya oleh pemilik yang sah.

### APK
- Instal dan jalankan APK hasil build.
- Login kasir dan super kasir.
- Permission tiap role.
- Transaksi tunai dan QRIS manual.
- Hitung kembalian.
- Stok berkurang sesuai transaksi.
- Riwayat harian.
- Perhitungan modal dan kas.
- Profit harian/mingguan/bulanan.
- Printer Bluetooth, reconnect, test print, dan cetak ulang.
- Backup/restore SQLite.
- Data tetap ada setelah aplikasi ditutup dan dibuka kembali.

### Keuangan
Buat test case untuk:
- Tunai tepat.
- Tunai dengan kembalian.
- QRIS.
- Transaksi campuran jika kelak didukung.
- Refund/void.
- Pengeluaran kas.
- Modal awal nol dan bukan nol.
- Harga modal berubah setelah transaksi lama.
- Selisih uang kas.

## 15. Tahapan Implementasi dan Deliverables

Jangan membangun seluruh sistem dalam satu perubahan besar.

### Phase 0 — Audit dan spesifikasi
Deliverables:
- Audit repository POS lama.
- Daftar fitur yang dapat digunakan ulang.
- Diagram arsitektur.
- Daftar risiko dan keputusan terbuka.
- Rencana migrasi/struktur proyek.

### Phase 1 — Laravel foundation
Deliverables:
- Laravel project.
- Konfigurasi MariaDB/XAMPP.
- `.env.example`.
- Migrations dan seeders.
- Google login backend.
- Role dan policy dasar.
- Dokumentasi setup.

### Phase 2 — Owner Builder website
Deliverables:
- Dashboard owner.
- Store settings.
- CRUD produk/foto/kategori.
- QRIS settings.
- Kasir dan permission.
- Opening cash configuration.
- APK preview/config snapshot.

### Phase 3 — APK template dan local POS
Deliverables:
- Android shell dan build reproducible.
- SQLite schema.
- Login kasir lokal.
- Katalog dan checkout.
- Tunai dan QRIS manual.
- Riwayat transaksi.
- Modal dan perhitungan kas.
- Super cashier dashboard.
- Backup/restore.

### Phase 4 — APK Build Engine dan entitlement
Deliverables:
- Build queue/worker.
- Template versioning.
- Snapshot configuration.
- Signing dan artifact storage.
- Free/premium/developer entitlement.
- Kuota dan ledger.
- Riwayat build dan download.

### Phase 5 — Bluetooth printer
Deliverables:
- Device pairing/selection.
- ESC/POS print.
- Test print.
- Receipt formatting.
- Reprint.

### Phase 6 — Developer panel dan hardening
Deliverables:
- User lookup by Google email.
- Manual premium activation.
- Premium expiry/quota management.
- Build monitoring.
- Audit logs.
- Security tests.
- Deployment guide dan backup procedure.

## 16. OPEN DECISIONS — Jangan Asumsikan Diam-Diam

Agent harus mengangkat dan meminta keputusan untuk hal-hal berikut sebelum implementasi final:

1. **Makna “Laravel Rust”:** apakah Rust wajib? Jika iya, komponen apa yang harus ditulis dengan Rust?
2. **Sumber akun kasir:** apakah username + PIN, username + password, atau nomor HP + PIN?
3. **Batas perangkat:** apakah satu APK boleh dipasang di banyak perangkat atau harus diikat ke satu perangkat?
4. **Perubahan konfigurasi:** jika owner mengubah produk/permission/QRIS, apakah wajib build APK baru, atau perlu paket update konfigurasi yang dapat diimpor?
5. **Transaksi lokal:** apakah transaksi hanya tersimpan pada satu perangkat, atau perlu ekspor/import antarperangkat?
6. **Backup:** apakah backup manual cukup pada MVP?
7. **QRIS:** apakah hanya menampilkan QRIS statis dengan konfirmasi manual, atau perlu nominal dinamis jika format mendukung?
8. **Super Kasir:** apakah semua pengaturan yang disebutkan selalu boleh diakses, atau owner dapat mencabut permission satu per satu?
9. **Premium period:** 20 build per bulan kalender atau 30 hari sejak aktivasi?
10. **Free quota:** satu build seumur hidup per akun Google, per toko, atau per akun dan toko?
11. **APK identity:** apakah setiap toko mendapat package ID dan nama aplikasi unik?
12. **Target Android:** versi Android minimum dan arsitektur perangkat yang harus didukung.
13. **Build hosting:** di mana Android build worker akan dijalankan? XAMPP lokal tidak cukup untuk layanan build publik.
14. **Nama produk final:** apakah tetap VaaaStore POS, UsahaKita POS, atau nama lain?

Jika keputusan belum tersedia, gunakan default yang paling aman untuk prototype, dokumentasikan asumsi, dan jangan mengunci desain yang sulit diubah.

## 17. Definition of Done

Sebuah fitur baru dianggap selesai hanya jika:
- Implementasi tersedia dan terhubung ke alur nyata.
- Validasi input dan error handling tersedia.
- Permission/security diterapkan pada backend dan/atau aplikasi sesuai konteks.
- Test relevan lulus.
- Tidak merusak fitur lama.
- Dokumentasi penggunaan diperbarui.
- Tidak ada secret yang ter-commit.
- Status akhir dan keterbatasan dijelaskan secara jujur.

## 18. Instruksi Pertama untuk Agent

Mulai dari **Phase 0 — Audit dan spesifikasi**, bukan langsung menulis seluruh aplikasi.

1. Periksa repository `VaaaStore/POS` dan semua source yang tersedia.
2. Buat inventaris fitur dan dependensi.
3. Identifikasi bagian yang dapat digunakan kembali untuk Android.
4. Usulkan struktur monorepo atau pemisahan repository yang masuk akal.
5. Buat diagram alur Owner Builder → API → Build Queue → APK → Cashier.
6. Tampilkan daftar OPEN DECISIONS kepada pemilik.
7. Setelah keputusan penting dikonfirmasi, kerjakan Phase 1 secara bertahap.

Jangan menghapus atau mengganti proyek POS lama sebelum ada rencana migrasi dan backup yang jelas.
