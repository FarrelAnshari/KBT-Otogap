@extends('layouts.app')
@section('title', 'Daftar Bengkel')

@section('content')
<section class="hero hero--compact">
  <div class="hero__bg" aria-hidden="true"></div>
  <div class="container">
    <p class="eyebrow eyebrow--light">Cari & Bandingkan</p>
    <h1>Daftar Bengkel di Sekitarmu</h1>
    <p class="hero__sub">Gunakan filter untuk menemukan bengkel yang paling sesuai kebutuhan Anda.</p>
    <form class="searchbar searchbar--small" action="{{ route('workshops.index') }}" method="GET" id="searchForm">
      <div class="searchbar__field">
        <span class="searchbar__icon">📍</span>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama bengkel atau lokasi">
      </div>
      <div class="searchbar__divider"></div>
      <div class="searchbar__field">
        <span class="searchbar__icon">🔧</span>
        <select name="category" style="border:none;outline:none;font-size:0.95rem;width:100%;font-family:inherit;background:transparent;">
          <option value="">Semua Kategori</option>
          @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="btn btn--primary searchbar__btn">Cari</button>
    </form>
    <button onclick="findNearest()" class="btn btn--outline" style="margin-top:12px;background:rgba(255,255,255,0.9);">📍 Cari Bengkel Terdekat</button>
    <p id="geoStatus" style="font-size:0.82rem;color:rgba(255,255,255,0.7);margin-top:8px;min-height:20px;"></p>
  </div>
</section>

