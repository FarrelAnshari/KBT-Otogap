<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>500 — Gangguan Server | OtoGap</title>
  <style>
    :root { --bg:#F6F5F2; --card:#FFFFFF; --ink:#16181D; --muted:#5A6070; --accent:#D94E1F; --border:#E4E1DA; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--ink); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
    .err-card { max-width: 480px; width: 100%; background: var(--card); border: 1px solid var(--border); border-radius: 18px; padding: 36px 28px; text-align: center; box-shadow: 0 12px 30px rgba(22, 24, 29, 0.06); }
    .err-code { display: inline-block; padding: 6px 14px; border-radius: 999px; background: rgba(217, 78, 31, 0.12); color: var(--accent); font-weight: 700; font-size: 0.86rem; letter-spacing: 0.04em; margin-bottom: 14px; font-variant-numeric: tabular-nums; }
    h1 { font-size: 1.5rem; margin-bottom: 10px; line-height: 1.25; }
    p { color: var(--muted); font-size: 0.94rem; line-height: 1.6; margin-bottom: 24px; }
    .actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
    .btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border-radius: 10px; font-size: 0.9rem; font-weight: 600; text-decoration: none; border: 1px solid var(--border); color: var(--ink); background: var(--card); }
    .btn--primary { background: var(--accent); border-color: var(--accent); color: #FFFFFF; }
  </style>
</head>
<body>
  <main class="err-card">
    <span class="err-code">ERROR 500</span>
    <h1>Terjadi Gangguan Sementara</h1>
    <p>Sistem sedang mengalami kendala saat memproses permintaan Anda. Silakan coba muat ulang beberapa saat lagi.</p>
    <div class="actions">
      <a href="/" class="btn btn--primary">Kembali ke Beranda</a>
      <button type="button" onclick="window.location.reload()" class="btn" style="cursor:pointer;">Muat Ulang</button>
    </div>
  </main>
</body>
</html>
