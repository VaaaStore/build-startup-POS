# Infrastruktur UsahaKita POS Builder

Checklist infrastruktur untuk menyelesaikan Phase 1–4 sampai APK nyata, pengujian, dan deployment.

## 1. Ringkasan wajib

| Komponen | Wajib | Status laptop saat ini |
|---|---:|---|
| Windows 11 64-bit | Ya | TERSEDIA |
| Git | Ya | TERSEDIA |
| PHP 8.2 + Composer | Ya | TERSEDIA |
| XAMPP Apache/MariaDB | Ya untuk lokal | TERSEDIA |
| Node.js/npm | Ya | TERSEDIA |
| PHP `zip`, `intl`, `gd` | Ya | AKTIF |
| JDK 17 | Ya untuk Android | BELUM TERSEDIA |
| Android Studio | Ya untuk setup SDK | BELUM TERSEDIA |
| Android SDK | Ya | BELUM TERSEDIA |
| SDK Platform Tools / `adb` | Ya | BELUM TERSEDIA |
| SDK Build Tools | Ya | BELUM TERSEDIA |
| Android Emulator atau perangkat Android | Salah satu | BELUM DIVERIFIKASI |
| Gradle Wrapper | Ya | Dibuat setelah project Android tersedia |
| Capacitor | Ya | Node packages tersedia; project Android belum dibuat |
| SQLite Capacitor plugin | Ya untuk native storage | BELUM TERPASANG |
| Playwright + Chromium | Ya untuk browser E2E | TERSEDIA |
| Android signing keystore | Ya sebelum release | BELUM DIBUAT |

## 2. Software laptop

### Wajib

- Git.
- PHP 8.2 sesuai XAMPP.
- Composer.
- Node.js LTS + npm.
- JDK 17.
- Android Studio.

Android Studio dipakai untuk memasang SDK. Gradle global tidak wajib; gunakan `android/gradlew.bat` dari Gradle Wrapper.

### Instalasi Android Studio

Unduh dari:

```text
https://developer.android.com/studio
```

Saat instalasi, pilih Android Studio, Android SDK, Android SDK Platform, dan Android Virtual Device.

Di `SDK Manager`, pasang:

- Android SDK Platform 35.
- Android SDK Build-Tools.
- Android SDK Platform-Tools.
- Android SDK Command-line Tools.

Target minimum: JDK 17, Android SDK API 35, `adb` tersedia.

Pilih salah satu untuk testing: emulator Android Studio atau perangkat Android fisik dengan USB debugging.

```powershell
java -version
adb version
adb devices
```

## 3. Environment variables Windows

Sesuaikan path aktual:

```text
JAVA_HOME=C:\Program Files\Java\jdk-17
ANDROID_HOME=C:\Users\<user>\AppData\Local\Android\Sdk
ANDROID_SDK_ROOT=C:\Users\<user>\AppData\Local\Android\Sdk
```

Tambahkan ke `PATH`:

```text
%JAVA_HOME%\bin
%ANDROID_HOME%\platform-tools
%ANDROID_HOME%\cmdline-tools\latest\bin
```

Jangan memasukkan signing key, password, atau `.env` ke Git.

## 4. PHP dan Laravel lokal

Extension wajib:

```text
openssl
pdo_mysql
mbstring
tokenizer
xml
ctype
json
fileinfo
curl
zip
intl
gd
```

Validasi:

```powershell
C:\xampp\php\php.exe -m
Set-Location D:\project-pos\laravel-backend
C:\xampp\php\php.exe artisan migrate:status
C:\xampp\php\php.exe artisan test
```

Jangan menjalankan `migrate:fresh` pada database pengguna.

## 5. Node, Capacitor, dan browser test

Dependency project: `@capacitor/core`, `@capacitor/cli`, `@capacitor/android`, `bcryptjs`, `playwright`.

```powershell
Set-Location D:\project-pos\pos-template
npm install
npm test
npm audit
npx cap --version
npx playwright install chromium
npx playwright --version
```

Versi Capacitor harus konsisten antar `core`, `cli`, dan `android`. Jangan menjalankan `npm audit fix --force` tanpa review lockfile dan regression test.

## 6. Capacitor Android foundation

Struktur target:

```text
pos-template/
  android/
  capacitor.config.*
  package.json
  package-lock.json
```

Checklist: app ID valid dan konsisten; asset lokal; `npx cap add android`; `npx cap sync android`; `android/gradlew.bat assembleDebug`; APK terpasang; snapshot terbaca saat first launch.