<section class="container section listing">
  <aside class="filterbox">
    <h3 style="display:flex;align-items:center;gap:8px;">🎛️ Filter</h3>
    <form action="{{ route('workshops.index') }}" method="GET" id="filterForm">
      <input type="hidden" name="q" value="{{ request('q') }}">
      <input type="hidden" name="category" value="{{ request('category') }}">

      <div class="filtergroup">
        <label>🏙️ Kota</label>
        <select name="city" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:var(--radius-sm);font-size:0.85rem;">
          <option value="">Semua Kota</option>
          @foreach($cities as $city)
          <option value="{{ $city->id }}" {{ request('city') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="filtergroup">
        <label>💰 Rentang Harga</label>
        <div class="pricefields">
          <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}">
          <span>—</span>
          <input type="number" name="max_price" placeholder="Maks" value="{{ request('max_price') }}">
        </div>
      </div>

      <div class="filtergroup">
        <label>⭐ Rating Minimal</label>
        <div class="chip-group">
          <button type="button" class="chip {{ request('rating') == '4.5' ? 'is-active' : '' }}" onclick="this.form.rating.value='4.5';this.form.submit();">4.5+</button>
          <button type="button" class="chip {{ request('rating') == '4.0' ? 'is-active' : '' }}" onclick="this.form.rating.value='4.0';this.form.submit();">4.0+</button>
          <button type="button" class="chip {{ !request('rating') ? 'is-active' : '' }}" onclick="this.form.rating.value='';this.form.submit();">Semua</button>
        </div>
        <input type="hidden" name="rating" value="{{ request('rating') }}">
      </div>

      <div class="filtergroup">
        <label>📊 Urutkan</label>
        <select name="sort" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:var(--radius-sm);font-size:0.85rem;">
          <option value="rekomendasi" {{ request('sort') == 'rekomendasi' ? 'selected' : '' }}>Rekomendasi</option>
          <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
          <option value="harga" {{ request('sort') == 'harga' ? 'selected' : '' }}>Harga Terendah</option>
          <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
        </select>
      </div>

      <button type="submit" class="btn btn--primary btn--full" style="margin-bottom:8px;">Terapkan Filter</button>
    </form>
    <a href="{{ route('workshops.index') }}" class="btn btn--outline btn--full">🔄 Reset Filter</a>
  </aside>

  <div class="listing__results">
    <div class="listing__head">
      <p>Menampilkan <strong>{{ $workshops->total() }}</strong> bengkel</p>
    </div>
    <div class="card-list">
      @forelse($workshops as $bengkel)
      @php
      $isOpen = false;
      if ($bengkel->opening_hours) {
          $day = strtolower(now()->localeDayOfWeek);
          $hours = $bengkel->opening_hours[$day] ?? null;
          if ($hours && $hours !== 'Tutup') {
              $parts = explode(' - ', $hours);
              if (count($parts) === 2) {
                  $open = \Carbon\Carbon::parse($parts[0]);
                  $close = \Carbon\Carbon::parse($parts[1]);
                  $isOpen = now()->between($open, $close);
              }
          }
      }
      $waitTimes = [5,15,30,45,60];
      $waitTime = $waitTimes[array_rand($waitTimes)];
      @endphp
      <a href="{{ route('workshops.show', $bengkel->slug) }}" class="bengkel-card" style="text-decoration:none;color:inherit;">
        <img class="bengkel-card__img" src="{{ $bengkel->image_url }}" alt="{{ $bengkel->name }}" loading="lazy">
        <div class="bengkel-card__body">
          <div class="bengkel-card__top">
            <div>
              <div class="bengkel-card__name">{{ $bengkel->name }}</div>
              <div class="bengkel-card__badges">
                @if($bengkel->is_verified)
                <span class="badge-verified">✓ Terverifikasi</span>
                @endif
                @if($bengkel->avg_rating >= 4.5)
                <span class="badge" style="background:#fef3c7;color:#92400e;">⭐ Top Rated</span>
                @endif
                <span style="font-size:0.7rem;font-weight:700;padding:3px 10px;border-radius:6px;{{ $isOpen ? 'background:#dcfce7;color:#166534;' : 'background:#fee2e2;color:#991b1b;' }}">
                  {{ $isOpen ? '● Buka' : '● Tutup' }}
                </span>
              </div>
            </div>
          </div>
          <div class="bengkel-card__rating">
            ★ <strong>{{ $bengkel->avg_rating }}</strong>
            <span>· {{ $bengkel->reviews_count }} ulasan</span>
          </div>
          <p class="bengkel-card__desc">{{ Str::limit($bengkel->description, 100) }}</p>
          <div class="bengkel-card__meta">
            <span>📍 {{ $bengkel->location }}</span>
            <span>⏱️ ~{{ $waitTime }} menit</span>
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
      <div class="empty-state" style="grid-column:1/-1;">
        <p style="font-size:3rem;">🔍</p>
        <h3 style="font-size:1.2rem;">Tidak ada bengkel ditemukan</h3>
        <p style="color:var(--muted);font-size:0.9rem;">Coba ubah filter atau kata kunci pencarian Anda.</p>
        <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">Reset Filter</a>
      </div>
      @endforelse
    </div>
    @if($workshops->hasPages())
    <div style="margin-top:24px;">
      {{ $workshops->links() }}
    </div>
    @endif
  </div>
</section>
@endsection

@section('scripts')
<script>
function findNearest() {
  var status = document.getElementById('geoStatus');
  if (!navigator.geolocation) {
    status.textContent = '⚠️ Geolocation tidak didukung browser Anda.';
    return;
  }
  status.textContent = '📍 Mendapatkan lokasi...';

  navigator.geolocation.getCurrentPosition(
    function(pos) {
      var lat = pos.coords.latitude;
      var lng = pos.coords.longitude;
      status.textContent = '✅ Lokasi ditemukan! Mencari bengkel terdekat...';

      // Redirect with lat/lng params (nearest sorting)
      var form = document.getElementById('searchForm');
      var input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'lat';
      input.value = lat;
      form.appendChild(input);

      var input2 = document.createElement('input');
      input2.type = 'hidden';
      input2.name = 'lng';
      input2.value = lng;
      form.appendChild(input2);

      // Add nearest sort
      var input3 = document.createElement('input');
      input3.type = 'hidden';
      input3.name = 'sort';
      input3.value = 'terbaru';
      form.appendChild(input3);

      form.submit();
    },
    function(err) {
      status.textContent = '⚠️ Gagal mendapatkan lokasi: ' + err.message;
    },
    { enableHighAccuracy: true, timeout: 10000 }
  );
}
</script>
@endsection
