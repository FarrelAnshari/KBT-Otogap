@extends('layouts.app')
@section('title', 'Temukan Bengkel Terdekat & Tepercaya')

@php
$categoryIcon = function ($name) {
    $lower = strtolower($name ?? '');
    if (str_contains($lower, 'mobil')) return 'car';
    if (str_contains($lower, 'motor')) return 'bike';
    if (str_contains($lower, 'ban')) return 'disc';
    if (str_contains($lower, 'body') || str_contains($lower, 'cat')) return 'paintbrush';
    if (str_contains($lower, 'aki') || str_contains($lower, 'listrik')) return 'battery-charging';
    if (str_contains($lower, 'spare') || str_contains($lower, 'part')) return 'package';
    if (str_contains($lower, 'ac')) return 'wind';
    return 'wrench';
};
$featuredHeroWorkshop = $workshops->first();
@endphp

@section('content')
{{-- EDITORIAL HERO --}}
<section class="hero-editorial">
  <div class="container hero-editorial__grid">
    <div>
      <div class="hero-kicker">
        <span class="hero-kicker__dot" aria-hidden="true"></span>
        <span>Jaringan Bengkel Mitra Terverifikasi</span>
      </div>
      <h1>Temukan bengkel tepercaya dan pesan servis tanpa antre.</h1>
      <p class="hero-editorial__sub">Bandingkan lokasi terdekat di peta, estimasi biaya transparan, jam buka aktual, dan ulasan pelanggan sebelum datang ke bengkel.</p>

      <form class="hero-search" action="{{ route('workshops.index') }}" method="GET" id="heroSearchForm">
        <div class="hero-search__field">
          <i data-lucide="search" class="icon" style="color:var(--ink-muted);"></i>
          <label for="heroSearchInput" class="sr-only">Cari nama bengkel, kota, atau layanan</label>
          <input type="text" name="q" id="heroSearchInput" placeholder="Cari nama bengkel, kota, atau servis (mis. ganti oli)">
        </div>
        <button type="button" class="hero-search__geo" onclick="heroUseLocation()" title="Cari bengkel terdekat dari lokasi Anda">
          <i data-lucide="crosshair" class="icon-sm" style="color:var(--accent);"></i>
          <span>Terdekat</span>
        </button>
        <button type="submit" class="btn btn--primary">Cari Bengkel</button>
      </form>

      <div class="hero-quick">
        <span class="hero-quick__label">Jenis kendaraan:</span>
        <a href="{{ route('workshops.index', ['vehicle_type' => 'mobil']) }}" class="chip-btn">
          <i data-lucide="car" class="icon-sm"></i> Bengkel Mobil
        </a>
        <a href="{{ route('workshops.index', ['vehicle_type' => 'motor']) }}" class="chip-btn">
          <i data-lucide="bike" class="icon-sm"></i> Bengkel Motor
        </a>
        <button type="button" class="chip-btn" onclick="recommend('Rem bunyi')">Rem bunyi</button>
        <button type="button" class="chip-btn" onclick="recommend('Ganti oli')">Ganti oli</button>
      </div>
      <p id="serviceSuggestion" style="font-size:0.86rem;color:var(--ink-secondary);margin-top:10px;min-height:22px;"></p>
    </div>

    <div>
      <div class="hero-showcase">
        <div class="hero-showcase__media">
          <img src="{{ $featuredHeroWorkshop ? $featuredHeroWorkshop->image_url : 'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?q=80&w=900&auto=format&fit=crop' }}" alt="{{ $featuredHeroWorkshop ? $featuredHeroWorkshop->name : 'Bengkel Mitra OtoGap' }}">
          <span class="hero-showcase__tag">
            <i data-lucide="shield-check" class="icon-sm" style="color:#FDBA8C;"></i>
            <span>Mitra Terverifikasi</span>
          </span>
        </div>
        <div class="hero-showcase__body">
          @if($featuredHeroWorkshop)
          <div>
            <div class="hero-showcase__title">{{ $featuredHeroWorkshop->name }}</div>
            <div class="hero-showcase__meta">{{ $featuredHeroWorkshop->location ?: $featuredHeroWorkshop->address }} · {{ $featuredHeroWorkshop->reviews_count }} ulasan</div>
          </div>
          <div class="hero-showcase__rating tabular-nums">
            <i data-lucide="star" class="icon-sm" style="fill:currentColor;"></i>
            <span>{{ number_format($featuredHeroWorkshop->avg_rating, 1) }}</span>
          </div>
          @else
          <div>
            <div class="hero-showcase__title">Standar Servis Transparan</div>
            <div class="hero-showcase__meta">Estimasi biaya jelas sebelum pengerjaan</div>
          </div>
          <a href="{{ route('workshops.index') }}" class="btn btn--charcoal btn--sm">Lihat Peta</a>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>

