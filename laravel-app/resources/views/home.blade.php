@extends('layouts.app')
@section('title', 'Temukan Bengkel Terbaik')

@section('content')
{{-- HERO SECTION --}}
<section class="hero">
  <div class="hero__bg" aria-hidden="true"><span class="hero__eye"></span></div>
  <div class="container hero__inner">
    <div class="animate-fade-in">
      <p class="eyebrow eyebrow--light">✦ Bengkel Mitra · Terverifikasi</p>
      <h1>Temukan Bengkel<br>Terbaik di Dekat<br>Lokasimu</h1>
      <p class="hero__sub">Bandingkan rating, harga, dan jadwal bengkel mitra tepercaya — booking servis kendaraanmu hanya dalam hitungan menit.</p>
      <form class="searchbar" action="{{ route('workshops.index') }}" method="GET" id="heroSearchForm">
        <div class="searchbar__field">
          <span class="searchbar__icon">📍</span>
          <input type="text" name="q" id="heroSearchInput" placeholder="Cari nama bengkel atau lokasi">
        </div>
        <button type="submit" class="btn btn--primary searchbar__btn">Cari Bengkel</button>
      </form>
      <div style="margin-top:10px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <span style="font-size:0.82rem;color:rgba(255,255,255,0.6);">🤖 Rekomendasi:</span>
        <button onclick="recommend('Motor susah hidup')" class="btn btn--outline-dark btn--sm" style="font-size:0.78rem;padding:6px 12px;">Motor susah hidup</button>
        <button onclick="recommend('Rem bunyi')" class="btn btn--outline-dark btn--sm" style="font-size:0.78rem;padding:6px 12px;">Rem bunyi</button>
        <button onclick="recommend('Mesin cepat panas')" class="btn btn--outline-dark btn--sm" style="font-size:0.78rem;padding:6px 12px;">Mesin cepat panas</button>
        <button onclick="recommend('Ganti oli')" class="btn btn--outline-dark btn--sm" style="font-size:0.78rem;padding:6px 12px;">Ganti oli</button>
      </div>
      <p id="aiRecommendation" style="font-size:0.85rem;color:var(--gold);margin-top:8px;min-height:20px;"></p>
      <div class="floating-cards">
        <div class="floating-card"><span class="floating-card__icon">⭐</span> 4.9 Rating Tertinggi</div>
        <div class="floating-card"><span class="floating-card__icon">🔧</span> 500+ Bengkel Partner</div>
        <div class="floating-card"><span class="floating-card__icon">⚡</span> Booking dalam 2 Menit</div>
        <div class="floating-card"><span class="floating-card__icon">🛡️</span> Garansi Servis</div>
      </div>
    </div>
    <div class="hero__visual animate-slide-right">
      <div class="hero__illustration">
        <img src="https://images.unsplash.com/photo-1625047509248-ec889cbff17f?q=80&w=800&auto=format&fit=crop" alt="Mekanik Profesional" loading="lazy">
      </div>
    </div>
  </div>
</section>

{{-- STATISTICS --}}
<section class="stats-section">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item scroll-animate">
        <div class="stat-item__number counter" data-target="{{ $stats['total_workshops'] }}" data-suffix="">0</div>
        <div class="stat-item__label">Partner Workshop</div>
      </div>
      <div class="stat-item scroll-animate">
        <div class="stat-item__number counter" data-target="{{ $stats['total_customers'] }}" data-suffix="">0</div>
        <div class="stat-item__label">Active Customer</div>
      </div>
      <div class="stat-item scroll-animate">
        <div class="stat-item__number counter" data-target="{{ $stats['completed_bookings'] }}" data-suffix="">0</div>
        <div class="stat-item__label">Completed Booking</div>
      </div>
      <div class="stat-item scroll-animate">
        <div class="stat-item__number counter" data-target="{{ number_format($stats['avg_rating'], 1) }}" data-suffix=" ★" data-decimal="1">0</div>
        <div class="stat-item__label">Rating Rata-rata</div>
      </div>
      <div class="stat-item scroll-animate">
        <div class="stat-item__number counter" data-target="{{ \App\Models\City::count() }}" data-suffix="">0</div>
        <div class="stat-item__label">Kota Tersedia</div>
      </div>
    </div>
  </div>
</section>

