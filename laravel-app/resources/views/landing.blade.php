<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OtoGap — Temukan Bengkel Terbaik di Dekat Lokasimu</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<header class="navbar">
  <div class="container navbar__inner">
    <a href="{{ route('home') }}" class="brand" style="display:flex;align-items:center;">
      <img src="{{ asset('logo.png') }}" alt="OtoGap Logo" style="height:40px;width:auto;">
    </a>
    <nav class="navlinks" id="navlinks">
      <a href="#" data-nav="beranda" class="navlink is-active">Beranda</a>
      <a href="#" data-nav="bengkel" class="navlink">Bengkel</a>
      <a href="#" data-nav="layanan" class="navlink">Layanan</a>
      <a href="#" data-nav="tentang" class="navlink">Tentang Kami</a>
    </nav>
    <div class="navbar__actions">
      <a href="#" class="link-muted">Masuk</a>
      <a href="#" class="btn btn--primary btn--sm">Daftar</a>
    </div>
    <button class="navtoggle" id="navtoggle" aria-label="Buka menu">☰</button>
  </div>
</header>

<main id="page-beranda" class="page is-active">
  <section class="hero">
    <div class="hero__bg" aria-hidden="true"><span class="hero__eye"></span></div>
    <div class="container hero__inner">
      <p class="eyebrow eyebrow--light">Bengkel Mitra · Terverifikasi</p>
      <h1>Temukan Bengkel Terbaik<br>di Dekat Lokasimu</h1>
      <p class="hero__sub">Bandingkan rating, harga, dan jadwal puluhan bengkel mitra tepercaya — booking servis mobil atau motormu hanya dalam hitungan menit.</p>
      <form class="searchbar" id="searchForm">
        <div class="searchbar__field">
          <span class="searchbar__icon">📍</span>
          <input type="text" id="searchLokasi" placeholder="Cari berdasarkan kota / kecamatan">
        </div>
        <div class="searchbar__divider"></div>
        <div class="searchbar__field">
          <span class="searchbar__icon">🔧</span>
          <input type="text" id="searchLayanan" placeholder="Jenis layanan, contoh: ganti oli">
        </div>
        <button type="submit" class="btn btn--primary searchbar__btn">Cari Bengkel</button>
      </form>
    </div>
  </section>

  <section class="container section">
    <div class="section__head">
      <p class="eyebrow">Kategori Populer</p>
    </div>
    <div class="category-grid" id="categoryGrid"></div>
  </section>

  <section class="container section">
    <div class="section__head section__head--split">
      <p class="eyebrow">Bengkel Direkomendasikan</p>
      <a href="#" class="link-arrow" data-nav="bengkel">Lihat semua bengkel →</a>
    </div>
    <div class="card-list" id="bengkelListBeranda"></div>
  </section>

  <footer class="footer">
    <div class="container footer__grid">
      <div class="footer__brand">
        <div class="brand brand--footer">OG <span>OtoGap</span></div>
        <p>Platform pencarian dan booking bengkel otomotif tepercaya di seluruh Indonesia.</p>
        <div class="footer__social">
          <span>📘</span><span>📸</span><span>🐦</span>
        </div>
      </div>
      <div class="footer__col">
        <h4>Perusahaan</h4>
        <a href="#">Tentang Kami</a>
        <a href="#">Karier</a>
        <a href="#">Hubungi Kami</a>
        <a href="#">Press</a>
      </div>
      <div class="footer__col">
        <h4>Dukungan</h4>
        <a href="#">Pusat Bantuan</a>
        <a href="#">FAQ</a>
        <a href="#">Syarat &amp; Ketentuan</a>
        <a href="#">Kebijakan Privasi</a>
      </div>
      <div class="footer__col footer__col--newsletter">
        <h4>Newsletter</h4>
        <p>Dapatkan update promo &amp; bengkel baru tiap minggu.</p>
        <form class="newsletter">
          <input type="email" placeholder="Alamat email">
          <button type="submit">➤</button>
        </form>
      </div>
    </div>
    <div class="container footer__bottom">
      <span>© 2026 OtoGap. Seluruh hak cipta dilindungi.</span>
    </div>
  </footer>