{{-- METRICS BAR --}}
<section class="metrics-bar" aria-label="Statistik OtoGap">
  <div class="container metrics-bar__grid">
    <div class="metric-item">
      <div class="metric-item__value tabular-nums counter" data-target="{{ $stats['total_workshops'] }}">0</div>
      <div class="metric-item__label">Bengkel Mitra Aktif</div>
    </div>
    <div class="metric-item">
      <div class="metric-item__value tabular-nums counter" data-target="{{ $stats['total_customers'] }}">0</div>
      <div class="metric-item__label">Pemilik Kendaraan</div>
    </div>
    <div class="metric-item">
      <div class="metric-item__value tabular-nums counter" data-target="{{ $stats['completed_bookings'] }}">0</div>
      <div class="metric-item__label">Servis Terselesaikan</div>
    </div>
    <div class="metric-item">
      <div class="metric-item__value tabular-nums counter" data-target="{{ number_format($stats['avg_rating'], 1) }}" data-decimal="1" data-suffix="/5">0</div>
      <div class="metric-item__label">Rata-rata Kepuasan</div>
    </div>
    <div class="metric-item">
      <div class="metric-item__value tabular-nums counter" data-target="{{ \App\Models\City::count() }}">0</div>
      <div class="metric-item__label">Kota Jangkauan</div>
    </div>
  </div>
</section>

{{-- KATEGORI LAYANAN --}}
<section class="container section reveal">
  <div class="section__head section__head--split">
    <div>
      <span class="section__label">Kategori Servis</span>
      <h2 class="section__title">Pilih perawatan sesuai kebutuhan kendaraan</h2>
    </div>
    <a href="{{ route('layanan') }}" class="link-action">
      <span>Semua kategori</span>
      <i data-lucide="arrow-right" class="icon-sm"></i>
    </a>
  </div>
  <div class="category-grid">
    @forelse($categories as $category)
    <a href="{{ route('workshops.index', ['category' => $category->id]) }}" class="category-card">
      <div class="category-card__icon">
        <i data-lucide="{{ $categoryIcon($category->name) }}" class="icon-lg"></i>
      </div>
      <div class="category-card__name">{{ $category->name }}</div>
      @if($category->description)
      <p class="category-card__desc">{{ Str::limit($category->description, 60) }}</p>
      @endif
      <div class="category-card__count tabular-nums">{{ $category->services_count ?? 0 }} layanan tersedia</div>
    </a>
    @empty
    <div class="empty-state" style="grid-column:1/-1;">
      <div class="empty-state__icon"><i data-lucide="wrench" class="icon"></i></div>
      <h3>Kategori belum tersedia</h3>
      <p>Kategori layanan akan tampil setelah data ditambahkan.</p>
    </div>
    @endforelse
  </div>
</section>

