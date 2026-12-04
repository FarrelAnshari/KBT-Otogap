@extends('frontend.layout')

@section('title', 'OtoGap - Temukan Bengkel Terbaik')

@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero__bg" aria-hidden="true">
    <span className="hero__eye"></span>
  </div>
  <div class="container hero__inner">
    <p class="eyebrow eyebrow--light">Bengkel Mitra · Terverifikasi</p>
    <h1>
      Temukan Bengkel Terbaik
      <br /> di Dekat Lokasimu
    </h1>
    <p class="hero__sub">
      Bandingkan rating, harga, dan jadwal puluhan bengkel mitra tepercaya — booking servis mobil atau motormu hanya dalam hitungan menit.
    </p>
    
    <!-- Search Bar -->
    <form class="searchbar searchbar--premium" action="{{ route('workshops.index') }}" method="GET">
      <div class="searchbar__field">
        <span class="searchbar__icon">📍</span>
        <input
          type="text"
          name="lokasi"
          placeholder="Cari berdasarkan kota / kecamatan"
          value="{{ request('lokasi') }}"
        />
      </div>
      <div class="searchbar__divider" />
      <div class="searchbar__field">
        <span class="searchbar__icon">🔧</span>
        <input
          type="text"
          name="layanan"
          placeholder="Jenis layanan, contoh: ganti oli"
          value="{{ request('layanan') }}"
        />
      </div>
      <button type="submit" class="btn btn--primary searchbar__btn">
        Cari Bengkel
      </button>
    </form>

    <!-- Recommendation Chips -->
    <div class="recommendation-chips">
      <span class="chip-label">Rekomendasi:</span>
      @foreach(['Servis Ringan', 'Ganti Oli', 'Ban', 'Rem', 'Mesin'] as $chip)
        <a href="{{ route('workshops.index', ['layanan' => $chip]) }}" class="chip">
          {{ $chip }}
        </a>
      @endforeach
    </div>
  </div>
</section>

<!-- Feature Cards -->
<section class="container section">
  <div class="features-grid">
    <div class="feature-card">
      <div class="feature-card__icon">⭐</div>
      <h3 class="feature-card__title">Rating Terpercaya</h3>
      <p class="feature-card__desc">Review jujur dari ribuan customer untuk setiap bengkel mitra.</p>
    </div>
    <div class="feature-card">
      <div class="feature-card__icon">🏪</div>
      <h3 class="feature-card__title">Bengkel Partner</h3>
      <p class="feature-card__desc">Ratusan bengkel terverifikasi siap melayani kebutuhanmu.</p>
    </div>
    <div class="feature-card">
      <div class="feature-card__icon">⚡</div>
      <h3 class="feature-card__title">Booking Cepat</h3>
      <p class="feature-card__desc">Pesan jadwal servis dalam hitungan detik, tanpa ribet.</p>
    </div>
    <div class="feature-card">
      <div class="feature-card__icon">🛡️</div>
      <h3 class="feature-card__title">Garansi Servis</h3>
      <p class="feature-card__desc">Setiap servis dijamin dengan garansi resmi dari mitra.</p>
    </div>
  </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item scroll-animate">
        <div class="stat-item__number">{{ $stats['total_workshops'] ?? 0 }}</div>
        <div class="stat-item__label">Partner Workshop</div>
      </div>
      <div class="stat-item scroll-animate">
        <div class="stat-item__number">{{ $stats['total_customers'] ?? 0 }}</div>
        <div class="stat-item__label">Active Customer</div>
      </div>
      <div class="stat-item scroll-animate">
        <div class="stat-item__number">{{ $stats['completed_bookings'] ?? 0 }}</div>
        <div class="stat-item__label">Completed Booking</div>
      </div>
      <div class="stat-item scroll-animate">
        <div class="stat-item__number">{{ number_format($stats['avg_rating'] ?? 0, 1) }} ★</div>
        <div class="stat-item__label">Rating Rata-rata</div>
      </div>
      <div class="stat-item scroll-animate">
        <div class="stat-item__number">{{ $stats['total_cities'] ?? 0 }}</div>
        <div class="stat-item__label">Kota Tersedia</div>
      </div>
    </div>
  </div>
</section>

<!-- Categories Section -->
<section class="container section">
  <div class="section__head">
    <p class="eyebrow">Kategori Populer</p>
  </div>
  <div class="category-grid">
    @foreach($categories as $category)
      <a href="{{ route('workshops.index', ['layanan' => $category->name]) }}" class="category-card">
        <div class="category-card__icon">{{ $category->icon ?? '🔧' }}</div>
        <span>{{ $category->name }}</span>
      </a>
    @endforeach
  </div>
</section>

<!-- Recommended Workshops -->
<section class="container section">
  <div class="section__head section__head--split">
    <p class="eyebrow">Bengkel Direkomendasikan</p>
    <a href="{{ route('workshops.index') }}" class="link-arrow">Lihat semua bengkel →</a>
  </div>
  <div class="card-list">
    @foreach($workshops as $workshop)
      <article class="bengkel-card card">
        <img class="bengkel-card__img" src="{{ $workshop->image_url ?? asset('images/default-workshop.jpg') }}" alt="{{ $workshop->name }}" loading="lazy" />
        <div class="bengkel-card__body">
          <div class="bengkel-card__top">
            <div>
              <span class="bengkel-card__name">{{ $workshop->name }}</span>
              @if($workshop->is_verified)
                <span class="badge-verified">✓ Terverifikasi</span>
              @endif
            </div>
            <span class="badge badge--{{ $workshop->isOpenNow() ? 'success' : 'gray' }}">
              {{ $workshop->isOpenNow() ? 'Buka' : 'Tutup' }}
            </span>
          </div>
          <div class="bengkel-card__rating">
            ★ <strong>{{ number_format($workshop->avg_rating, 1) }}</strong>
            <span>· {{ $workshop->reviews_count }} ulasan</span>
          </div>
          <div class="bengkel-card__meta">
            📍 {{ $workshop->location }} · ⏱️ ~{{ rand(15,45) }} menit
          </div>
          <p class="bengkel-card__desc">{{ Str::limit($workshop->description, 100) }}</p>
          <div class="bengkel-card__actions">
            <span class="bengkel-card__price">Mulai Rp{{ number_format($workshop->min_price ?? 0, 0, ',', '.') }}</span>
            <a href="{{ route('workshops.show', $workshop->slug) }}" class="btn btn--outline btn--sm">Detail</a>
            <a href="{{ route('bookings.create', ['workshop_id' => $workshop->id]) }}" class="btn btn--primary btn--sm">Booking</a>
          </div>
        </div>
      </article>
    @endforeach
  </div>
</section>
@endsection

@section('scripts')
<script>
// Counter animation
document.querySelectorAll('.counter').forEach(counter => {
  const target = parseInt(counter.dataset.target);
  const duration = 2000;
  const increment = target / (duration / 16);
  let current = 0;
  
  const updateCounter = () => {
    current += increment;
    if (current < target) {
      counter.textContent = Math.ceil(current);
      requestAnimationFrame(updateCounter);
    } else {
      counter.textContent = target;
    }
  };
  
  // Start animation when element is in view
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        updateCounter();
        observer.unobserve(entry.target);
      }
    });
  });
  
  observer.observe(counter);
});
</script>
@endsection