Jangan menghapus versi browser/IndexedDB sebelum native path terbukti.

## 7. SQLite native

Gunakan adapter tunggal:

```text
POS domain logic
        ↓
Storage adapter
   ├── IndexedDB: browser/PWA
   └── SQLite: Capacitor Android
```

Minimal data: `settings`, `categories`, `products`, `media`, `cashiers`, `cash_sessions`, `cash_movements`, `transactions`, `transaction_items`, `transaction_adjustments`, `printer_settings`.

Migration wajib: snapshot → SQLite, IndexedDB lama → SQLite bila perlu, backup → SQLite, restore transaction-safe, schema version, rollback. Password tetap Laravel bcrypt.

## 8. Android build worker

Worker membutuhkan Laravel queue, queue backend, JDK/SDK/Gradle, workspace terisolasi, snapshot validator, snapshot injection, Capacitor sync, Gradle release build, APK validation, private artifact storage, authorized download, cleanup, timeout, resource limit, dan log sanitization.

Lifecycle:

```text
queued → processing → artifact validation → completed
processing → failed → quota reservation dikembalikan
```

Quota hanya dikonsumsi setelah APK valid, signed, tersimpan, dan siap diunduh. Jangan menjalankan Gradle build lama di HTTP request.

## 9. Signing dan artifact

Sebelum release: Android keystore, alias, password, signing dari environment/secret manager, signature validation, package ID validation, checksum, private storage, dan authorized download.

Keystore tidak boleh berada di Git, `.env.example`, source code, database, atau APK.

## 10. Browser automation

Playwright wajib menguji owner login/test session, dashboard, store/category/product CRUD, private image, snapshot import, offline cashier, checkout, stock, HPP, cash session, reports, refund/void, logout, reload, backup/restore.

Google OAuth asli cukup manual smoke test terpisah; E2E tidak boleh bergantung pada provider eksternal setiap run.

## 11. Production infrastructure

XAMPP hanya untuk lokal. Production minimal:

```text
Linux server
Nginx
PHP-FPM
MariaDB/MySQL
Redis atau database queue
Supervisor/systemd
HTTPS + domain
Private artifact storage
Web worker terpisah
Android build worker terisolasi
Monitoring + log rotation
Backup database
```

Pisahkan web server, queue worker, Android build worker, database, dan artifact storage.

## 12. Security checklist

- `.env`, Google Client Secret, signing key tidak tracked.
- Role dan ownership divalidasi server-side.
- Snapshot immutable dan SHA-256 diverifikasi.
- Artifact hanya dapat diunduh pemilik/developer berwenang.
- Build command tidak menerima shell input mentah.
- Workspace build diisolasi dan dibersihkan.
- Foto tetap private.
- Password kasir tetap Laravel bcrypt.
- Backup restore memvalidasi schema sebelum replace.
- QRIS tidak dianggap sukses hanya karena QR tampil.

## 13. Urutan kerja

1. Install JDK 17.
2. Install Android Studio, SDK, Platform Tools, Build Tools.
3. Pilih emulator atau perangkat Android.
4. Verifikasi `java`, `adb`, SDK.
5. Buat Capacitor Android project.
6. Build APK debug pertama.
7. Implementasikan storage adapter.
8. Integrasikan SQLite native.
9. Import snapshot ke SQLite.
10. Selesaikan foto offline, cash session, reports, refund/void.
11. Jalankan Playwright E2E.
12. Buat worker workspace dan snapshot injection.
13. Build APK release.
14. Validasi, sign, dan simpan artifact.
15. Konsumsi quota hanya setelah artifact valid.
16. Deploy web/queue/build worker terpisah.

## 14. Definition of Ready Phase 4

```text
java -version
adb version
adb devices
npx cap add android
npx cap sync android
android/gradlew.bat assembleDebug
APK ter-install
Snapshot terbaca
SQLite database terbentuk
Playwright smoke test PASS
```

## 15. Status saat dokumen dibuat

```text
Backend Laravel/MariaDB: READY lokal
PHP extensions: READY
Playwright/Chromium: READY
Capacitor Node packages: READY
JDK/Android Studio/SDK/adb: BLOCKED, belum terpasang
Capacitor Android project: NOT STARTED
SQLite native: NOT STARTED
APK nyata: BLOCKED
Production worker: NOT STARTED
```