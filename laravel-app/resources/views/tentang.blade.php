@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
<section class="container section" style="padding-top:40px;">
  <div class="about-hero" style="display:grid;grid-template-columns:1.3fr 1fr;gap:32px;align-items:center;">
    <div class="about-hero__text">
      <p class="eyebrow">Profil Perusahaan · Sejak 2026</p>
      <h1 style="font-size:2.2rem;">Membangun Masa Depan<br>Ekosistem Otomotif yang Presisi.</h1>
      <p class="hero__sub hero__sub--dark" style="font-size:1rem;line-height:1.7;">OtoGap menghubungkan pemilik kendaraan dengan bengkel tepercaya lewat teknologi, transparansi harga, dan standar layanan yang konsisten di setiap kota.</p>
    </div>
    <div class="about-hero__stats" style="background:var(--navy-800);border-radius:18px;padding:32px;display:grid;grid-template-columns:repeat(2,1fr);gap:24px;color:#fff;">
      <div class="stat"><strong style="color:#fff;font-size:1.6rem;">{{ \App\Models\Workshop::where('is_verified', true)->count() }}+</strong><span>Bengkel Terverifikasi</span></div>
      <div class="stat"><strong style="color:#fff;font-size:1.6rem;">{{ \App\Models\User::where('role', 'customer')->count() }}+</strong><span>Pengguna Aktif</span></div>
      @php
      $avgRating = \App\Models\Review::avg('rating');
      $ratingDisplay = $avgRating ? round($avgRating, 1) . '/5' : 'Belum ada rating';
      @endphp
      <div class="stat"><strong style="color:#fff;font-size:1.6rem;">{{ $ratingDisplay }}</strong><span>Rating Layanan</span></div>
      <div class="stat"><strong style="color:#fff;font-size:1.6rem;">{{ \App\Models\City::count() }}</strong><span>Kota Tersedia</span></div>
    </div>
  </div>
</section>

<section class="container section">
  <div class="section__head">
    <p class="eyebrow">Visi & Misi Kami</p>
    <p class="section__desc">Komitmen jangka panjang yang menuntun setiap keputusan kami.</p>
  </div>
  <div class="visimisi" style="display:grid;grid-template-columns:1fr 1fr;gap:0;border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);">
    <div class="visimisi__visi" style="background:var(--navy-800);color:#fff;padding:32px;display:flex;flex-direction:column;justify-content:center;min-height:280px;">
      <span class="badge" style="background:var(--blue-600);color:#fff;display:inline-block;margin-bottom:12px;">Visi Kami</span>
      <h3 style="color:#fff;font-size:1.2rem;margin-bottom:12px;">Menjadi Standar Global untuk Transparansi Layanan Otomotif.</h3>
      <p style="font-size:0.9rem;color:#aab3d8;">Kami percaya setiap pemilik kendaraan berhak atas informasi harga dan kualitas servis yang jelas, tanpa tebak-tebakan.</p>
    </div>
    <div class="visimisi__misi" style="background:var(--navy-900);color:#fff;padding:32px;display:flex;flex-direction:column;justify-content:center;">
      <span style="font-size:1.4rem;margin-bottom:12px;">🎯</span>
      <h3 style="color:#fff;margin-bottom:16px;">Misi Kami</h3>
      <ul style="display:flex;flex-direction:column;gap:12px;list-style:none;">
        <li style="font-size:0.9rem;color:#cfd5f5;padding-left:18px;position:relative;line-height:1.5;"><span style="position:absolute;left:0;color:var(--blue-600);font-weight:700;">›</span> Menghadirkan akses bengkel tepercaya di seluruh kota besar Indonesia.</li>
        <li style="font-size:0.9rem;color:#cfd5f5;padding-left:18px;position:relative;line-height:1.5;"><span style="position:absolute;left:0;color:var(--blue-600);font-weight:700;">›</span> Mengembangkan sistem rating yang jujur berbasis pengalaman nyata.</li>
        <li style="font-size:0.9rem;color:#cfd5f5;padding-left:18px;position:relative;line-height:1.5;"><span style="position:absolute;left:0;color:var(--blue-600);font-weight:700;">›</span> Mendorong digitalisasi proses booking dan pembayaran servis kendaraan.</li>
      </ul>
    </div>
  </div>
</section>

<section class="container section">
  <div class="section__head">
    <p class="eyebrow">Nilai Inti Kami</p>
  </div>
  <div class="value-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
    <div class="value-card" style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:26px;">
      <span style="width:46px;height:46px;border-radius:10px;background:#eaf0ff;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:14px;">⚙️</span>
      <h4 style="margin-bottom:8px;">Teknologi Terdepan</h4>
      <p style="color:var(--muted);font-size:0.88rem;line-height:1.55;">Sistem pencocokan lokasi dan jadwal yang akurat, dibangun untuk kecepatan dan keandalan.</p>
    </div>
    <div class="value-card" style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:26px;">
      <span style="width:46px;height:46px;border-radius:10px;background:#eaf0ff;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:14px;">🛡️</span>
      <h4 style="margin-bottom:8px;">Integritas Tanpa Henti</h4>
      <p style="color:var(--muted);font-size:0.88rem;line-height:1.55;">Setiap mitra bengkel diverifikasi ulang secara berkala untuk menjaga standar layanan.</p>
    </div>
    <div class="value-card" style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:26px;">
      <span style="width:46px;height:46px;border-radius:10px;background:#eaf0ff;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:14px;">🤝</span>
      <h4 style="margin-bottom:8px;">Berpusat pada Pelanggan</h4>
      <p style="color:var(--muted);font-size:0.88rem;line-height:1.55;">Dukungan responsif dan kebijakan harga yang adil bagi pengguna maupun mitra bengkel.</p>
    </div>
  </div>
</section>
@endsection