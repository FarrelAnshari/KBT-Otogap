@extends('layouts.app')
@section('title', 'Favorit Saya')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Bengkel Favorit</h1>
        <p class="subtitle">Daftar bengkel tepercaya yang Anda simpan untuk akses cepat.</p>
      </div>
    </div>

    @if($favorites->count())
    <div class="workshop-grid" style="grid-template-columns:1fr;">
      @foreach($favorites as $fav)
      @if($fav->workshop)
      <article class="workshop-card" id="fav-card-{{ $fav->id }}">
        <img class="workshop-card__img" src="{{ $fav->workshop->image_url }}" alt="{{ $fav->workshop->name }}">
        <div class="workshop-card__body">
          <div class="workshop-card__top">
            <a href="{{ route('workshops.show', $fav->workshop->slug) }}" class="workshop-card__name">{{ $fav->workshop->name }}</a>
            <div class="workshop-card__badges">
              @if($fav->workshop->is_verified)
              <span class="pill pill--verified"><i data-lucide="badge-check" class="icon-sm"></i> Terverifikasi</span>
              @endif
            </div>
          </div>

          <div class="workshop-card__meta">
            <span class="workshop-card__rating tabular-nums">
              <i data-lucide="star" class="icon-sm"></i>
              {{ number_format($fav->workshop->avg_rating, 1) }}
              <span style="font-weight:500;color:var(--ink-muted);">({{ $fav->workshop->reviews_count }})</span>
            </span>
            <span style="display:inline-flex;align-items:center;gap:4px;">
              <i data-lucide="map-pin" class="icon-sm"></i>
              {{ $fav->workshop->location }}
            </span>
          </div>

          <p class="workshop-card__desc">{{ $fav->workshop->description }}</p>

          <div class="workshop-card__foot">
            <span class="workshop-card__price tabular-nums">
              {{ $fav->workshop->min_price ? 'Mulai Rp' . number_format($fav->workshop->min_price, 0, ',', '.') : 'Cek daftar layanan' }}
            </span>
            <div class="workshop-card__actions">
              <a href="{{ route('workshops.show', $fav->workshop->slug) }}" class="btn btn--outline btn--sm">Detail</a>
              <a href="{{ route('bookings.create', ['workshop_id' => $fav->workshop->id]) }}" class="btn btn--primary btn--sm">Booking</a>
              <button type="button" onclick="removeFav({{ $fav->id }}, {{ $fav->workshop->id }})" class="btn btn--danger-soft btn--sm" aria-label="Hapus dari favorit">
                <i data-lucide="trash-2" class="icon-sm"></i>
              </button>
            </div>
          </div>
        </div>
      </article>
      @endif
      @endforeach
    </div>
    @else
    <div class="empty-state">
      <div class="empty-state__icon"><i data-lucide="heart" class="icon"></i></div>
      <h3>Belum ada bengkel favorit</h3>
      <p>Simpan bengkel yang Anda sukai dari halaman detail bengkel agar mudah diakses kembali.</p>
      <a href="{{ route('workshops.index') }}" class="btn btn--primary">Cari Bengkel Sekarang</a>
    </div>
    @endif
  </div>
</div>
@endsection

@section('scripts')
<script>
function removeFav(favId, workshopId) {
  if (!confirm('Hapus bengkel ini dari daftar favorit?')) return;

  fetch('{{ route('customer.favorites.toggle') }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({ workshop_id: workshopId })
  })
  .then(function(r) { return r.json(); })
  .then(function(data) {
    var card = document.getElementById('fav-card-' + favId);
    if (card) {
      card.style.opacity = '0';
      card.style.transition = 'opacity 220ms ease';
      setTimeout(function() { card.remove(); }, 240);
    }
    window.showOtogapToast(data.message || 'Dihapus dari favorit.', 'success');
  })
  .catch(function() {
    window.showOtogapToast('Gagal menghapus favorit.', 'error');
  });
}
</script>
@endsection
