@extends('frontend.layout')

@section('title', 'Daftar Bengkel - OtoGap')

@section('content')
<!-- Hero Section -->
<section class="hero hero--compact">
  <div class="hero__bg" aria-hidden="true" />
  <div class="container">
    <p class="eyebrow eyebrow--light">Cari & Bandingkan</p>
    <h1>Daftar Bengkel di Sekitarmu</h1>
    <p class="hero__sub">Gunakan filter di samping untuk menemukan bengkel yang paling sesuai kebutuhanmu.</p>
    <form class="searchbar searchbar--small" method="GET" action="{{ route('workshops.index') }}">
      <div class="searchbar__field">
        <span class="searchbar__icon">📍</span>
        <input
          type="text"
          name="lokasi"
          placeholder="Cari lokasi atau nama bengkel"
          value="{{ request('lokasi') }}"
        />
      </div>
      <div class="searchbar__divider" />
      <div class="searchbar__field">
        <span class="searchbar__icon">🔧</span>
        <input
          type="text"
          name="layanan"
          placeholder="Layanan yang dibutuhkan"
          value="{{ request('layanan') }}"
        />
      </div>
      <button type="submit" class="btn btn--primary searchbar__btn">Cari</button>
    </form>
  </div>
</section>

<section class="container section listing">
  <aside class="filterbox">
    <h3>Filter</h3>

    <form method="GET" action="{{ route('workshops.index') }}">
      @if(request('lokasi'))
        <input type="hidden" name="lokasi" value="{{ request('lokasi') }}">
      @endif
      @if(request('layanan'))
        <input type="hidden" name="layanan" value="{{ request('layanan') }}">
      @endif

      <div class="filtergroup">
        <label>Rentang Harga</label>
        <div class="pricefields">
          <input
            type="number"
            name="min_price"
            placeholder="Min"
            value="{{ request('min_price') }}"
          />
          <span>—</span>
          <input
            type="number"
            name="max_price"
            placeholder="Maks"
            value="{{ request('max_price') }}"
          />
        </div>
        @error('min_price')
          <div class="field-error">{{ $message }}</div>
        @enderror
      </div>

      <div class="filtergroup">
        <label>Jenis Kendaraan</label>
        <div class="checklist">
          @foreach(['mobil' => 'Mobil', 'motor' => 'Motor', 'khusus' => 'Layanan Khusus'] as $key => $label)
            <label>
              <input
                type="checkbox"
                name="jenis[]"
                value="{{ $key }}"
                {{ in_array($key, request('jenis', [])) ? 'checked' : '' }}
              />
              {{ $label }}
            </label>
          @endforeach
        </div>
      </div>

      <div class="filtergroup">
        <label>Rating Minimal</label>
        <div class="chip-group" id="ratingChips">
          @foreach([4.5, 4.0, 3.0] as $rating)
            <a href="{{ route('workshops.index', array_merge(request()->query(), ['rating_min' => $rating])) }}" 
               class="chip {{ request('rating_min') == $rating ? 'is-active' : '' }}">
              {{ $rating === 3.0 ? 'Semua' : $rating.'+' }}
            </a>
          @endforeach
        </div>
      </div>

      <button type="submit" class="btn btn--outline btn--full">Terapkan Filter</button>
      <a href="{{ route('workshops.index') }}" class="btn btn--outline btn--full" style="margin-top: 8px;">Reset Filter</a>
    </form>
  </aside>

  <div class="listing__results">
    <div class="listing__head">
      <p id="resultCount">Menampilkan {{ $workshops->count() }} bengkel terdekat</p>
      <select onchange="window.location.href=this.value">
        <option value="{{ route('workshops.index', array_merge(request()->query(), ['sort' => 'rekomendasi'])) }}" {{ request('sort') == 'rekomendasi' ? 'selected' : '' }}>Rekomendasi</option>
        <option value="{{ route('workshops.index', array_merge(request()->query(), ['sort' => 'rating'])) }}" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
        <option value="{{ route('workshops.index', array_merge(request()->query(), ['sort' => 'harga'])) }}" {{ request('sort') == 'harga' ? 'selected' : '' }}>Harga Terendah</option>
      </select>
    </div>

    @if($workshops->count() > 0)
      <div class="card-list">
        @foreach($workshops as $workshop)
          <article class="bengkel-card">
            <img class="bengkel-card__img" src="{{ $workshop->image_url ?? asset('images/default-workshop.jpg') }}" alt="{{ $workshop->name }}" loading="lazy" />
            <div class="bengkel-card__body">
              <div class="bengkel-card__top">
                <div>
                  <span class="bengkel-card__name">{{ $workshop->name }}</span>
                  @if($workshop->is_verified)
                    <span class="badge-verified">✓ Terverifikasi</span>
                  @endif
                </div>
              </div>
              <div class="bengkel-card__rating">
                ★ <strong>{{ number_format($workshop->avg_rating, 1) }}</strong>
                <span>· {{ $workshop->reviews_count }} ulasan</span>
                <span>· 📍 {{ $workshop->location }}</span>
              </div>
              <p class="bengkel-card__desc">{{ Str::limit($workshop->description, 150) }}</p>
              <div class="bengkel-card__actions">
                <span class="bengkel-card__price">Mulai Rp{{ number_format($workshop->min_price ?? 0, 0, ',', '.') }}</span>
                <a href="{{ route('workshops.show', $workshop->slug) }}" class="btn btn--outline btn--sm">Detail</a>
                <a href="{{ route('bookings.create', ['workshop_id' => $workshop->id]) }}" class="btn btn--primary btn--sm">Booking</a>
              </div>
            </div>
          </article>
        @endforeach
      </div>

      @if($workshops->hasPages())
        <div class="pagination">
          {{ $workshops->links() }}
        </div>
      @endif
    @else
      <div class="empty-state">
        <div class="empty-state__icon">🔍</div>
        <h3>Tidak ada bengkel yang ditemukan</h3>
        <p>Coba ubah filter atau kata kunci pencarian Anda.</p>
      </div>
    @endif
  </div>
</section>
@endsection