{{-- BENGKEL PILIHAN --}}
<section class="container section reveal" style="padding-top:0;">
  <div class="section__head section__head--split">
    <div>
      <span class="section__label">Rekomendasi Mitra</span>
      <h2 class="section__title">Bengkel pilihan di sekitar Anda</h2>
      <p class="section__desc">Lihat status buka saat ini, estimasi harga awal, dan buka peta untuk membandingkan jarak.</p>
    </div>
    <a href="{{ route('workshops.index') }}" class="link-action">
      <span>Jelajahi di peta</span>
      <i data-lucide="map" class="icon-sm"></i>
    </a>
  </div>

  <div class="workshop-grid">
    @forelse($workshops as $bengkel)
    @php $isOpen = $bengkel->isOpenNow(); @endphp
    <article class="workshop-card">
      <img class="workshop-card__img" src="{{ $bengkel->image_url }}" alt="Foto {{ $bengkel->name }}" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1625047509248-ec889cbff17f?q=80&w=800&auto=format&fit=crop';">
      <div class="workshop-card__body">
        <div class="workshop-card__top">
          <a href="{{ route('workshops.show', $bengkel->slug) }}" class="workshop-card__name">{{ $bengkel->name }}</a>
          <div class="workshop-card__badges">
            @if($bengkel->is_verified)
            <span class="pill pill--verified">
              <i data-lucide="badge-check" class="icon-sm"></i> Terverifikasi
            </span>
            @endif
            <span class="pill {{ $isOpen ? 'pill--open' : 'pill--closed' }}">
              {{ $isOpen ? 'Buka' : 'Tutup' }}
            </span>
          </div>
        </div>

        <div class="workshop-card__meta">
          <span class="workshop-card__rating tabular-nums">
            <i data-lucide="star" class="icon-sm"></i>
            {{ number_format($bengkel->avg_rating, 1) }}
            <span style="font-weight:500;color:var(--ink-muted);">({{ $bengkel->reviews_count }})</span>
          </span>
          <span style="display:inline-flex;align-items:center;gap:4px;">
            <i data-lucide="map-pin" class="icon-sm"></i>
            {{ $bengkel->location ?: $bengkel->address }}
          </span>
        </div>

        <p class="workshop-card__desc">{{ $bengkel->description }}</p>

        <div class="workshop-card__foot">
          <span class="workshop-card__price tabular-nums">
            @if($bengkel->min_price)
              Mulai <strong>Rp{{ number_format($bengkel->min_price, 0, ',', '.') }}</strong>
            @else
              <strong>Cek daftar layanan</strong>
            @endif
          </span>
          <div class="workshop-card__actions">
            <a href="{{ route('workshops.show', $bengkel->slug) }}" class="btn btn--outline btn--sm">Detail</a>
            <a href="{{ auth()->check() ? route('bookings.create', ['workshop_id' => $bengkel->id]) : route('login') }}" class="btn btn--primary btn--sm">Booking</a>
          </div>
        </div>
      </div>
    </article>
    @empty
    <div class="empty-state" style="grid-column:1/-1;">
      <div class="empty-state__icon"><i data-lucide="store" class="icon"></i></div>
      <h3>Belum ada bengkel aktif</h3>
      <p>Bengkel mitra akan segera hadir di kota Anda.</p>
    </div>
    @endforelse
  </div>
</section>

{{-- MENGAPA OTOGAP --}}
<section class="container section reveal" style="padding-top:0;">
  <div class="section__head">
    <span class="section__label">Keunggulan Platform</span>
    <h2 class="section__title">Dirancang untuk kepastian servis tanpa kejutan biaya</h2>
  </div>
  <div class="grid-3">
    <div class="value-card">
      <div class="value-card__icon"><i data-lucide="shield-check" class="icon-lg"></i></div>
      <h3>Mitra Terverifikasi</h3>
      <p>Setiap bengkel melewati kurasi alamat, keahlian teknisi, serta ketersediaan layanan yang jelas.</p>
    </div>
    <div class="value-card">
      <div class="value-card__icon"><i data-lucide="receipt" class="icon-lg"></i></div>
      <h3>Estimasi Harga di Awal</h3>
      <p>Bandingkan tarif layanan sebelum datang sehingga tidak ada biaya tersembunyi di kasir.</p>
    </div>
    <div class="value-card">
      <div class="value-card__icon"><i data-lucide="map-pinned" class="icon-lg"></i></div>
      <h3>Peta &amp; Jarak Akurat</h3>
      <p>Urutkan bengkel berdasarkan jarak nyata dari posisi Anda dan navigasi langsung lewat peta.</p>
    </div>
    <div class="value-card">
      <div class="value-card__icon"><i data-lucide="calendar-clock" class="icon-lg"></i></div>
      <h3>Jadwal Tanpa Antre</h3>
      <p>Pilih tanggal serta jam kedatangan dan pantau progres pengerjaan langsung dari dashboard.</p>
    </div>
    <div class="value-card">
      <div class="value-card__icon"><i data-lucide="car" class="icon-lg"></i></div>
      <h3>Garasi Kendaraan</h3>
      <p>Simpan data mobil atau motor Anda sekali saja untuk mempercepat setiap pemesanan berikutnya.</p>
    </div>
    <div class="value-card">
      <div class="value-card__icon"><i data-lucide="message-square" class="icon-lg"></i></div>
      <h3>Ulasan Pelanggan Asli</h3>
      <p>Ulasan hanya diberikan oleh pengguna yang benar-benar menyelesaikan booking di bengkel terkait.</p>
    </div>
  </div>
