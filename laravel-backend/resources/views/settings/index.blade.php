<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#f5f7fb">
<title>Pengaturan Akun Kasir — UsahaKita</title>
<style>
/* Hallmark direction: operational workspace, cobalt controls, calm paper surfaces.
   Page anatomy follows the task: configure store payment/capital, create cashier roles,
   review saved accounts, then continue to APK build. */
:root{
  color-scheme:light;
  --page:oklch(97.5% .008 255);
  --surface:oklch(100% 0 0);
  --surface-soft:oklch(98.2% .009 255);
  --ink:oklch(27% .035 258);
  --ink-strong:oklch(21% .04 258);
  --muted:oklch(55% .035 258);
  --faint:oklch(68% .025 258);
  --line:oklch(91% .018 255);
  --line-strong:oklch(86% .025 255);
  --blue:oklch(51% .22 265);
  --blue-hover:oklch(44% .21 265);
  --blue-soft:oklch(94% .045 265);
  --green:oklch(48% .13 158);
  --green-soft:oklch(96% .035 158);
  --red:oklch(53% .19 25);
  --red-soft:oklch(96% .035 25);
  --shadow:0 16px 44px oklch(28% .045 258 / .055);
  --radius-lg:18px;
  --radius-md:11px;
  --space-1:4px;--space-2:8px;--space-3:12px;--space-4:16px;
  --space-5:20px;--space-6:24px;--space-8:32px;--space-10:40px;
  --ease-out:cubic-bezier(.2,.75,.25,1);
  --ease-in:cubic-bezier(.55,.05,.8,.4);
  --ease-in-out:cubic-bezier(.65,0,.35,1);
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{
  margin:0;background:var(--page);color:var(--ink);
  font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;
  font-size:14px;line-height:1.55;-webkit-font-smoothing:antialiased;
}
button,input,textarea{font:inherit}
button{cursor:pointer}
a{color:inherit}
.topbar{
  min-height:72px;background:var(--surface);border-bottom:1px solid var(--line);
  display:flex;align-items:center;justify-content:space-between;gap:20px;
  padding:0 max(28px,calc((100vw - 1320px)/2));
}
.brand{display:flex;align-items:center;gap:11px;text-decoration:none;color:var(--ink-strong)}
.brand-mark{
  width:36px;height:36px;border-radius:11px;background:var(--blue);color:white;
  display:grid;place-items:center;font-size:19px;font-weight:900;letter-spacing:-1px;
}
.brand-name{font-size:18px;font-weight:850;letter-spacing:-.65px}
.top-actions{display:flex;align-items:center;gap:12px}
.user-block{display:flex;align-items:center;gap:10px}
.avatar{
  width:34px;height:34px;border-radius:50%;background:var(--blue-soft);
  color:var(--blue);display:grid;place-items:center;font-weight:800;font-size:12px;
}
.user-name{font-size:12px;font-weight:750;color:var(--ink-strong)}
.user-caption{font-size:10px;color:var(--muted)}
.btn{
  min-height:39px;border:1px solid transparent;border-radius:9px;padding:9px 14px;
  display:inline-flex;align-items:center;justify-content:center;gap:8px;
  text-decoration:none;font-size:12px;font-weight:750;transition:background .16s var(--ease-out),border-color .16s var(--ease-out),transform .16s var(--ease-out);
}
.btn:active{transform:translateY(1px)}
.btn-primary{background:var(--blue);color:white}
.btn-primary:hover{background:var(--blue-hover)}
.btn-secondary{background:var(--surface);border-color:var(--line-strong);color:var(--ink)}
.btn-secondary:hover{background:var(--surface-soft);border-color:var(--faint)}
.btn-quiet{background:transparent;color:var(--muted);border-color:var(--line)}
.btn-quiet:hover{background:var(--surface-soft);color:var(--ink)}
.btn:focus-visible,input:focus-visible,textarea:focus-visible,a:focus-visible{
  outline:3px solid oklch(72% .14 265 / .55);outline-offset:2px;
}
.page{max-width:1030px;margin:0 auto;padding:36px 26px 64px}
.page-top{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:25px}
.breadcrumb{font-size:12px;color:var(--muted);font-weight:650}
.breadcrumb strong{color:var(--ink-strong)}
.step-track{
  display:flex;align-items:center;gap:9px;flex-wrap:wrap;margin:0 0 10px;
  color:var(--blue);font-size:10px;font-weight:850;letter-spacing:.075em;text-transform:uppercase;
}
.step-track .arrow{color:var(--faint);font-size:14px}
.page-heading{margin:0 0 24px;max-width:690px}
.page-heading h1{font-size:30px;line-height:1.16;letter-spacing:-1.05px;color:var(--ink-strong);margin:0 0 8px;font-weight:820}
.page-heading p{margin:0;color:var(--muted);font-size:13px;max-width:620px}
.content{display:grid;gap:16px}
.panel{
  background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);
  box-shadow:var(--shadow);padding:26px;
}
.panel-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;margin-bottom:19px}
.panel-head h2{margin:0 0 5px;color:var(--ink-strong);font-size:19px;line-height:1.25;letter-spacing:-.45px}
.panel-head p{margin:0;color:var(--muted);font-size:12px}
.panel-icon{
  width:38px;height:38px;flex:0 0 auto;border-radius:11px;background:var(--blue-soft);
  color:var(--blue);display:grid;place-items:center;font-size:17px;font-weight:800;
}
.field{display:grid;gap:6px;margin-bottom:15px}
.field label{font-size:12px;font-weight:720;color:var(--ink)}
.field-hint{font-size:10px;color:var(--muted)}
.control{
  width:100%;min-height:44px;border:1px solid var(--line-strong);border-radius:9px;
  background:var(--surface);color:var(--ink-strong);padding:10px 12px;font-size:12px;
  transition:border-color .15s var(--ease-out),box-shadow .15s var(--ease-out);
}
textarea.control{min-height:76px;resize:vertical}
.control::placeholder{color:var(--faint)}
.control:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px oklch(70% .14 265 / .15)}
.form-row{display:grid;grid-template-columns:1fr 220px;gap:15px;align-items:end}
.panel-actions{display:flex;align-items:center;gap:10px;margin-top:2px}
.inline-feedback{min-height:18px;margin:10px 0 0;font-size:11px;color:var(--green)}
.panel-rule{height:1px;background:var(--line);margin:23px 0}
.cashier-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.cashier-grid .field{margin:0}
.super-toggle{
  display:flex;align-items:center;gap:10px;padding:12px 13px;border:1px solid var(--line);
  background:var(--surface-soft);border-radius:10px;margin:16px 0 14px;
}
.super-toggle input,.permission input{accent-color:var(--blue);width:15px;height:15px}
.super-toggle label{font-size:12px;font-weight:750;color:var(--ink-strong);cursor:pointer}
.super-toggle small{display:block;color:var(--muted);font-size:10px;font-weight:450}
.permissions-title{font-size:11px;font-weight:750;color:var(--ink);margin:0 0 9px}
.permission-list{display:flex;flex-wrap:wrap;gap:8px}
.permission{
  display:inline-flex;align-items:center;gap:7px;min-height:34px;padding:6px 10px;
  border:1px solid var(--line);border-radius:8px;background:var(--surface);color:var(--muted);
  font-size:11px;cursor:pointer;transition:border-color .15s var(--ease-out),background .15s var(--ease-out),color .15s var(--ease-out);
}
.permission:has(input:checked){border-color:oklch(82% .08 265);background:var(--blue-soft);color:var(--blue)}
.permission input{margin:0}
.permission input:disabled{opacity:.6}
.form-bottom{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-top:19px}
.form-note{font-size:10px;color:var(--muted);max-width:450px}
.list-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:15px}
.list-head h2{font-size:18px;letter-spacing:-.4px;margin:0;color:var(--ink-strong)}
.count{font-size:10px;font-weight:750;color:var(--blue);background:var(--blue-soft);padding:5px 9px;border-radius:20px}
.empty-state{
  display:flex;align-items:center;gap:13px;padding:17px;border:1px dashed var(--line-strong);
  border-radius:11px;background:var(--surface-soft);
}
.empty-icon{width:36px;height:36px;border-radius:10px;background:var(--surface);display:grid;place-items:center;color:var(--faint);font-size:17px}
.empty-state strong{display:block;font-size:12px;color:var(--ink)}
.empty-state span{display:block;font-size:11px;color:var(--muted);margin-top:2px}
.account-list{display:grid;gap:9px}
.account-item{
  display:flex;align-items:center;justify-content:space-between;gap:14px;padding:13px 14px;
  border:1px solid var(--line);border-radius:10px;background:var(--surface);
}
.account-main{display:flex;align-items:center;gap:11px;min-width:0}
.account-avatar{width:34px;height:34px;flex:0 0 auto;border-radius:10px;background:var(--blue-soft);color:var(--blue);display:grid;place-items:center;font-size:12px;font-weight:850}
.account-main strong{display:block;font-size:12px;color:var(--ink-strong);overflow-wrap:anywhere}
.account-main small{display:block;color:var(--muted);font-size:10px;margin-top:2px}
.account-perms{display:flex;gap:5px;flex-wrap:wrap;justify-content:flex-end}
.mini-tag{font-size:9px;color:var(--muted);background:var(--surface-soft);border:1px solid var(--line);border-radius:5px;padding:3px 6px}
.remove-btn{border:0;background:transparent;color:var(--red);font-size:11px;font-weight:700;padding:6px}
.build-panel{
  border:1px solid oklch(88% .055 158);background:var(--green-soft);border-radius:14px;
  padding:20px 22px;display:flex;align-items:center;justify-content:space-between;gap:20px;
}
.build-copy h2{margin:0 0 4px;color:oklch(39% .12 158);font-size:15px;letter-spacing:-.2px}
.build-copy p{margin:0;color:var(--muted);font-size:11px;max-width:570px}
.build-btn{white-space:nowrap}
.footer-note{text-align:center;color:var(--faint);font-size:10px;margin-top:25px}
@media(max-width:700px){
  .topbar{padding:0 16px;min-height:64px}.brand-name{font-size:16px}.user-block{display:none}
  .page{padding:26px 14px 45px}.page-top{margin-bottom:22px}
  .page-heading h1{font-size:26px}.panel{padding:20px 17px}
  .form-row{grid-template-columns:1fr}.cashier-grid{grid-template-columns:1fr}
  .form-bottom,.build-panel{align-items:stretch;flex-direction:column}
  .form-bottom .btn,.build-btn{width:100%}.account-item{align-items:flex-start;flex-direction:column}
  .account-perms{justify-content:flex-start}
}
@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{scroll-behavior:auto!important;transition:none!important;animation:none!important}
}
</style>
</head>
<body>
<header class="topbar">
  <a class="brand" href="{{ route('dashboard') }}" aria-label="UsahaKita">
    <span class="brand-mark">U</span><span class="brand-name">UsahaKita</span>
  </a>
  <div class="top-actions">
    <div class="user-block">
      <span class="avatar" aria-hidden="true">R</span>
      <div><div class="user-name">{{ auth()->user()->name }}</div><div class="user-caption">Pemilik toko</div></div>
    </div>
    <a class="btn btn-secondary" href="{{ route('dashboard') }}">Dashboard</a>
  </div>