{{-- MENGAPA MEMILIH OTOGAP --}}
<section class="container section">
  <div class="section__head" style="text-align:center;">
    <p class="eyebrow">Mengapa OtoGap?</p>
    <h2 style="font-size:1.6rem;margin-top:6px;">Mengapa Memilih OtoGap?</h2>
    <p class="section__desc" style="margin:8px auto 0;">Kami memberikan pengalaman terbaik untuk perawatan kendaraan Anda.</p>
  </div>
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
    <div class="value-card">
      <div class="value-icon">✅</div>
      <h4>Bengkel Terverifikasi</h4>
      <p>Seluruh mitra bengkel telah melalui proses verifikasi ketat oleh tim OtoGap.</p>
    </div>
    <div class="value-card">
      <div class="value-icon">💰</div>
      <h4>Harga Transparan</h4>
      <p>Lihat daftar harga layanan sebelum booking. Tidak ada biaya tersembunyi.</p>
    </div>
    <div class="value-card">
      <div class="value-icon">⚡</div>
      <h4>Booking Cepat</h4>
      <p>Booking servis kendaraan dalam 2 menit tanpa antri lama.</p>
    </div>
    <div class="value-card">
      <div class="value-icon">👨‍🔧</div>
      <h4>Teknisi Berpengalaman</h4>
      <p>Teknisi tersertifikasi dengan pengalaman bertahun-tahun di bidangnya.</p>
    </div>
    <div class="value-card">
      <div class="value-icon">🛡️</div>
      <h4>Garansi Servis</h4>
      <p>Setiap servis dilindungi garansi. Jika ada masalah, kami bantu selesaikan.</p>
    </div>
    <div class="value-card">
      <div class="value-icon">🎧</div>
      <h4>Customer Support</h4>
      <p>Tim support kami siap membantu Anda 24/7 melalui chat atau telepon.</p>
    </div>
  </div>
</section>

{{-- CARA KERJA --}}
<section class="container section" style="padding-top:0;">
  <div class="section__head" style="text-align:center;">
    <p class="eyebrow">Cara Kerja</p>
    <h2 style="font-size:1.6rem;margin-top:6px;">4 Langkah Mudah Servis Kendaraan</h2>
  </div>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;text-align:center;">
    <div style="position:relative;">
      <div style="width:64px;height:64px;border-radius:50%;background:var(--blue-100);display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 14px;">🔍</div>
      <div style="position:absolute;top:32px;left:calc(50% + 36px);width:calc(100% - 72px);height:2px;background:var(--line);"></div>
      <h4 style="margin-bottom:6px;">Cari Bengkel</h4>
      <p style="color:var(--muted);font-size:0.85rem;">Temukan bengkel terdekat berdasarkan lokasi dan kebutuhan Anda.</p>
    </div>
    <div style="position:relative;">
      <div style="width:64px;height:64px;border-radius:50%;background:var(--blue-100);display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 14px;">🔧</div>
      <div style="position:absolute;top:32px;left:calc(50% + 36px);width:calc(100% - 72px);height:2px;background:var(--line);"></div>
      <h4 style="margin-bottom:6px;">Pilih Layanan</h4>
      <p style="color:var(--muted);font-size:0.85rem;">Pilih layanan servis yang dibutuhkan kendaraan Anda.</p>
    </div>
    <div style="position:relative;">
      <div style="width:64px;height:64px;border-radius:50%;background:var(--blue-100);display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 14px;">📅</div>
      <div style="position:absolute;top:32px;left:calc(50% + 36px);width:calc(100% - 72px);height:2px;background:var(--line);"></div>
      <h4 style="margin-bottom:6px;">Booking</h4>
      <p style="color:var(--muted);font-size:0.85rem;">Pilih jadwal yang sesuai dan konfirmasi booking Anda.</p>
    </div>
    <div>
      <div style="width:64px;height:64px;border-radius:50%;background:var(--blue-100);display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 14px;">✅</div>
      <h4 style="margin-bottom:6px;">Servis Selesai</h4>
      <p style="color:var(--muted);font-size:0.85rem;">Kendaraan Anda selesai diservis dengan kualitas terjamin.</p>
    </div>
  </div>
</section>

{{-- KATEGORI POPULER --}}
<section class="container section" style="padding-top:0;">
  <div class="section__head">
    <p class="eyebrow">Kategori Populer</p>
    <h2 style="font-size:1.6rem;margin-top:6px;">Pilih Kategori Layanan</h2>
  </div>
  <div class="category-grid">
    @forelse($categories as $category)
    <a href="{{ route('workshops.index', ['category' => $category->id]) }}" class="category-card">
      <div class="category-card__icon">{{ $category->icon ?? '🔧' }}</div>
      <span>{{ $category->name }}</span>
      <div class="category-card__count">{{ $category->services_count ?? 0 }} layanan</div>
    </a>
    @empty
    <p style="color:var(--muted);padding:20px 0;">Kategori belum tersedia.</p>
    @endforelse
  </div>
