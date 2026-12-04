@extends('layouts.app')
@section('title', 'Tentang Kami')

@php
$verifiedCount = \App\Models\Workshop::where('is_verified', true)->count();
$customerCount = \App\Models\User::where('role', 'customer')->count();
$avgRating = \App\Models\Review::avg('rating');
$ratingDisplay = $avgRating ? number_format($avgRating, 1) . '/5' : 'Belum ada';
$cityCount = \App\Models\City::count();
@endphp

@section('content')
<section class="page-header">
  <div class="container">
    <div class="page-header__kicker">
      <i data-lucide="building-2" class="icon-sm"></i>
      <span>Profil Platform · Sejak 2026</span>
    </div>
    <h1>Membangun standar transparansi untuk servis otomotif.</h1>
    <p>OtoGap menghubungkan pemilik kendaraan dengan bengkel mitra terverifikasi melalui pencarian peta akurat, daftar harga terbuka, dan penjadwalan terstruktur.</p>
  </div>
</section>

<section class="container section">
  <div class="about-hero">
    <div>
      <span class="section__label">Latar Belakang</span>
      <h2 class="section__title" style="margin-bottom:12px;">Servis kendaraan seharusnya jelas sejak sebelum Anda berangkat.</h2>
      <p style="color:var(--ink-secondary);line-height:1.7;margin-bottom:20px;">Banyak pemilik mobil dan motor kesulitan memperkirakan biaya, memastikan jam buka aktual, serta menemukan bengkel tepercaya di sekitar lokasi mereka. OtoGap hadir agar perbandingan jarak, ulasan terverifikasi, dan booking jadwal bisa dilakukan dalam satu alur yang rapi.</p>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="{{ route('workshops.index') }}" class="btn btn--primary">
          <i data-lucide="map-pin" class="icon-sm"></i>
          <span>Jelajahi Bengkel</span>
        </a>
        <a href="{{ route('layanan') }}" class="btn btn--outline">Lihat Kategori Layanan</a>
      </div>
    </div>

    <div class="about-stats">
      <div class="about-stat">
        <strong class="tabular-nums">{{ $verifiedCount }}+</strong>
        <span>Bengkel Terverifikasi</span>
      </div>
      <div class="about-stat">
        <strong class="tabular-nums">{{ $customerCount }}+</strong>
        <span>Pelanggan Terdaftar</span>
      </div>
      <div class="about-stat">
        <strong class="tabular-nums">{{ $ratingDisplay }}</strong>
        <span>Rata-rata Ulasan</span>
      </div>
      <div class="about-stat">
        <strong class="tabular-nums">{{ $cityCount }}</strong>
        <span>Kota Tersedia</span>
      </div>
    </div>
  </div>
</section>

<section class="container section" style="padding-top:0;">
  <div class="visimisi">
    <div class="visimisi__visi">
      <span class="pill" style="background:rgba(255,255,255,0.12);color:#FDBA8C;margin-bottom:14px;">Visi Kami</span>
      <h3 style="color:#FFFFFF;font-size:1.35rem;margin-bottom:12px;">Menjadi standar kepercayaan dan transparansi layanan bengkel otomotif.</h3>
      <p style="color:#B4B8C4;font-size:0.94rem;line-height:1.65;">Setiap pemilik kendaraan berhak mendapatkan estimasi biaya yang jujur, kepastian jadwal, dan riwayat servis yang terdokumentasi dengan baik.</p>
    </div>
    <div class="visimisi__misi">
      <span class="pill pill--distance" style="margin-bottom:14px;">Misi Kami</span>
      <h3 style="font-size:1.25rem;margin-bottom:14px;">Langkah nyata di ekosistem bengkel</h3>
      <ul>
        <li>
          <i data-lucide="check-circle-2" class="icon-sm" style="color:var(--accent);margin-top:3px;"></i>
          <span>Menghadirkan pemetaan bengkel yang akurat beserta jarak dan jam operasional nyata di berbagai kota.</span>
        </li>
        <li>
          <i data-lucide="check-circle-2" class="icon-sm" style="color:var(--accent);margin-top:3px;"></i>
          <span>Menyediakan ulasan berbasis transaksi nyata agar kualitas pengerjaan tetap terjaga.</span>
        </li>
        <li>
          <i data-lucide="check-circle-2" class="icon-sm" style="color:var(--accent);margin-top:3px;"></i>
          <span>Membantu bengkel lokal mengelola antrean booking, katalog layanan, dan titik lokasi secara digital.</span>
        </li>
      </ul>
    </div>
  </div>
</section>

<section class="container section" style="padding-top:0;">
  <div class="section__head">
    <span class="section__label">Nilai Inti</span>
    <h2 class="section__title">Prinsip yang kami pegang</h2>
  </div>
  <div class="grid-3">
    <div class="value-card">
      <div class="value-card__icon"><i data-lucide="compass" class="icon-lg"></i></div>
      <h3>Akurasi Lokasi</h3>
      <p>Koordinat bengkel dipetakan langsung sehingga pencocokan jarak dan navigasi berjalan presisi.</p>
    </div>
    <div class="value-card">
      <div class="value-card__icon"><i data-lucide="shield-check" class="icon-lg"></i></div>
      <h3>Integritas Mitra</h3>
      <p>Verifikasi bengkel dilakukan berkala untuk memastikan standar pelayanan dan transparansi harga.</p>
    </div>
    <div class="value-card">
      <div class="value-card__icon"><i data-lucide="users" class="icon-lg"></i></div>
      <h3>Berpusat pada Pengguna</h3>
      <p>Alur booking dibuat singkat dan jelas baik untuk pemilik kendaraan maupun pengelola bengkel.</p>
    </div>
  </div>
</section>
@endsection
