@extends('layouts.app')
@section('title', 'Promo Servis')

@section('content')
<section class="page-header">
  <div class="container">
    <div class="page-header__kicker">
      <i data-lucide="tag" class="icon-sm"></i>
      <span>Penawaran Spesial</span>
    </div>
    <h1>Kode Promo Servis OtoGap</h1>
    <p>Salin kode promo yang tersedia dan masukkan saat halaman checkout booking untuk langsung menikmati potongan tarif.</p>
  </div>
</section>

<section class="container section">
  @if($promos->count())
    <div class="grid-3">
      @foreach($promos as $promo)
        <article class="card" style="display:flex;flex-direction:column;justify-content:space-between;gap:16px;">
          <div>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
              <span class="badge badge--accent tabular-nums" style="font-family:var(--font-mono);font-size:0.9rem;letter-spacing:0.04em;padding:6px 12px;">
                {{ $promo->code }}
              </span>
              @if($promo->first_booking_only)
                <span class="badge badge--gray">Pengguna Baru</span>
              @else
                <span class="badge badge--green">Aktif</span>
              @endif
            </div>

            <h2 style="font-size:1.12rem;margin-bottom:6px;line-height:1.35;">{{ $promo->title }}</h2>

            <div class="tabular-nums" style="font-size:0.86rem;color:var(--ink-secondary);display:flex;flex-direction:column;gap:4px;margin-top:10px;">
              <div>
                <strong>Potongan:</strong>
                @if($promo->discount_type === 'percent')
                  {{ $promo->discount_value }}%
                  @if($promo->max_discount)
                    (maks. Rp{{ number_format($promo->max_discount, 0, ',', '.') }})
                  @endif
                @else
                  Rp{{ number_format($promo->discount_value, 0, ',', '.') }}
                @endif
              </div>
              <div>
                <strong>Minimal Transaksi:</strong>
                {{ $promo->min_subtotal > 0 ? 'Rp' . number_format($promo->min_subtotal, 0, ',', '.') : 'Tanpa minimum' }}
              </div>
              @if($promo->usage_limit)
                <div>
                  <strong>Kuota Tersisa:</strong>
                  {{ max(0, $promo->usage_limit - $promo->used_count) }} pemakaian
                </div>
              @endif
              @if($promo->expires_at)
                <div>
                  <strong>Berlaku s/d:</strong>
                  {{ $promo->expires_at->format('d M Y') }}
                </div>
              @endif
            </div>
          </div>

          <div style="display:flex;gap:8px;padding-top:12px;border-top:1px solid var(--border-crisp);">
            <button type="button" class="btn btn--outline btn--sm" style="flex:1;" onclick="copyPromoCode({{ \Illuminate\Support\Js::from($promo->code) }})">
              <i data-lucide="copy" class="icon-sm"></i>
              <span>Salin Kode</span>
            </button>
            <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm" style="flex:1;">
              <span>Cari Bengkel</span>
            </a>
          </div>
        </article>
      @endforeach
    </div>
  @else
    <div class="empty-state">
      <div class="empty-state__icon"><i data-lucide="tag" class="icon"></i></div>
      <h3>Belum Ada Promo Aktif</h3>
      <p>Pantau terus halaman ini atau daftarkan email Anda di footer untuk kabar promo servis terbaru.</p>
      <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">Jelajahi Bengkel</a>
    </div>
  @endif
</section>
@endsection

@section('scripts')
<script>
function copyPromoCode(code) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(code).then(function() {
      if (window.showOtogapToast) {
        window.showOtogapToast('Kode promo ' + code + ' disalin ke clipboard.', 'success');
      }
    }).catch(function() {
      if (window.showOtogapToast) {
        window.showOtogapToast('Kode promo: ' + code, 'success');
      }
    });
  } else if (window.showOtogapToast) {
    window.showOtogapToast('Kode promo: ' + code, 'success');
  }
}
</script>
@endsection