</section>

{{-- CARA KERJA (4 LANGKAH BERURUTAN) --}}
<section class="container section reveal" style="padding-top:0;">
  <div class="section__head">
    <span class="section__label">Alur Pemesanan</span>
    <h2 class="section__title">Empat langkah dari cari hingga selesai</h2>
  </div>
  <div class="grid-4">
    <div class="step-card">
      <span class="step-card__num">01</span>
      <h3>Cari di Peta</h3>
      <p>Filter berdasarkan lokasi terdekat, kategori layanan, rating, atau bengkel yang sedang buka.</p>
    </div>
    <div class="step-card">
      <span class="step-card__num">02</span>
      <h3>Pilih Layanan</h3>
      <p>Tinjau daftar servis beserta harga transparan yang sesuai dengan tipe kendaraan Anda.</p>
    </div>
    <div class="step-card">
      <span class="step-card__num">03</span>
      <h3>Tentukan Jadwal</h3>
      <p>Pilih kendaraan dari garasi Anda, tentukan tanggal dan slot jam, lalu konfirmasi booking.</p>
    </div>
    <div class="step-card">
      <span class="step-card__num">04</span>
      <h3>Pantau &amp; Nilai</h3>
      <p>Ikuti status dari dikonfirmasi hingga selesai dikerjakan, lalu tinggalkan ulasan Anda.</p>
    </div>
  </div>
</section>

{{-- PROMO --}}
<section class="container section reveal" style="padding-top:0;">
  <div class="section__head">
    <span class="section__label">Penawaran Mitra</span>
    <h2 class="section__title">Program hemat perawatan berkala</h2>
  </div>
  <div class="promo-grid">
    <div class="promo-card promo-card--dark">
      <span class="promo-card__tag">Servis Berkala</span>
      <h3>Diskon 20% Servis Rutin</h3>
      <p>Berlaku untuk paket tune-up &amp; ganti oli di bengkel mitra bertanda khusus dengan kode <span class="promo-code">HEMAT20</span>.</p>
    </div>
    <div class="promo-card promo-card--accent">
      <span class="promo-card__tag">Pemeriksaan Awal</span>
      <h3>Gratis Cek Kondisi Mesin</h3>
      <p>Inspeksi ringan kondisi aki, rem, dan cairan kendaraan sebelum menentukan tindakan servis.</p>
    </div>
    <div class="promo-card promo-card--light">
      <span class="promo-card__tag">Pengguna Baru</span>
      <h3>Potongan Rp50.000</h3>
      <p>Berlaku untuk pemesanan servis pertama melalui akun pelanggan terdaftar di OtoGap.</p>
    </div>
  </div>
</section>