</main>

<main id="page-bengkel" class="page">
  <section class="hero hero--compact">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container">
      <p class="eyebrow eyebrow--light">Cari &amp; Bandingkan</p>
      <h1>Daftar Bengkel di Sekitarmu</h1>
      <p class="hero__sub">Gunakan filter di samping untuk menemukan bengkel yang paling sesuai kebutuhanmu.</p>
      <form class="searchbar searchbar--small" id="searchFormListing">
        <div class="searchbar__field">
          <span class="searchbar__icon">📍</span>
          <input type="text" id="listingLokasi" placeholder="Cari lokasi atau nama bengkel">
        </div>
        <div class="searchbar__divider"></div>
        <div class="searchbar__field">
          <span class="searchbar__icon">🔧</span>
          <input type="text" id="listingLayanan" placeholder="Layanan yang dibutuhkan">
        </div>
        <button type="submit" class="btn btn--primary searchbar__btn">Cari</button>
      </form>
    </div>
  </section>

  <section class="container section listing">
    <aside class="filterbox">
      <h3>Filter</h3>
      <div class="filtergroup">
        <label>Rentang Harga</label>
        <div class="pricefields">
          <input type="number" placeholder="Min" id="filterMin">
          <span>—</span>
          <input type="number" placeholder="Maks" id="filterMax">
        </div>
      </div>
      <div class="filtergroup">
        <label>Jenis Kendaraan</label>
        <div class="checklist">
          <label><input type="checkbox" checked data-filter="mobil"> Mobil</label>
          <label><input type="checkbox" checked data-filter="motor"> Motor</label>
          <label><input type="checkbox" checked data-filter="khusus"> Layanan Khusus</label>
        </div>
      </div>
      <div class="filtergroup">
        <label>Rating Minimal</label>
        <div class="chip-group" id="ratingChips">
          <button type="button" class="chip" data-rating="4.5">4.5+</button>
          <button type="button" class="chip" data-rating="4.0">4.0+</button>
          <button type="button" class="chip" data-rating="3.0">Semua</button>
        </div>
      </div>
      <button class="btn btn--outline btn--full" id="resetFilter">Reset Filter</button>
    </aside>

    <div class="listing__results">
      <div class="listing__head">
        <p id="resultCount">Menampilkan 6 bengkel terdekat</p>
        <select id="sortSelect">
          <option value="rekomendasi">Rekomendasi</option>
          <option value="rating">Rating Tertinggi</option>
          <option value="harga">Harga Terendah</option>
        </select>
      </div>
      <div class="card-list" id="bengkelListFull"></div>
      <div class="pagination" id="pagination"></div>
    </div>
  </section>
</main>