</section>

{{-- BENGKEL REKOMENDASI --}}
<section class="container section" style="padding-top:0;">
  <div class="section__head section__head--split">
    <div>
      <p class="eyebrow">Rekomendasi</p>
      <h2 style="font-size:1.6rem;margin-top:6px;">Bengkel Pilihan untuk Anda</h2>
    </div>
    <a href="{{ route('workshops.index') }}" class="link-arrow">Lihat semua bengkel →</a>
  </div>
  <div class="card-list">
    @forelse($workshops as $bengkel)
    <a href="{{ route('workshops.show', $bengkel->slug) }}" class="bengkel-card" style="text-decoration:none;color:inherit;">
      <img class="bengkel-card__img" src="{{ $bengkel->image_url }}" alt="Foto {{ $bengkel->name }}" loading="lazy">
      <div class="bengkel-card__body">
        <div class="bengkel-card__top">
          <div>
            <div class="bengkel-card__name">{{ $bengkel->name }}</div>
            <div class="bengkel-card__badges">
              @if($bengkel->is_verified)
              <span class="badge-verified">✓ Terverifikasi</span>
              @endif
              @if($bengkel->isOpenNow())
              <span class="badge-open" style="background:#dcfce7;color:#166534;">● Buka</span>
              @else
              <span class="badge-open" style="background:#fee2e2;color:#991b1b;">● Tutup</span>
              @endif
            </div>
          </div>
        </div>
        <div class="bengkel-card__rating">
          ★ <strong>{{ $bengkel->avg_rating }}</strong>
          <span>· {{ $bengkel->reviews_count }} ulasan</span>
        </div>
        <p class="bengkel-card__desc">{{ Str::limit($bengkel->description, 120) }}</p>
        <div class="bengkel-card__meta">
          <span>📍 {{ $bengkel->location }}</span>
          <span>⏱️ ~{{ [5,15,30,45][$loop->index % 4] }} menit</span>
        </div>
        <div class="bengkel-card__actions">
          <span class="bengkel-card__price">{{ $bengkel->min_price ? 'Mulai Rp' . number_format($bengkel->min_price, 0, ',', '.') : 'Hubungi' }}</span>
          <span class="btn btn--outline btn--sm">Detail →</span>
          @auth
          <span class="btn btn--primary btn--sm">Booking</span>
          @else
          <span class="btn btn--primary btn--sm">Booking</span>
          @endauth
        </div>
      </div>
    </a>
    @empty
    <div class="empty-state">
      <h3>Belum Ada Bengkel</h3>
      <p>Bengkel mitra akan segera hadir di kota Anda.</p>
    </div>
    @endforelse
  </div>
</section>

{{-- PROMO CAROUSEL --}}
<section class="container section" style="padding-top:0;">
  <div class="section__head">
    <p class="eyebrow">Promo Spesial</p>
    <h2 style="font-size:1.6rem;margin-top:6px;">Penawaran Terbaik untuk Anda</h2>
  </div>
  <div style="position:relative;overflow:hidden;">
    <div id="promoTrack" style="display:flex;gap:20px;transition:transform .4s ease;">
      <div class="promo-card" style="min-width:calc(33.333% - 14px);flex-shrink:0;">
        <span class="promo-card__tag">🔥 Hot Deal</span>
        <h3>Diskon 20% Servis Berkala</h3>
        <p>Berlaku untuk servis berkala mobil & motor. Gunakan kode <strong>HEMAT20</strong>.</p>
      </div>
      <div class="promo-card" style="min-width:calc(33.333% - 14px);flex-shrink:0;background:linear-gradient(135deg,#16a34a,#166534);">
        <span class="promo-card__tag">✅ Gratis</span>
        <h3>Gratis Cek Mesin</h3>
        <p>Dapatkan pemeriksaan mesin gratis di bengkel mitra terdekat.</p>
      </div>
      <div class="promo-card" style="min-width:calc(33.333% - 14px);flex-shrink:0;background:linear-gradient(135deg,var(--gold),#d97706);">
        <span class="promo-card__tag">🎫 Voucher</span>
        <h3>Voucher Rp50.000</h3>
        <p>Untuk pengguna baru. Gunakan saat booking pertama kali di OtoGap.</p>
      </div>
    </div>
    <div style="display:flex;justify-content:center;gap:8px;margin-top:16px;">
      <button onclick="movePromo(-1)" class="btn btn--outline btn--sm" style="width:36px;height:36px;padding:0;">←</button>
      <button onclick="movePromo(1)" class="btn btn--outline btn--sm" style="width:36px;height:36px;padding:0;">→</button>
    </div>
  </div>
