<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>UsahaKita — Setup Toko</title>
<style>
:root{
  --blue:#2449e8;--blue-dark:#1837c5;--ink:#17243a;--muted:#758197;
  --line:#e6eaf1;--bg:#f5f7fb;--white:#fff;--soft:#edf1ff;
  --shadow:0 12px 35px rgba(25,42,75,.055);
}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:14px/1.55 Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;-webkit-font-smoothing:antialiased}
button,input,textarea{font:inherit}
.topbar{height:72px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 max(28px,calc((100vw - 1390px)/2))}
.brand{display:flex;align-items:center;gap:11px;font-size:18px;font-weight:850;letter-spacing:-.6px;color:var(--ink);text-decoration:none}
.brand-mark{width:35px;height:35px;border-radius:10px;background:var(--blue);color:#fff;display:grid;place-items:center;font-weight:900;font-size:18px}
.account{display:flex;align-items:center;gap:11px}
.avatar{width:34px;height:34px;border-radius:50%;background:#e9edff;color:var(--blue);display:grid;place-items:center;font-weight:850}
.account-name{font-size:12px;font-weight:750}
.account-label{font-size:10px;color:var(--muted)}
.logout{background:#fff;border:1px solid var(--line);border-radius:8px;padding:8px 13px;color:#5f6b7f;font-size:11px}
.page{max-width:1120px;margin:0 auto;padding:45px 28px 65px}
.intro{text-align:center;max-width:660px;margin:0 auto 29px}
.kicker{display:inline-flex;align-items:center;gap:7px;background:var(--soft);color:var(--blue);padding:6px 10px;border-radius:7px;font-size:10px;font-weight:850;letter-spacing:1px;text-transform:uppercase}
.intro h1{font-size:32px;line-height:1.18;letter-spacing:-1.15px;margin:15px 0 9px}
.intro p{font-size:13px;color:var(--muted);margin:0}
.progress{display:flex;align-items:center;justify-content:center;gap:9px;margin-top:20px}
.progress-line{width:48px;height:2px;background:#dce3f3}
.progress-step{display:flex;align-items:center;gap:7px;color:#8c97a8;font-size:10px;font-weight:700}
.progress-step.active{color:var(--blue)}
.step-number{width:23px;height:23px;border-radius:50%;display:grid;place-items:center;background:#e9edf4;color:#78859a;font-size:10px}
.progress-step.active .step-number{background:var(--blue);color:#fff}
.card{max-width:790px;margin:0 auto;background:#fff;border:1px solid var(--line);border-radius:17px;padding:30px 32px;box-shadow:var(--shadow)}
.card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding-bottom:21px;border-bottom:1px solid #f0f2f6;margin-bottom:22px}
.card-head h2{font-size:18px;letter-spacing:-.45px;margin:0 0 5px}
.card-head p{font-size:11px;color:var(--muted);margin:0}
.plan{background:#edf1ff;color:var(--blue);padding:6px 10px;border-radius:7px;font-size:10px;font-weight:750;white-space:nowrap}
.section-label{font-size:10px;text-transform:uppercase;letter-spacing:1px;font-weight:850;color:#8793a5;margin:0 0 14px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 15px}
.field{display:flex;flex-direction:column;gap:6px;margin-bottom:16px}
.field label{font-size:11px;font-weight:750;color:#4d5b70}
.required{color:#d34b58}
.field input,.field textarea{width:100%;border:1px solid #dce2eb;border-radius:8px;background:#fff;color:var(--ink);outline:none;padding:0 12px;height:43px;font-size:12px;transition:border .15s,box-shadow .15s}
.field textarea{height:76px;padding:10px 12px;resize:vertical}
.field input:focus,.field textarea:focus{border-color:#8ba0ff;box-shadow:0 0 0 3px rgba(36,73,232,.09)}
.field input::placeholder,.field textarea::placeholder{color:#aab3c0}
.full{grid-column:1/-1}
.hint{font-size:10px;color:#9aa4b3;margin-top:-2px}
.divider{height:1px;background:#f0f2f6;margin:7px 0 21px}
.form-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-top:6px}
.privacy{display:flex;align-items:flex-start;gap:8px;color:#8a95a6;font-size:10px;max-width:390px}
.privacy-mark{width:19px;height:19px;flex:0 0 auto;border-radius:6px;background:#edf8f2;color:#258557;display:grid;place-items:center;font-size:11px}
.actions{display:flex;align-items:center;gap:9px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:9px;padding:11px 16px;font-size:12px;font-weight:750;text-decoration:none;cursor:pointer}
.btn-primary{background:var(--blue);color:#fff}
.btn-primary:hover{background:var(--blue-dark)}
.btn-outline{background:#fff;border:1px solid var(--line);color:#647187}
.bottom-note{text-align:center;color:#9aa4b3;font-size:10px;margin-top:19px}
@media(max-width:650px){
 .topbar{height:64px;padding:0 15px}.account-name{display:none}.page{padding:30px 14px 45px}
 .intro h1{font-size:27px}.card{padding:22px 17px}.card-head{flex-direction:column}
 .form-grid{grid-template-columns:1fr}.full{grid-column:auto}
 .form-footer{align-items:stretch;flex-direction:column}.actions{width:100%}.actions .btn{flex:1}
 .progress-line{width:22px}
}
</style>
<link rel="icon" type="image/svg+xml" href="{{ asset('usahakita-mark.svg') }}">
</head>
<body>
<header class="topbar">
  <a class="brand" href="#"><span class="brand-mark">U</span><span>UsahaKita</span></a>
  <div class="account">
    <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
    <div><div class="account-name">{{ $user->name }}</div><div class="account-label">Akun Google terhubung</div></div>
    <form action="{{ route('logout') }}" method="POST">@csrf<button class="logout" type="submit">Keluar</button></form>
  </div>
</header>

<main class="page">
  <section class="intro">
    <span class="kicker">✦ &nbsp; Selamat datang di UsahaKita</span>
    <h1>Kenalan dulu dengan tokomu.</h1>
    <p>Lengkapi identitas toko agar nama dan informasi usahamu tampil pada aplikasi kasir serta struk transaksi.</p>
    <div class="progress" aria-label="Tahap konfigurasi">
      <div class="progress-step active"><span class="step-number">1</span> Identitas toko</div>
      <span class="progress-line"></span>
      <div class="progress-step"><span class="step-number">2</span> Dashboard</div>
      <span class="progress-line"></span>
      <div class="progress-step"><span class="step-number">3</span> Katalog produk</div>
    </div>
  </section>

  <section class="card">
    <div class="card-head">
      <div>
        <h2>Buat toko pertamamu</h2>
        <p>Informasi ini bisa kamu sesuaikan kembali melalui pengaturan toko.</p>
      </div>
      <span class="plan">PAKET · USER</span>
    </div>

    <form action="{{ route('stores.store') }}" method="POST">@csrf
      <p class="section-label">Informasi toko</p>
      <div class="form-grid">
        <div class="field full">
          <label for="storeName">Nama toko <span class="required">*</span></label>
          <input id="storeName" name="name" type="text" placeholder="Contoh: Kedai Kopi Senja" required>
        </div>
        <div class="field full">
          <label for="address">Alamat toko</label>
          <textarea id="address" name="address" placeholder="Nama jalan, nomor, kelurahan, kecamatan, kota..."></textarea>
          <span class="hint">Alamat akan ditampilkan pada bagian informasi struk.</span>
        </div>
        <div class="field">
          <label for="phone">Nomor telepon</label>
          <input id="phone" name="phone" type="tel" placeholder="Contoh: 081234567890">
        </div>
        <div class="field">
          <label for="email">Email toko <span style="font-weight:500;color:#9aa4b3">(opsional)</span></label>
          <input id="email" type="email" value="{{ $user->email }}" readonly>
        </div>
        <div class="field full">
          <label for="receiptNote">Catatan kaki struk</label>
          <input id="receiptNote" name="receipt_footer" type="text" value="Terima kasih telah berbelanja" placeholder="Pesan singkat untuk pelanggan">
          <span class="hint">Contoh: Terima kasih telah berbelanja. Sampai jumpa kembali!</span>
        </div>
      </div>

      <div class="divider"></div>
      <div class="form-footer">
        <div class="privacy"><span class="privacy-mark">✓</span><span>Informasi toko digunakan untuk konfigurasi aplikasi kasir dan identitas pada struk. Kamu dapat mengubahnya nanti.</span></div>
        <div class="actions">
          <button class="btn btn-outline" type="reset">Reset</button>
          <button class="btn btn-primary" type="submit">Simpan toko <span aria-hidden="true">→</span></button>
        </div>
      </div>
    </form>
  </section>
  <p class="bottom-note">© UsahaKita POS Builder · Satu langkah kecil untuk mengelola usaha lebih mudah.</p>
</main>
</body>
</html>