<main id="page-tentang" class="page">
  <section class="about-hero container">
    <div class="about-hero__text">
      <p class="eyebrow">Profil Perusahaan · Sejak 2021</p>
      <h1>Membangun Masa Depan<br>Ekosistem Otomotif yang Presisi.</h1>
      <p class="hero__sub hero__sub--dark">OtoGap menghubungkan pemilik kendaraan dengan bengkel tepercaya lewat teknologi, transparansi harga, dan standar layanan yang konsisten di setiap kota.</p>
      <div class="about-hero__cta">
        <a href="#" class="btn btn--primary">Hubungi Kami</a>
        <a href="#" class="btn btn--outline-dark">Lihat Layanan</a>
      </div>
    </div>
    <div class="about-hero__stats">
      <div class="stat"><strong>500+</strong><span>Bengkel Mitra</span></div>
      <div class="stat"><strong>25k+</strong><span>Pengguna Aktif</span></div>
      <div class="stat"><strong>4.9/5</strong><span>Rating Layanan</span></div>
      <div class="stat"><strong>15</strong><span>Kota Tersedia</span></div>
    </div>
  </section>

  <section class="container section">
    <div class="section__head">
      <p class="eyebrow">Visi &amp; Misi Kami</p>
      <p class="section__desc">Komitmen jangka panjang yang menuntun setiap keputusan kami.</p>
    </div>
    <div class="visimisi">
      <div class="visimisi__visi">
        <span class="badge">Visi Kami</span>
        <h3>Menjadi Standar Global untuk Transparansi Layanan Otomotif.</h3>
        <p>Kami percaya setiap pemilik kendaraan berhak atas informasi harga dan kualitas servis yang jelas, tanpa tebak-tebakan.</p>
      </div>
      <div class="visimisi__misi">
        <span class="misi-icon">🎯</span>
        <h3>Misi Kami</h3>
        <ul>
          <li>Menghadirkan akses bengkel tepercaya di seluruh kota besar Indonesia.</li>
          <li>Mengembangkan sistem rating yang jujur berbasis pengalaman nyata.</li>
          <li>Mendorong digitalisasi proses booking dan pembayaran servis kendaraan.</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="container section">
    <div class="section__head">
      <p class="eyebrow">Nilai Inti Kami</p>
      <p class="section__desc">Tiga prinsip yang kami jaga dalam setiap kemitraan dan layanan.</p>
    </div>
    <div class="value-grid">
      <div class="value-card">
        <span class="value-icon">⚙️</span>
        <h4>Teknologi Terdepan</h4>
        <p>Sistem pencocokan lokasi dan jadwal yang akurat, dibangun untuk kecepatan dan keandalan.</p>
      </div>
      <div class="value-card">
        <span class="value-icon">🛡️</span>
        <h4>Integritas Tanpa Henti</h4>
        <p>Setiap mitra bengkel diverifikasi ulang secara berkala untuk menjaga standar layanan.</p>
      </div>
      <div class="value-card">
        <span class="value-icon">🤝</span>
        <h4>Berpusat pada Pelanggan</h4>
        <p>Dukungan responsif dan kebijakan harga yang adil bagi pengguna maupun mitra bengkel.</p>
      </div>
    </div>
  </section>

  <section class="container section">
    <div class="section__head section__head--split">
      <p class="eyebrow">Ekosistem Kami</p>
      <a href="#" class="link-arrow">Lihat semua mitra →</a>
    </div>
    <div class="ekosistem">
      <button class="ekosistem__item">Asuransi</button>
      <button class="ekosistem__item">Bengkel Resmi</button>
      <button class="ekosistem__item">Profesional</button>
      <button class="ekosistem__item">Salvage</button>
      <button class="ekosistem__item">Edukasi</button>
    </div>
  </section>

  <footer class="footer">
    <div class="container footer__grid">
      <div class="footer__brand">
        <div class="brand brand--footer">OG <span>OtoGap</span></div>
        <p>Membangun ekosistem otomotif yang presisi, transparan, dan tepercaya.</p>
        <div class="footer__social"><span>📘</span><span>📸</span><span>🐦</span></div>
      </div>
      <div class="footer__col">
        <h4>Perusahaan</h4>
        <a href="#">Tentang Kami</a>
        <a href="#">Karier</a>
        <a href="#">Hubungi Kami</a>
      </div>
      <div class="footer__col">
        <h4>Dukungan</h4>
        <a href="#">Pusat Bantuan</a>
        <a href="#">Syarat Layanan</a>
        <a href="#">Kebijakan Privasi</a>
      </div>
      <div class="footer__col footer__col--newsletter">
        <h4>Newsletter</h4>
        <p>Update mitra baru &amp; promo tiap minggu.</p>
        <form class="newsletter">
          <input type="email" placeholder="Alamat email">
          <button type="submit">➤</button>
        </form>
      </div>
    </div>
    <div class="container footer__bottom">
      <span>© 2026 OtoGap. Seluruh hak cipta dilindungi.</span>
    </div>
  </footer>
</main>

<main id="page-layanan" class="page">
  <section class="container section layanan-empty">
    <p class="eyebrow">Layanan</p>
    <h1>Segera Hadir</h1>
    <p class="hero__sub hero__sub--dark">Halaman daftar layanan lengkap (ganti oli, servis berkala, body repair, dll) sedang kami siapkan.</p>
    <a href="#" class="btn btn--primary" data-nav="bengkel">Cari Bengkel Sekarang</a>
  </section>
</main>

<script src="{{ asset('script.js') }}"></script>
</body>
</html>