</section>

{{-- TESTIMONI --}}
<section class="container section" style="padding-top:0;">
  <div class="section__head" style="text-align:center;">
    <p class="eyebrow">Testimoni</p>
    <h2 style="font-size:1.6rem;margin-top:6px;">Kata Mereka tentang OtoGap</h2>
  </div>
  @php
  $topReviews = \App\Models\Review::with('user','workshop')->whereNotNull('comment')->orderByDesc('created_at')->take(3)->get();
  @endphp
  @if($topReviews->count())
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">
    @foreach($topReviews as $review)
    <div class="testimonial-card">
      <div class="testimonial-card__header">
        <div class="testimonial-card__avatar">{{ strtoupper(substr($review->user->name, 0, 1)) }}</div>
        <div>
          <div class="testimonial-card__name">{{ $review->user->name }}</div>
          <div class="testimonial-card__role">{{ $review->workshop->name ?? 'Customer' }}</div>
        </div>
      </div>
      <div class="testimonial-card__stars">{{ str_repeat('★ ', $review->rating) }}</div>
      <p class="testimonial-card__text">"{{ $review->comment }}"</p>
    </div>
    @endforeach
  </div>
  @else
  <div style="text-align:center;padding:40px;background:#fff;border:1px solid var(--line);border-radius:var(--radius);">
    <p style="font-size:2rem;margin-bottom:8px;">⭐</p>
    <h3 style="font-size:1rem;color:var(--muted);">Belum ada testimoni</h3>
    <p style="color:var(--muted);font-size:0.88rem;">Jadilah yang pertama memberikan review!</p>
  </div>
  @endif
</section>

{{-- FAQ --}}
<section class="container section" style="padding-top:0;">
  <div class="section__head" style="text-align:center;">
    <p class="eyebrow">FAQ</p>
    <h2 style="font-size:1.6rem;margin-top:6px;">Pertanyaan yang Sering Diajukan</h2>
  </div>
  <div style="max-width:700px;margin:0 auto;">
    @php
    $faqs = [
      ['q' => 'Bagaimana cara booking di OtoGap?', 'a' => 'Pilih bengkel, pilih layanan, pilih jadwal, lalu submit booking. Prosesnya hanya butuh 2 menit!'],
      ['q' => 'Apakah bengkel di OtoGap sudah diverifikasi?', 'a' => 'Ya, seluruh mitra bengkel telah melalui proses verifikasi ketat oleh tim OtoGap.'],
      ['q' => 'Bagaimana cara membatalkan booking?', 'a' => 'Anda bisa membatalkan booking melalui halaman "Booking Saya" di dashboard sebelum status dikonfirmasi.'],
      ['q' => 'Apakah ada garansi servis?', 'a' => 'Ya, setiap servis di bengkel mitra OtoGap dilindungi garansi sesuai kebijakan masing-masing bengkel.'],
      ['q' => 'Bagaimana cara menghubungi customer support?', 'a' => 'Anda bisa menghubungi kami melalui WhatsApp, email, atau chat di aplikasi. Tim kami siap membantu 24/7.'],
    ];
    @endphp
    <div id="faqContainer">
      @foreach($faqs as $i => $faq)
      <div class="faq-item" style="border:1px solid var(--line);border-radius:var(--radius-sm);margin-bottom:8px;overflow:hidden;">
        <button onclick="toggleFaq({{ $i }})" style="width:100%;display:flex;justify-content:space-between;align-items:center;padding:16px 20px;background:#fff;border:none;cursor:pointer;font-weight:600;font-size:0.95rem;text-align:left;">
          <span>{{ $faq['q'] }}</span>
          <span id="faqIcon{{ $i }}" style="transition:transform .2s;">+</span>
        </button>
        <div id="faqAnswer{{ $i }}" style="display:none;padding:0 20px 16px;color:var(--muted);font-size:0.9rem;line-height:1.6;">
          {{ $faq['a'] }}
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- CTA --}}
<section style="background:linear-gradient(135deg,var(--navy-800),var(--navy-900));padding:64px 0;text-align:center;">
  <div class="container">
    <h2 style="color:#fff;font-size:2rem;margin-bottom:12px;">Masih Bingung?</h2>
    <p style="color:#aab3d8;font-size:1.05rem;margin-bottom:28px;">Hubungi kami atau langsung booking bengkel sekarang!</p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
      <a href="https://wa.me/6281234567890?text=Halo%20OtoGap%2C%20saya%20butuh%20bantuan" target="_blank" class="btn" style="background:#25D366;color:#fff;">💬 Hubungi Kami</a>
      <a href="{{ route('workshops.index') }}" class="btn btn--primary">🔧 Booking Sekarang</a>
    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
