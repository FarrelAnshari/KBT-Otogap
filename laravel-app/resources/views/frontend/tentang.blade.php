@extends('frontend.layout')

@section('title', 'Tentang Kami - OtoGap')

@section('content')
<main id="page-tentang" className="page tentang is-active">
  <section className="about-hero container">
    <div className="about-hero__text">
      <p className="eyebrow">Profil Perusahaan · Sejak 2026</p>
      <h1>
        Membangun Masa Depan
        <br /> Ekosistem Otomotif yang Presisi.
      </h1>
      <p className="hero__sub hero__sub--dark">
        OtoGap menghubungkan pemilik kendaraan dengan bengkel tepercaya lewat teknologi, transparansi harga, dan standar layanan yang konsisten di setiap kota.
      </p>
      <div className="about-hero__cta">
        <button className="btn btn--primary" type="button">Hubungi Kami</button>
        <button className="btn btn--outline-dark" type="button">Lihat Layanan</button>
      </div>
    </div>
    <div className="about-hero__stats">
      <div className="stat">
        <strong>{{ $stats['total_workshops'] ?? 0 }}+</strong>
        <span>Bengkel Mitra</span>
      </div>
      <div className="stat">
        <strong>{{ $stats['total_customers'] ?? 0 }}+</strong>
        <span>Pengguna Aktif</span>
      </div>
      <div className="stat">
        <strong>{{ number_format($stats['avg_rating'] ?? 0, 1) }}/5</strong>
        <span>Rating Layanan</span>
      </div>
      <div className="stat">
        <strong>{{ $stats['total_cities'] ?? 0 }}</strong>
        <span>Kota Tersedia</span>
      </div>
    </div>
  </section>

  <section className="container section">
    <div className="section__head">
      <p className="eyebrow">Visi & Misi Kami</p>
      <p className="section__desc">Komitmen jangka panjang yang menuntun setiap keputusan kami.</p>
    </div>
    <div className="visimisi">
      <div className="visimisi__visi">
        <span className="badge">Visi Kami</span>
        <h3>Menjadi Standar Global untuk Transparansi Layanan Otomotif.</h3>
        <p>
          Kami percaya setiap pemilik kendaraan berhak atas informasi harga dan kualitas servis yang jelas, tanpa tebak-tebakan.
        </p>
      </div>
      <div className="visimisi__misi">
        <span className="misi-icon">🎯</span>
        <h3>Misi Kami</h3>
        <ul>
          <li>Menghadirkan akses bengkel tepercaya di seluruh kota besar Indonesia.</li>
          <li>Mengembangkan sistem rating yang jujur berbasis pengalaman nyata.</li>
          <li>Mendorong digitalisasi proses booking dan pembayaran servis kendaraan.</li>
        </ul>
      </div>
    </div>
  </section>

  <section className="container section">
    <div className="section__head section__head--split">
      <p className="eyebrow">Nilai Inti Kami</p>
      <p className="section__desc">Tiga prinsip yang kami jaga dalam setiap kemitraan dan layanan.</p>
    </div>
    <div className="value-grid">
      <div className="value-card">
        <span className="value-icon">⚙️</span>
        <h4>Teknologi Terdepan</h4>
        <p>Sistem pencocokan lokasi dan jadwal yang akurat, dibangun untuk kecepatan dan keandalan.</p>
      </div>
      <div className="value-card">
        <span className="value-icon">🛡️</span>
        <h4>Integritas Tanpa Henti</h4>
        <p>Setiap mitra bengkel diverifikasi ulang secara berkala untuk menjaga standar layanan.</p>
      </div>
      <div className="value-card">
        <span className="value-icon">🤝</span>
        <h4>Berpusat pada Pelanggan</h4>
        <p>Dukungan responsif dan kebijakan harga yang adil bagi pengguna maupun mitra bengkel.</p>
      </div>
    </div>
  </section>

  <section className="container section">
    <div className="section__head section__head--split">
      <p className="eyebrow">Ekosistem Kami</p>
      <button className="link-arrow" type="button">Lihat semua mitra →</button>
    </div>
    <div className="ekosistem">
      @foreach(['Bengkel', 'Asuransi', 'Bengkel Resmi', 'Profesional', 'Salvage', 'Edukasi'] as $item)
        <button key="{{ $item }}" className="ekosistem__item" type="button">{{ $item }}</button>
      @endforeach
    </div>
  </section>
</main>
@endsection