@extends('layouts.app')
@section('title', 'Kebijakan Privasi')

@section('content')
<section class="page-head">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span>/</span>
      <span>Kebijakan Privasi</span>
    </nav>
    <h1 style="margin-top:8px;">Kebijakan Privasi OtoGap</h1>
    <p class="subtitle">Bagaimana OtoGap mengumpulkan, menggunakan, dan melindungi informasi pribadi serta data kendaraan Anda.</p>
  </div>
</section>

<section class="section" style="padding-top:24px;">
  <div class="container" style="max-width:820px;">
    <div class="card" style="padding:28px;display:flex;flex-direction:column;gap:20px;line-height:1.7;">
      <div>
        <h2 style="font-size:1.15rem;margin-bottom:6px;">1. Informasi yang Kami Kumpulkan</h2>
        <p style="color:var(--ink-secondary);">Saat Anda mendaftar, melakukan pencarian lokasi bengkel, atau membuat booking servis di OtoGap, kami menyimpan nama, alamat email, nomor telepon, detail kendaraan (merek, model, pelat nomor), serta koordinat lokasi sementara ketika fitur pencarian bengkel terdekat digunakan.</p>
      </div>
      <div>
        <h2 style="font-size:1.15rem;margin-bottom:6px;">2. Penggunaan Data</h2>
        <p style="color:var(--ink-secondary);">Data Anda digunakan untuk meneruskan pesanan servis ke bengkel mitra pilihan, menerbitkan invoice dan riwayat buku servis digital, mengirimkan notifikasi status pengerjaan, serta meningkatkan relevansi hasil peta bengkel.</p>
      </div>
      <div>
        <h2 style="font-size:1.15rem;margin-bottom:6px;">3. Keamanan &amp; Pembagian Data</h2>
        <p style="color:var(--ink-secondary);">OtoGap tidak menjual data pribadi pengguna kepada pihak ketiga. Detail booking hanya dibagikan kepada bengkel mitra yang Anda pilih untuk keperluan penyelesaian servis kendaraan.</p>
      </div>
      <div>
        <h2 style="font-size:1.15rem;margin-bottom:6px;">4. Kontrol Akun</h2>
        <p style="color:var(--ink-secondary);">Anda dapat memperbarui informasi profil, kendaraan tersimpan, dan kata sandi kapan saja melalui halaman Profil di dashboard akun Anda.</p>
      </div>
    </div>
  </div>
</section>
@endsection