// AI Rekomendasi
var serviceMap = {
  'motor susah hidup': 'Servis Injeksi, Tune Up, Ganti Busi',
  'rem bunyi': 'Servis Rem, Ganti Kampas Rem',
  'mesin cepat panas': 'Tune Up, Servis Radiator, Ganti Oli',
  'ganti oli': 'Ganti Oli Mesin',
  'aki mati': 'Ganti Aki, Servis Kelistrikan',
  'ac dingin': 'Servis AC, Cek Freon',
  'ban habis': 'Ganti Ban, Spooring & Balancing',
  'cat baret': 'Body Repair, Cat Kendaraan',
  'mesin bunyi aneh': 'Tune Up, Servis Injeksi, Overhaul',
  'servis berkala': 'Ganti Oli, Tune Up, Servis Rem'
};

function recommend(query) {
  var input = document.getElementById('heroSearchInput');
  input.value = query;
  var result = document.getElementById('aiRecommendation');
  var q = query.toLowerCase();
  var found = false;

  for (var key in serviceMap) {
    if (q.includes(key)) {
      result.innerHTML = '💡 Layanan yang cocok: <strong>' + serviceMap[key] + '</strong> — Cari bengkel di atas →';
      found = true;
      break;
    }
  }
  if (!found) {
    result.innerHTML = '🔍 Coba keyword lain: "Motor susah hidup", "Rem bunyi", "Mesin panas", "Ganti oli"';
  }
}

// FAQ Toggle
function toggleFaq(i) {
  var answer = document.getElementById('faqAnswer' + i);
  var icon = document.getElementById('faqIcon' + i);
  if (answer.style.display === 'none') {
    answer.style.display = 'block';
    icon.textContent = '−';
    icon.style.transform = 'rotate(180deg)';
  } else {
    answer.style.display = 'none';
    icon.textContent = '+';
    icon.style.transform = 'rotate(0deg)';
  }
}

// Counter Animation
function animateCounters() {
  document.querySelectorAll('.counter').forEach(function(el) {
    if (el.dataset.animated) return;
    var target = parseFloat(el.dataset.target);
    var suffix = el.dataset.suffix || '';
    var decimal = parseInt(el.dataset.decimal) || 0;
    var duration = 2000;
    var start = 0;
    var startTime = null;

    function step(timestamp) {
      if (!startTime) startTime = timestamp;
      var progress = Math.min((timestamp - startTime) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3);
      var current = eased * target;
      if (decimal > 0) {
        el.textContent = current.toFixed(decimal) + suffix;
      } else {
        el.textContent = Math.floor(current).toLocaleString('id-ID') + suffix;
      }
      if (progress < 1) requestAnimationFrame(step);
    }
    el.dataset.animated = 'true';
    requestAnimationFrame(step);
  });
}

// Promo Carousel
var promoPos = 0;
function movePromo(dir) {
  var track = document.getElementById('promoTrack');
  var cards = track.children;
  var cardWidth = cards[0].offsetWidth + 20;
  var visibleCards = window.innerWidth > 880 ? 3 : window.innerWidth > 680 ? 2 : 1;
  var maxPos = Math.max(0, cards.length - visibleCards);
  promoPos = Math.max(0, Math.min(promoPos + dir, maxPos));
  track.style.transform = 'translateX(-' + (promoPos * cardWidth) + 'px)';
}

// Scroll Animation
function handleScroll() {
  document.querySelectorAll('.scroll-animate').forEach(function(el) {
    var rect = el.getBoundingClientRect();
    if (rect.top < window.innerHeight * 0.85) {
      el.classList.add('is-visible');
      animateCounters();
    }
  });
}

document.addEventListener('DOMContentLoaded', function() {
  handleScroll();
  window.addEventListener('scroll', handleScroll, { passive: true });
});
</script>
@endsection
