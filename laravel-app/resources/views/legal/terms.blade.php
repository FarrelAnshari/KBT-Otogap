@extends('layouts.app')
@section('title', 'Syarat & Ketentuan')

@section('content')
<section class="page-head">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span>/</span>
      <span>Syarat &amp; Ketentuan</span>
    </nav>
    <h1 style="margin-top:8px;">Syarat &amp; Ketentuan Layanan</h1>
    <p class="subtitle">Ketentuan penggunaan platform pencarian, perbandingan, dan booking bengkel OtoGap.</p>
  </div>
</section>

<section class="section" style="padding-top:24px;">
  <div class="container" style="max-width:820px;">
    <div class="card" style="padding:28px;display:flex;flex-direction:column;gap:20px;line-height:1.7;">
      <div>
        <h2 style="font-size:1.15rem;margin-bottom:6px;">1. Peran Platform OtoGap</h2>
        <p style="color:var(--ink-secondary);">OtoGap mempertemukan pemilik kendaraan dengan bengkel mitra terverifikasi maupun umum di seluruh Indonesia melalui katalog tarif transparan dan pemesanan slot waktu servis secara online.</p>
      </div>
      <div>
        <h2 style="font-size:1.15rem;margin-bottom:6px;">2. Pemesanan, Reschedule &amp; Pembatalan</h2>
        <p style="color:var(--ink-secondary);">Pesanan dengan status <strong>Menunggu</strong> dapat diubah jadwal atau dibatalkan langsung oleh pelanggan sebelum dikonfirmasi oleh bengkel. Estimasi biaya tambahan di luar paket layanan yang dipilih wajib disetujui pelanggan di bengkel.</p>
      </div>
      <div>
        <h2 style="font-size:1.15rem;margin-bottom:6px;">3. Kode Promo &amp; Invoice</h2>
        <p style="color:var(--ink-secondary);">Promo hanya berlaku sesuai syarat minimal transaksi, masa aktif, atau ketentuan pengguna baru yang tertera pada sistem saat checkout dilakukan.</p>
      </div>
      <div>
        <h2 style="font-size:1.15rem;margin-bottom:6px;">4. Ulasan &amp; Etika Komunitas</h2>
        <p style="color:var(--ink-secondary);">Ulasan hanya dapat dikirimkan oleh akun yang telah menyelesaikan booking terkait agar penilaian bengkel tetap objektif dan terpercaya.</p>
      </div>
    </div>
  </div>
</section>
@endsection
