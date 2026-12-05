@extends('layouts.app')
@section('title', 'Bantuan Darurat Jalan (SOS)')

@section('content')
<section class="page-header" style="background:var(--charcoal-900);color:#FFFFFF;border-bottom-color:var(--charcoal-700);">
  <div class="container">
    <div class="page-header__kicker" style="background:rgba(217, 78, 31, 0.22);color:#FDBA8C;border-color:rgba(217, 78, 31, 0.4);">
      <i data-lucide="siren" class="icon-sm"></i>
      <span>Layanan Darurat Jalan</span>
    </div>
    <h1 style="color:#FFFFFF;">Bantuan Bengkel &amp; Mekanik Darurat</h1>
    <p style="color:#B4B8C4;">Kendaraan mogok, ban pecah, aki drop, atau rem bermasalah? Deteksi lokasi GPS Anda dan kirim titik koordinat langsung ke bengkel terdekat.</p>
  </div>
</section>

<section class="container section">
  <div class="card" style="padding:22px;margin-bottom:24px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:14px;">
      <div>
        <strong style="font-size:1rem;">1. Pilih Keluhan Darurat</strong>
        <p style="font-size:0.84rem;color:var(--ink-secondary);margin-top:2px;">Pesan WhatsApp akan terisi otomatis dengan keluhan dan koordinat lokasi Anda.</p>
      </div>
      <button type="button" class="btn btn--primary btn--sm" id="detectSosGpsBtn" onclick="detectSosLocation()">
        <i data-lucide="crosshair" class="icon-sm"></i>
        <span>Deteksi Lokasi GPS Saya</span>
      </button>
    </div>

    @php
      $issues = [
        'mogok' => 'Mesin Mogok',
        'ban' => 'Ban Bocor / Pecah',
        'aki' => 'Aki Drop / Kelistrikan',
        'rem' => 'Rem Bermasalah',
        'derek' => 'Butuh Derek / Towing',
      ];
    @endphp
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      @foreach($issues as $key => $label)
        <a href="{{ route('emergency.index', array_filter(['issue' => $key, 'lat' => $lat, 'lng' => $lng])) }}" class="chip-btn {{ $issue === $key ? 'is-active' : '' }}">
          {{ $label }}
        </a>
      @endforeach
    </div>

    @if($hasLocation)
      <div class="alert alert--success" style="margin-top:14px;margin-bottom:0;">
        Koordinat aktif: <strong class="tabular-nums">{{ number_format((float) $lat, 5) }}, {{ number_format((float) $lng, 5) }}</strong> — Menampilkan bengkel terdekat dari lokasi Anda.
      </div>
    @endif
  </div>

  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px;">
    <h2 class="section-heading" style="margin-bottom:0;"><i data-lucide="map-pin" class="icon" style="color:var(--accent);"></i> Bengkel Rekomendasi Terdekat</h2>
    <a href="{{ route('workshops.index') }}" class="link-action" style="font-size:0.86rem;">Buka Peta Lengkap</a>
  </div>

  <div style="display:flex;flex-direction:column;gap:14px;">
    @forelse($workshops as $w)
      @php
        $distKm = ($hasLocation && $w->distance_km !== null) ? round((float) $w->distance_km, 1) : null;
        $isOpen = $w->isOpenNow();
        $issueLabel = $issues[$issue] ?? 'Kendaraan Darurat';
        $mapsPin = $hasLocation ? "https://maps.google.com/?q={$lat},{$lng}" : '';
        $waText = rawurlencode("DARURAT {$issueLabel} - Halo {$w->name}, saya membutuhkan bantuan mekanik segera." . ($mapsPin ? " Lokasi GPS saya: {$mapsPin}" : ''));
        $waPhone = $w->phone ? preg_replace('/[^0-9]/', '', (string) $w->phone) : '';
        if ($waPhone && str_starts_with($waPhone, '0')) {
            $waPhone = '62' . substr($waPhone, 1);
        }
      @endphp
      <article class="card" style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
        <div style="display:flex;gap:14px;align-items:center;min-width:260px;flex:1;">
          <img src="{{ $w->image_url }}" alt="{{ $w->name }}" style="width:76px;height:68px;border-radius:10px;object-fit:cover;flex-shrink:0;">
          <div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <a href="{{ route('workshops.show', $w->slug) }}" style="font-weight:700;font-size:1.05rem;">{{ $w->name }}</a>
              <span class="pill {{ $isOpen ? 'pill--open' : 'pill--closed' }}">{{ $isOpen ? 'Buka Sekarang' : 'Tutup' }}</span>
              @if($distKm !== null)
                <span class="pill pill--distance tabular-nums">{{ number_format($distKm, 1, ',', '.') }} km</span>
              @endif
            </div>
            <p style="font-size:0.86rem;color:var(--ink-secondary);margin-top:4px;">{{ $w->address }}@if($w->location), {{ $w->location }}@endif</p>
            @if($w->phone)
              <p class="tabular-nums" style="font-size:0.82rem;color:var(--ink-muted);margin-top:2px;">Telp/WA: {{ $w->phone }}</p>
            @endif
          </div>
        </div>

        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          @if($waPhone)
            <a href="https://wa.me/{{ $waPhone }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn--whatsapp btn--sm">
              <i data-lucide="message-circle" class="icon-sm"></i>
              <span>Kirim Lokasi ke WA</span>
            </a>
          @endif
          @if($w->latitude && $w->longitude)
            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $w->latitude }},{{ $w->longitude }}" target="_blank" rel="noopener" class="btn btn--outline btn--sm">
              <i data-lucide="navigation-2" class="icon-sm"></i>
              <span>Arah</span>
            </a>
          @endif
          <a href="{{ route('workshops.show', $w->slug) }}" class="btn btn--primary btn--sm">Detail</a>
        </div>
      </article>
    @empty
      <div class="empty-state">
        <div class="empty-state__icon"><i data-lucide="map-pin-off" class="icon"></i></div>
        <h3>Belum Ada Bengkel Tersedia</h3>
        <p>Coba buka peta pencarian bengkel untuk jangkauan kota yang lebih luas.</p>
      </div>
    @endforelse
  </div>
</section>
@endsection

@section('scripts')
<script>
function detectSosLocation() {
  var btn = document.getElementById('detectSosGpsBtn');
  if (!navigator.geolocation) {
    if (window.showOtogapToast) window.showOtogapToast('Browser Anda tidak mendukung GPS.', 'error');
    return;
  }
  if (btn) btn.disabled = true;
  navigator.geolocation.getCurrentPosition(
    function(pos) {
      var url = new URL(window.location.href);
      url.searchParams.set('lat', pos.coords.latitude.toFixed(6));
      url.searchParams.set('lng', pos.coords.longitude.toFixed(6));
      window.location.href = url.toString();
    },
    function() {
      if (btn) btn.disabled = false;
      if (window.showOtogapToast) window.showOtogapToast('Izin lokasi ditolak atau gagal membaca GPS.', 'error');
    },
    { enableHighAccuracy: true, timeout: 10000 }
  );
}
</script>
@endsection