{{-- TESTIMONI --}}
<section class="container section reveal" style="padding-top:0;">
  <div class="section__head">
    <span class="section__label">Pengalaman Pelanggan</span>
    <h2 class="section__title">Kata mereka setelah servis lewat OtoGap</h2>
  </div>
  @php
  $topReviews = \App\Models\Review::with('user','workshop')->whereNotNull('comment')->orderByDesc('created_at')->take(3)->get();
  @endphp
  @if($topReviews->count())
  <div class="grid-3">
    @foreach($topReviews as $review)
    <article class="testimonial-card">
      <div class="testimonial-card__header">
        <div class="testimonial-card__avatar">{{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}</div>
        <div>
          <div class="testimonial-card__name">{{ $review->user->name ?? 'Pelanggan' }}</div>
          <div class="testimonial-card__role">{{ $review->workshop->name ?? 'Bengkel Mitra' }}</div>
        </div>
      </div>
      <div class="testimonial-card__stars" aria-label="Rating {{ $review->rating }} dari 5">
        @for($i = 1; $i <= 5; $i++)
          <i data-lucide="star" class="icon-sm" style="{{ $i <= $review->rating ? 'fill:currentColor;' : 'opacity:0.25;' }}"></i>
        @endfor
      </div>
      <p class="testimonial-card__text">"{{ $review->comment }}"</p>
    </article>
    @endforeach
  </div>
  @else
  <div class="empty-state">
    <div class="empty-state__icon"><i data-lucide="message-square" class="icon"></i></div>
    <h3>Belum ada ulasan</h3>
    <p>Jadilah pelanggan pertama yang membagikan pengalaman servis Anda.</p>
  </div>
  @endif
</section>

{{-- FAQ (NATIVE <details> ACCORDION) --}}
<section class="container section reveal" id="faq" style="padding-top:0;">
  <div class="section__head" style="text-align:center;">
    <span class="section__label">Pertanyaan Umum</span>
    <h2 class="section__title">Hal yang sering ditanyakan</h2>
  </div>
  @php
  $faqs = [
    ['q' => 'Bagaimana cara booking servis di OtoGap?', 'a' => 'Cari bengkel di peta atau daftar, pilih layanan yang dibutuhkan, tentukan kendaraan dan jam kedatangan, lalu konfirmasi booking Anda.'],
    ['q' => 'Apakah seluruh bengkel mitra sudah terverifikasi?', 'a' => 'Bengkel dengan lencana Terverifikasi telah dicek identitas usaha, alamat, koordinat lokasi, dan kelengkapan layanan oleh tim OtoGap.'],
    ['q' => 'Apakah saya bisa mencari bengkel terdekat dari lokasi saya?', 'a' => 'Ya. Klik tombol Terdekat di kolom pencarian atau di halaman Cari Bengkel untuk mengurutkan bengkel berdasarkan jarak nyata dalam kilometer.'],
    ['q' => 'Bagaimana cara memantau status pengerjaan servis?', 'a' => 'Setelah booking dibuat, buka menu Booking Saya di dashboard untuk melihat tahapan status mulai dari Menunggu, Dikonfirmasi, Sedang Dikerjakan, hingga Selesai.'],
    ['q' => 'Bagaimana jika bengkel ingin bergabung sebagai mitra?', 'a' => 'Daftar akun baru atau masuk sebagai akun bengkel untuk melengkapi profil, menandai titik koordinat di peta, dan menambahkan daftar harga layanan.'],
  ];
  @endphp
  <div class="faq-list">
    @foreach($faqs as $idx => $faq)
    <details class="faq-item" {{ $idx === 0 ? 'open' : '' }}>
      <summary>{{ $faq['q'] }}</summary>
      <div class="faq-item__body">{{ $faq['a'] }}</div>
    </details>
    @endforeach
  </div>
</section>

{{-- SUPPORTED BRANDS & SERVICES MARQUEE --}}
@php
$marqueeItems = [
  'Toyota', 'Honda', 'Yamaha', 'Suzuki', 'Daihatsu', 'Mitsubishi', 'Kawasaki', 'Nissan',
  'Servis Berkala', 'Tune Up & Injeksi', 'Spooring & Balancing', 'Servis AC', 'Kelistrikan & Aki'
];
@endphp
<section class="brand-marquee" aria-label="Merek kendaraan dan layanan yang didukung">
  <div class="container">
    <div class="brand-marquee__head">
      <span class="brand-marquee__label">Didukung untuk berbagai merek kendaraan &amp; layanan spesialis</span>
      <button type="button" class="brand-marquee__toggle" id="marqueeToggleBtn" onclick="toggleBrandMarquee(this)">
        <i data-lucide="pause" class="icon-sm" style="width:13px;height:13px;"></i>
        <span>Jeda</span>
      </button>
    </div>
  </div>
  <div class="brand-marquee__viewport">
    <div class="brand-marquee__track" id="brandMarqueeTrack">
      <div class="brand-marquee__group">
        @foreach($marqueeItems as $item)
        <span class="brand-marquee__item"><span class="brand-marquee__dot" aria-hidden="true"></span>{{ $item }}</span>
        @endforeach
      </div>
      <div class="brand-marquee__group" aria-hidden="true">
        @foreach($marqueeItems as $item)
        <span class="brand-marquee__item"><span class="brand-marquee__dot"></span>{{ $item }}</span>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- CTA CARD --}}
<section class="cta-section">
  <div class="container">
    <div class="cta-card">
      <div class="cta-band__inner">
        <div>
          <h2>Siap jadwalkan perawatan kendaraan Anda?</h2>
          <p>Temukan bengkel mitra terdekat di peta atau hubungi tim support kami jika butuh rekomendasi layanan.</p>
        </div>
        <div class="cta-band__actions">
          <a href="https://wa.me/6281234567890?text=Halo%20OtoGap%2C%20saya%20butuh%20bantuan" target="_blank" rel="noopener" class="btn btn--outline-light btn--lg">
            <i data-lucide="message-circle" class="icon"></i>
            <span>Hubungi Support</span>
          </a>
          <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--lg">
            <i data-lucide="map-pin" class="icon"></i>
            <span>Buka Peta Bengkel</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