</header>

<main class="page">
  <div class="page-top">
    <div class="breadcrumb"><strong>UsahaKita</strong> <span aria-hidden="true">/</span> Pengaturan akun kasir</div>
    <span class="count">KONFIGURASI TOKO</span>
  </div>

  <div class="step-track">
    <span>Langkah 2 / Akun kasir</span><span class="arrow">→</span><span>Langkah 3 / Build APK</span>
  </div>
  <header class="page-heading">
    <h1>Siapkan tim kasirmu.</h1>
    <p>Atur metode pembayaran dan buat akun kasir beserta hak aksesnya. Konfigurasi ini akan disiapkan sebagai bagian dari aplikasi POS milik tokomu.</p>
  </header>

  <div class="content">
    <section class="panel" aria-labelledby="store-config-title">
      <div class="panel-head">
        <div>
          <h2 id="store-config-title">Konfigurasi pembayaran & modal</h2>
          <p>Lengkapi pengaturan dasar yang akan digunakan oleh aplikasi kasir.</p>
        </div>
        <span class="panel-icon" aria-hidden="true">⌁</span>
      </div>
      <form id="storeSettingsForm" method="POST" action="{{ route('settings.store') }}">@csrf @method('PUT')
        <div class="field">
          <label for="qris">QRIS string statis</label>
          <textarea class="control" id="qris" name="qris_string" maxlength="2000" placeholder="Tempel string QRIS statis dari penyedia QRIS di sini...">{{ $store->qris_string }}</textarea>
          <span class="field-hint">Masukkan payload QRIS toko. Pastikan string sesuai dengan QRIS yang diterbitkan penyedia pembayaranmu.</span>
        </div>
        <div class="form-row">
          <div class="field">
            <label for="capital">Modal awal (rupiah)</label>
            <input class="control" id="capital" name="opening_cash" type="number" min="0" step="1" value="{{ $store->opening_cash }}" inputmode="numeric" required>
            <span class="field-hint">Digunakan sebagai nilai awal pencatatan kas.</span>
          </div>
          <div class="field">
            <label for="currency">Mata uang</label>
            <input class="control" id="currency" value="Rupiah (IDR)" readonly aria-readonly="true">
          </div>
        </div>
        <div class="panel-actions">
          <button class="btn btn-primary" type="submit">Simpan pengaturan toko <span aria-hidden="true">→</span></button>
        </div>
        <p class="inline-feedback" id="settingsFeedback" role="status" aria-live="polite"></p>
      </form>
    </section>

    <section class="panel" aria-labelledby="cashier-title">
      <div class="panel-head">
        <div>
          <h2 id="cashier-title">Tambah akun kasir</h2>
          <p>Buat akun untuk anggota tim yang akan menggunakan aplikasi POS.</p>
        </div>
        <span class="panel-icon" aria-hidden="true">＋</span>
      </div>
      <form id="cashierForm" method="POST" action="{{ route('cashiers.store') }}">@csrf
        <div class="cashier-grid">
          <div class="field">
            <label for="username">Username</label>
           <input class="control" id="username" name="username" type="text" placeholder="Contoh: kasir01" autocomplete="off" required>
          </div>
          <div class="field">
            <label for="password">Password</label>
           <input class="control" id="password" name="password" type="password" placeholder="Buat password akun" autocomplete="new-password" minlength="8" required>
          </div>
        </div>

        <div class="super-toggle">
          <input id="superCashier" name="is_super_cashier" value="1" type="checkbox">
          <label for="superCashier">Jadikan super kasir
            <small>Super kasir mendapatkan seluruh izin operasional di bawah ini.</small>
          </label>
        </div>

        <p class="permissions-title">Hak akses kasir</p>
        <div class="permission-list" id="permissionList">
           <label class="permission"><input type="checkbox" name="permissions[]" value="transaction.create" checked> Transaksi</label>
           <label class="permission"><input type="checkbox" name="permissions[]" value="receipt.print" checked> Cetak struk</label>
           <label class="permission"><input type="checkbox" name="permissions[]" value="report.view"> Laporan</label>
           <label class="permission"><input type="checkbox" name="permissions[]" value="report.cost"> Lihat HPP</label>
           <label class="permission"><input type="checkbox" name="permissions[]" value="catalog.manage"> Kelola katalog</label>
        </div>

        <div class="form-bottom">
          <span class="form-note">Akses menentukan fitur yang dapat digunakan masing-masing akun. Berikan izin sesuai tanggung jawab anggota tim.</span>
          <button class="btn btn-primary" type="submit">Tambah akun kasir <span aria-hidden="true">＋</span></button>
        </div>
        <p class="inline-feedback" id="cashierFeedback" role="status" aria-live="polite"></p>
      </form>
    </section>

    <section class="panel" aria-labelledby="saved-title">
      <div class="list-head">
        <h2 id="saved-title">Akun kasir tersimpan</h2>
        <span class="count" id="accountCount">0 AKUN</span>
      </div>
      <div id="accountList" class="account-list">
      @forelse($cashiers as $cashier)
        <article class="account-item"><div class="account-main"><span class="account-avatar">{{ strtoupper(substr($cashier->username,0,1)) }}</span><div><strong>{{ $cashier->username }}</strong><small>{{ $cashier->is_super_cashier ? 'Super kasir' : 'Kasir biasa' }} · {{ $cashier->is_active ? 'Aktif' : 'Nonaktif' }}</small></div></div><div class="account-perms">@foreach($cashier->permissions ?? [] as $permission)<span class="mini-tag">{{ $permission }}</span>@endforeach<form method="POST" action="{{ route('cashiers.destroy',$cashier) }}" onsubmit="return confirm('Hapus akun kasir?')">@csrf @method('DELETE')<button class="remove-btn" type="submit">Hapus</button></form></div></article>
      @empty
        <div class="empty-state" id="emptyState">
          <span class="empty-icon" aria-hidden="true">♙</span>
          <div><strong>Belum ada akun kasir</strong><span>Akun yang kamu tambahkan akan muncul di sini.</span></div>
        </div>
      @endforelse
      </div>
    </section>

    <section class="build-panel" aria-label="Lanjut ke build APK">
      <div class="build-copy">
        <h2>Pengaturan sudah siap?</h2>
        <p>Lanjutkan ke tahap berikutnya untuk menyiapkan snapshot konfigurasi toko dan memasukkan proses build APK ke antrean.</p>
      </div>
      <a class="btn btn-primary build-btn" href="{{ route('builds.index') }}" id="buildButton">Lanjut ke Build APK <span aria-hidden="true">→</span></a>
    </section>
  </div>
  <p class="footer-note">UsahaKita POS Builder · Konfigurasikan sekali, siapkan aplikasi kasir milik tokomu.</p>
</main>
</body>
</html>
