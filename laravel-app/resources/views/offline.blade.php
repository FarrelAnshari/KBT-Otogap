<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sedang Offline — OtoGap</title>
  <style>
    :root { --bg:#F6F5F2; --card:#FFFFFF; --ink:#16181D; --muted:#5A6070; --accent:#D94E1F; --border:#E4E1DA; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--ink); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
    .off-card { max-width: 460px; width: 100%; background: var(--card); border: 1px solid var(--border); border-radius: 18px; padding: 36px 28px; text-align: center; box-shadow: 0 12px 30px rgba(22, 24, 29, 0.06); }
    .off-badge { display: inline-block; padding: 6px 14px; border-radius: 999px; background: rgba(217, 78, 31, 0.12); color: var(--accent); font-weight: 700; font-size: 0.84rem; margin-bottom: 14px; }
    h1 { font-size: 1.45rem; margin-bottom: 10px; line-height: 1.3; }
    p { color: var(--muted); font-size: 0.94rem; line-height: 1.6; margin-bottom: 24px; }
    .btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 20px; border-radius: 10px; font-size: 0.9rem; font-weight: 600; border: 0; background: var(--accent); color: #FFFFFF; cursor: pointer; text-decoration: none; }
  </style>
</head>
<body>
  <main class="off-card">
    <span class="off-badge">KONEKSI TERPUTUS</span>
    <h1>Anda Sedang Offline</h1>
    <p>Periksa kembali koneksi internet Anda untuk memuat peta bengkel, jadwal slot terbaru, dan status booking OtoGap.</p>
    <button type="button" class="btn" onclick="window.location.reload()">Coba Muat Ulang</button>
  </main>
</body>
</html>