var serviceMap = {
  'motor susah hidup': 'Servis Injeksi, Tune Up, Ganti Busi',
  'rem bunyi': 'Servis Rem, Ganti Kampas Rem',
  'mesin cepat panas': 'Tune Up, Servis Radiator, Ganti Oli',
  'ganti oli': 'Ganti Oli Mesin'
};

function recommend(query) {
  var input = document.getElementById('heroSearchInput');
  var result = document.getElementById('serviceSuggestion');
  if (input) input.value = query;
  var key = query.toLowerCase();
  if (result && serviceMap[key]) {
    var searchUrl = '{{ route('workshops.index') }}?q=' + encodeURIComponent(query);
    result.innerHTML = 'Saran layanan: <strong>' + serviceMap[key] + '</strong> · <a href="' + searchUrl + '" style="color:var(--accent);font-weight:600;text-decoration:underline;">Cari bengkel sekarang</a>';
  }
}

function heroUseLocation() {
  var suggestion = document.getElementById('serviceSuggestion');
  if (!navigator.geolocation) {
    if (suggestion) suggestion.textContent = 'Browser Anda tidak mendukung fitur lokasi GPS.';
    return;
  }
  if (suggestion) suggestion.textContent = 'Mengambil koordinat lokasi Anda...';
  navigator.geolocation.getCurrentPosition(
    function(pos) {
      var q = document.getElementById('heroSearchInput') ? document.getElementById('heroSearchInput').value.trim() : '';
      var url = '{{ route('workshops.index') }}?lat=' + encodeURIComponent(pos.coords.latitude.toFixed(6)) + '&lng=' + encodeURIComponent(pos.coords.longitude.toFixed(6)) + '&sort=terdekat';
      if (q) url += '&q=' + encodeURIComponent(q);
      window.location.href = url;
    },
    function(err) {
      if (suggestion) suggestion.textContent = 'Gagal mengakses lokasi (' + err.message + '). Anda tetap bisa mencari lewat nama kota.';
    },
    { enableHighAccuracy: true, timeout: 10000 }
  );
}

function toggleBrandMarquee(btn) {
  var track = document.getElementById('brandMarqueeTrack');
  if (!track || !btn) return;
  var paused = track.classList.toggle('is-paused');
  btn.innerHTML = paused
    ? '<i data-lucide="play" class="icon-sm" style="width:13px;height:13px;"></i><span>Jalankan</span>'
    : '<i data-lucide="pause" class="icon-sm" style="width:13px;height:13px;"></i><span>Jeda</span>';
  if (window.lucide) lucide.createIcons();
}

document.addEventListener('DOMContentLoaded', function() {
  var counters = document.querySelectorAll('.counter');
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function renderFinal(el) {
    var target = parseFloat(el.dataset.target || '0');
    var decimal = parseInt(el.dataset.decimal || '0', 10);
    var suffix = el.dataset.suffix || '';
    el.textContent = (decimal > 0 ? target.toFixed(decimal) : Math.round(target).toLocaleString('id-ID')) + suffix;
  }

  function animateCounter(el) {
    if (el.dataset.animated) return;
    el.dataset.animated = '1';
    if (reduced) { renderFinal(el); return; }

    var target = parseFloat(el.dataset.target || '0');
    var decimal = parseInt(el.dataset.decimal || '0', 10);
    var suffix = el.dataset.suffix || '';
    var duration = 900;
    var startTime = null;

    function step(ts) {
      if (!startTime) startTime = ts;
      var p = Math.min((ts - startTime) / duration, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      var val = eased * target;
      el.textContent = (decimal > 0 ? val.toFixed(decimal) : Math.floor(val).toLocaleString('id-ID')) + suffix;
      if (p < 1) requestAnimationFrame(step);
      else renderFinal(el);
    }
    requestAnimationFrame(step);
  }

  if ('IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          cio.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });
    counters.forEach(function(c) { cio.observe(c); });
  } else {
    counters.forEach(renderFinal);
  }
});
</script>
@endsection
