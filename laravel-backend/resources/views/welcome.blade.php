<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UsahaKita POSvaaa Builder</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap">
    <style>
        body { font-family: 'DM Sans', sans-serif; background: #f4f6f8; margin: 0; display: flex; align-items: center; justify-content: center; height: 100vh; color: #111; }
        .card { background: #fff; padding: 40px; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.06); text-align: center; max-width: 400px; width: 100%; }
        h1 { font-size: 24px; margin-bottom: 8px; color: #1943eb; }
        p { color: #666; font-size: 14px; margin-bottom: 24px; }
        .btn-google { display: flex; align-items: center; justify-content: center; gap: 10px; background: #fff; border: 1px solid #ddd; color: #333; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 500; transition: background 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.02); width: 100%; box-sizing: border-box;}
        .btn-google:hover { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="card">
        <h1>UsahaKita POSvaaa</h1>
        <p>Platform Pembuat APK Kasir UMKM Mandiri</p>
        <a href="{{ route('auth.google') }}" class="btn-google">
            <svg width="18" height="18" viewBox="0 0 18 18"><path fill="#4285F4" d="M17.64 9.2c0-.63-.06-1.25-.16-1.84H9v3.49h4.84c-.21 1.12-.86 2.07-1.82 2.71v2.26h2.94c1.72-1.58 2.72-3.9 2.72-6.62z"/><path fill="#34A853" d="M9 18c2.43 0 4.47-.8 5.96-2.18l-2.94-2.26c-.81.54-1.85.86-3.02.86-2.34 0-4.33-1.58-5.04-3.71H.95v2.33C2.43 15.98 5.48 18 9 18z"/><path fill="#FBBC05" d="M3.96 10.81c-.18-.54-.28-1.12-.28-1.71s.1-1.17.28-1.71V5.06H.95C.35 6.25 0 7.6 0 9s.35 2.75.95 3.94l3.01-2.13z"/><path fill="#EA4335" d="M9 3.58c1.32 0 2.5.45 3.44 1.35l2.58-2.59C13.47.89 11.43 0 9 0 5.48 0 2.43 2.02.95 5.06l3.01 2.33C4.67 5.16 6.66 3.58 9 3.58z"/></svg>
            Masuk dengan Google
        </a>
    </div>
</body>
</html>
