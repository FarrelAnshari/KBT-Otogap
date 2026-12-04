@extends('layouts.app')
@section('title', 'Favorit Saya')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    <h1 style="font-size:1.8rem;">❤️ Bengkel Favorit</h1>
    <p class="subtitle">Daftar bengkel yang Anda simpan.</p>

    @if($favorites->count())
    <div class="card-list">
      @foreach($favorites as $fav)
      @if($fav->workshop)
      <div class="bengkel-card" id="fav-card-{{ $fav->id }}" style="transition:all .3s ease;">
        <img class="bengkel-card__img" src="{{ $fav->workshop->image_url }}" alt="{{ $fav->workshop->name }}">
        <div class="bengkel-card__body">
          <div class="bengkel-card__top">
            <div>
              <span class="bengkel-card__name">{{ $fav->workshop->name }}</span>
              @if($fav->workshop->is_verified)<span class="badge-verified">✓ Terverifikasi</span>@endif
            </div>
          </div>
          <div class="bengkel-card__rating">★ <strong>{{ $fav->workshop->avg_rating }}</strong> · {{ $fav->workshop->reviews_count ?? 0 }} ulasan · 📍 {{ $fav->workshop->location }}</div>
          <p class="bengkel-card__desc">{{ Str::limit($fav->workshop->description, 100) }}</p>
          <div class="bengkel-card__actions">
            <span class="bengkel-card__price">{{ $fav->workshop->min_price ? 'Mulai Rp' . number_format($fav->workshop->min_price, 0, ',', '.') : 'Hubungi' }}</span>
            <a href="{{ route('workshops.show', $fav->workshop->slug) }}" class="btn btn--outline btn--sm">Detail</a>
            <a href="{{ route('bookings.create', ['workshop_id' => $fav->workshop->id]) }}" class="btn btn--primary btn--sm">Booking</a>
            <button onclick="removeFav({{ $fav->id }})" class="btn btn--sm" style="background:#fee2e2;color:#991b1b;" title="Hapus dari favorit">🗑️</button>
          </div>
        </div>
      </div>
      @endif
      @endforeach
    </div>
    @else
    <div style="text-align:center;padding:80px 24px;background:#fff;border:1px solid var(--line);border-radius:var(--radius);">
      <div style="font-size:4rem;margin-bottom:16px;">❤️</div>
      <h3 style="font-size:1.3rem;margin-bottom:8px;">Belum ada bengkel favorit</h3>
      <p style="color:var(--muted);font-size:0.95rem;margin-bottom:24px;max-width:400px;margin-left:auto;margin-right:auto;">Simpan bengkel favorit Anda dari halaman detail bengkel. Cukup klik tombol hati ❤️ di bengkel yang Anda sukai.</p>
      <a href="{{ route('workshops.index') }}" class="btn btn--primary">🔍 Cari Bengkel Sekarang</a>
    </div>
    @endif
  </div>
</div>
@endsection

@section('scripts')
<script>
function removeFav(id) {
  if (!confirm('Yakin ingin menghapus dari favorit?')) return;

  fetch('{{ route('customer.favorites.toggle') }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({ workshop_id: 0 })
  }).then(function() {
    // Use form-based removal for reliability
    var form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('customer.favorites.toggle') }}';

    var csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = '{{ csrf_token() }}';
    form.appendChild(csrfInput);

    // Remove card with animation
    var card = document.getElementById('fav-card-' + id);
    if (card) {
      card.style.opacity = '0';
      card.style.transform = 'translateX(50px)';
      card.style.maxHeight = card.offsetHeight + 'px';
      setTimeout(function() { card.style.maxHeight = '0'; card.style.padding = '0'; card.style.margin = '0'; }, 300);
      setTimeout(function() { card.remove(); }, 500);
    }

    // Show toast
    showToast('Favorit berhasil dihapus.', 'success');
  });
}

function showToast(msg, type) {
  var toast = document.createElement('div');
  toast.className = 'toast toast--' + type;
  toast.innerHTML = '<span>' + (type === 'success' ? '✅' : '❌') + '</span> ' + msg;
  toast.style.position = 'fixed';
  toast.style.top = '84px';
  toast.style.right = '24px';
  toast.style.zIndex = '100';
  toast.style.padding = '14px 20px';
  toast.style.borderRadius = '10px';
  toast.style.fontSize = '0.9rem';
  toast.style.fontWeight = '500';
  toast.style.boxShadow = '0 8px 30px rgba(16,20,43,0.1)';
  toast.style.display = 'flex';
  toast.style.alignItems = 'center';
  toast.style.gap = '10px';
  document.body.appendChild(toast);

  setTimeout(function() {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(100px)';
    toast.style.transition = 'all .3s ease';
  }, 2500);
  setTimeout(function() { toast.remove(); }, 3000);
}
</script>
@endsection