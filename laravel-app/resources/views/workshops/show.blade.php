@extends('layouts.app')
@section('title', $workshop->name)
@section('body_class', 'has-mobile-booking-bar')

@php
$lat = $workshop->latitude ?? null;
$lng = $workshop->longitude ?? null;
$hasCoordinates = $lat !== null && $lng !== null;
$isOpen = $workshop->isOpenNow();
$dayLabels = [
    'monday' => 'Senin', 'senin' => 'Senin',
    'tuesday' => 'Selasa', 'selasa' => 'Selasa',
    'wednesday' => 'Rabu', 'rabu' => 'Rabu',
    'thursday' => 'Kamis', 'kamis' => 'Kamis',
    'friday' => 'Jumat', 'jumat' => 'Jumat',
    'saturday' => 'Sabtu', 'sabtu' => 'Sabtu',
    'sunday' => 'Minggu', 'minggu' => 'Minggu',
];
$todayIdx = now()->dayOfWeek;
$todayKeys = [
    0 => ['sunday', 'minggu'],
    1 => ['monday', 'senin'],
    2 => ['tuesday', 'selasa'],
    3 => ['wednesday', 'rabu'],
    4 => ['thursday', 'kamis'],
    5 => ['friday', 'jumat'],
    6 => ['saturday', 'sabtu'],
][$todayIdx] ?? [];
@endphp

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection

@section('content')
<section class="container section" style="padding-top:28px;">
  <nav aria-label="Breadcrumb" style="display:flex;align-items:center;gap:8px;font-size:0.85rem;color:var(--ink-muted);margin-bottom:18px;">
    <a href="{{ route('home') }}" class="link-muted">Beranda</a>
    <i data-lucide="chevron-right" class="icon-sm"></i>
    <a href="{{ route('workshops.index') }}" class="link-muted">Bengkel</a>
    <i data-lucide="chevron-right" class="icon-sm"></i>
    <span style="color:var(--ink-primary);font-weight:600;">{{ $workshop->name }}</span>
  </nav>

  {{-- Photo Gallery --}}
  @php $galleryImages = $workshop->gallery_urls; @endphp
  <div class="detail-gallery">
    <div class="detail-gallery__main">
      <img id="mainGalleryImg" src="{{ $workshop->image_url }}" alt="Foto utama {{ $workshop->name }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1625047509248-ec889cbff17f?q=80&w=800&auto=format&fit=crop';">
    </div>
    <div class="detail-gallery__thumbs">
      @foreach($galleryImages as $idx => $gi)
      <button type="button" class="detail-gallery__thumb {{ $idx === 0 ? 'is-active' : '' }}" onclick="switchGallery('{{ $gi }}', this)" aria-label="Lihat foto {{ $idx + 1 }}">
        <img src="{{ $gi }}" alt="Galeri {{ $workshop->name }} {{ $idx + 1 }}" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?q=80&w=800&auto=format&fit=crop';">
      </button>
      @endforeach
    </div>
  </div>

  <div class="detail-layout">
    <div>
      {{-- Header Info --}}
      <div class="detail-panel">
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:10px;">
          @if($workshop->is_verified)
          <span class="pill pill--verified">
            <i data-lucide="badge-check" class="icon-sm"></i> Terverifikasi
          </span>
          @endif
          <span class="pill {{ $isOpen ? 'pill--open' : 'pill--closed' }}">
            {{ $isOpen ? 'Buka Sekarang' : 'Tutup' }}
          </span>
          @if($workshop->today_hours)
          <span class="pill pill--neutral tabular-nums">
            <i data-lucide="clock" class="icon-sm"></i> Hari ini: {{ $workshop->today_hours }}
          </span>
          @endif
        </div>

        <h1 style="font-size:clamp(1.55rem,3vw,2rem);margin-bottom:10px;">{{ $workshop->name }}</h1>

        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px;">
          <div style="display:inline-flex;align-items:center;gap:4px;color:var(--star);">
            @for($i = 1; $i <= 5; $i++)
              <i data-lucide="star" class="icon-sm" style="{{ $i <= round($workshop->avg_rating) ? 'fill:currentColor;' : 'opacity:0.25;' }}"></i>
            @endfor
          </div>
          <span class="tabular-nums" style="font-weight:700;">{{ number_format($workshop->avg_rating, 1) }}</span>
          <span style="color:var(--ink-secondary);font-size:0.9rem;">({{ $workshop->reviews_count }} ulasan)</span>
          <span id="liveDistanceBadge" class="pill pill--distance tabular-nums" style="display:none;"></span>
        </div>

        <p style="color:var(--ink-secondary);line-height:1.7;margin-bottom:18px;">{{ $workshop->description }}</p>

        <div class="info-grid">
          <div class="info-tile">
            <div class="info-tile__label"><i data-lucide="map-pin" class="icon-sm"></i> Alamat</div>
            <div class="info-tile__val">{{ $workshop->address }}@if($workshop->location), {{ $workshop->location }}@endif</div>
          </div>
          <div class="info-tile">
            <div class="info-tile__label"><i data-lucide="phone" class="icon-sm"></i> Telepon</div>
            <div class="info-tile__val tabular-nums">
              @if($workshop->phone)
              <a href="tel:{{ $workshop->phone }}" style="color:var(--accent);">{{ $workshop->phone }}</a>
              @else
              -
              @endif
            </div>
          </div>
        </div>
      </div>

      {{-- Jam Operasional --}}
      @if($workshop->opening_hours)
      @php
        $normalizedHours = [];
        foreach ($workshop->opening_hours as $k => $v) {
            $normalizedHours[strtolower(trim((string) $k))] = $v;
        }
        $orderedDays = [
            ['keys' => ['senin', 'monday'], 'label' => 'Senin'],
            ['keys' => ['selasa', 'tuesday'], 'label' => 'Selasa'],
            ['keys' => ['rabu', 'wednesday'], 'label' => 'Rabu'],
            ['keys' => ['kamis', 'thursday'], 'label' => 'Kamis'],
            ['keys' => ['jumat', 'friday'], 'label' => 'Jumat'],
            ['keys' => ['sabtu', 'saturday'], 'label' => 'Sabtu'],
            ['keys' => ['minggu', 'sunday'], 'label' => 'Minggu'],
        ];
      @endphp
      <div class="detail-panel">
        <h2><i data-lucide="clock" class="icon" style="color:var(--accent);"></i> Jam Operasional</h2>
        <div class="hours-list">
          @foreach($orderedDays as $dayDef)
          @php
            $hoursVal = null;
            foreach ($dayDef['keys'] as $k) {
                if (isset($normalizedHours[$k])) {
                    $hoursVal = $normalizedHours[$k];
                    break;
                }
            }
            $isTodayRow = count(array_intersect($dayDef['keys'], $todayKeys)) > 0;
          @endphp
          @if($hoursVal !== null)
          <div class="hours-row {{ $isTodayRow ? 'is-today' : '' }}">
            <span>{{ $dayDef['label'] }} @if($isTodayRow)(Hari ini)@endif</span>
            <span class="tabular-nums" style="color:{{ strcasecmp($hoursVal, 'Tutup') === 0 ? 'var(--ink-muted)' : 'var(--ink-primary)' }};font-weight:600;">{{ $hoursVal }}</span>
          </div>
          @endif
          @endforeach
        </div>
      </div>
      @endif

      {{-- Peta Lokasi --}}
      <div class="detail-panel">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
          <h2 style="margin-bottom:0;"><i data-lucide="map-pinned" class="icon" style="color:var(--accent);"></i> Lokasi di Peta</h2>
          @if($hasCoordinates)
          <button type="button" class="btn btn--outline btn--sm" onclick="computeDistanceFromMe()">
            <i data-lucide="navigation" class="icon-sm" style="color:var(--accent);"></i>
            <span>Hitung Jarak dari Saya</span>
          </button>
          @endif
        </div>

        @if($hasCoordinates)
        <div id="workshopMap" style="height:310px;border-radius:var(--radius-sm);overflow:hidden;border:1px solid var(--border-crisp);"></div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:12px;">
          <a href="https://www.google.com/maps/dir/?api=1&destination={{ $lat }},{{ $lng }}" target="_blank" rel="noopener" class="btn btn--charcoal btn--sm">
            <i data-lucide="navigation-2" class="icon-sm"></i>
            <span>Rute Google Maps</span>
          </a>
          <a href="https://waze.com/ul?ll={{ $lat }},{{ $lng }}&navigate=yes" target="_blank" rel="noopener" class="btn btn--outline btn--sm">
            <i data-lucide="compass" class="icon-sm"></i>
            <span>Buka di Waze</span>
          </a>
          <span class="tabular-nums" style="font-size:0.8rem;color:var(--ink-muted);margin-left:auto;">{{ number_format($lat, 5) }}, {{ number_format($lng, 5) }}</span>
        </div>
        @else
        <div class="empty-state" style="padding:36px 20px;">
          <div class="empty-state__icon"><i data-lucide="map-pin-off" class="icon"></i></div>
          <h3>Koordinat peta belum diatur</h3>
          <p style="margin-bottom:0;">Pemilik bengkel dapat mengatur titik peta melalui menu Edit Bengkel.</p>
        </div>
        @endif
      </div>

      {{-- Daftar Layanan --}}
      <div class="detail-panel">
        <h2><i data-lucide="wrench" class="icon" style="color:var(--accent);"></i> Daftar Layanan &amp; Harga</h2>
        @if($workshop->services->count())
        <div style="display:flex;flex-direction:column;gap:10px;">
          @foreach($workshop->services as $service)
          <div class="service-row">
            <div>
              <div style="font-weight:700;font-size:0.96rem;">{{ $service->name }}</div>
              <div style="font-size:0.82rem;color:var(--ink-secondary);margin-top:2px;">
                {{ $service->serviceCategory->name ?? 'Umum' }} · <span style="text-transform:capitalize;">{{ $service->vehicle_type }}</span>
              </div>
            </div>
            <div style="text-align:right;flex-shrink:0;">
              <div class="tabular-nums" style="font-weight:700;color:var(--accent);font-size:0.98rem;">{{ $service->price_formatted }}</div>
            </div>
          </div>
          @endforeach
        </div>
        @else
        <p style="color:var(--ink-secondary);">Belum ada layanan terdaftar di bengkel ini.</p>
        @endif
      </div>

      {{-- Ulasan --}}
      <div class="detail-panel" id="review-section">
        <h2><i data-lucide="message-square" class="icon" style="color:var(--accent);"></i> Ulasan Pelanggan ({{ $workshop->reviews_count }})</h2>

        @auth
        @php
        $bookingId = request()->query('booking_id');
        $hasCompletedBooking = $workshop->bookings()->where('user_id', auth()->id())->where('status', 'completed')->exists();
        $showReviewForm = $isFavorited || $hasCompletedBooking || $bookingId;
        @endphp

        @if($showReviewForm)
        <div style="background:var(--surface-page);border:1px solid var(--border-crisp);border-radius:var(--radius-sm);padding:18px;margin-bottom:18px;">
          <h3 style="margin-bottom:12px;font-size:0.98rem;">Tulis Ulasan Anda</h3>
          <form method="POST" action="{{ route('reviews.store') }}" class="auth-form">
            @csrf
            <input type="hidden" name="workshop_id" value="{{ $workshop->id }}">
            @if($bookingId)
            <input type="hidden" name="booking_id" value="{{ $bookingId }}">
            @elseif($hasCompletedBooking)
            <input type="hidden" name="booking_id" value="{{ $workshop->bookings()->where('user_id', auth()->id())->where('status', 'completed')->first()->id }}">
            @endif
            <div class="form-group">
              <label>Rating</label>
              <div class="star-rating" style="display:flex;gap:6px;">
                @for($i = 1; $i <= 5; $i++)
                <button type="button" class="star" data-rating="{{ $i }}" aria-label="Beri {{ $i }} bintang" style="background:none;border:0;font-size:1.75rem;line-height:1;color:#D1D5DB;cursor:pointer;">★</button>
                @endfor
                <input type="hidden" name="rating" id="ratingInput" value="0" required>
              </div>
            </div>
            <div class="form-group">
              <label for="reviewComment">Komentar *</label>
              <textarea id="reviewComment" name="comment" rows="3" placeholder="Bagikan pengalaman servis Anda di {{ $workshop->name }}..." required></textarea>
            </div>
            <button type="submit" class="btn btn--primary btn--sm" style="width:fit-content;">Kirim Ulasan</button>
          </form>
        </div>
        @endif
        @endauth

        @if($workshop->reviews->count())
        <div style="display:flex;flex-direction:column;gap:12px;">
          @foreach($workshop->reviews as $review)
          <div style="padding:16px;border:1px solid var(--border-crisp);border-radius:var(--radius-sm);">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:8px;">
              <div style="display:flex;align-items:center;gap:10px;">
                <div class="testimonial-card__avatar" style="width:36px;height:36px;font-size:0.84rem;">{{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}</div>
                <div>
                  <div style="font-weight:700;font-size:0.92rem;">{{ $review->user->name ?? 'Pelanggan' }}</div>
                  <div style="display:flex;gap:2px;color:var(--star);">
                    @for($i = 1; $i <= 5; $i++)
                      <i data-lucide="star" class="icon-sm" style="width:13px;height:13px;{{ $i <= $review->rating ? 'fill:currentColor;' : 'opacity:0.25;' }}"></i>
                    @endfor
                  </div>
                </div>
              </div>
              <span style="color:var(--ink-muted);font-size:0.8rem;">{{ $review->created_at->diffForHumans() }}</span>
            </div>
            @if($review->comment)
            <p style="color:var(--ink-secondary);font-size:0.9rem;line-height:1.55;">{{ $review->comment }}</p>
            @endif
            @auth
              @if((int) $review->user_id === (int) auth()->id())
                <div style="margin-top:10px;display:flex;align-items:flex-start;gap:8px;flex-wrap:wrap;">
                  <details style="flex:1;min-width:220px;">
                    <summary class="btn btn--outline btn--sm" style="list-style:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                      <i data-lucide="pencil" class="icon-sm"></i>
                      <span>Edit Ulasan</span>
                    </summary>
                    <form action="{{ route('reviews.update', $review->id) }}" method="POST" class="auth-form" style="margin-top:10px;padding:12px;border:1px solid var(--border-crisp);border-radius:var(--radius-sm);background:var(--surface-muted);">
                      @csrf
                      @method('PUT')
                      <div class="form-group" style="margin-bottom:8px;">
                        <label>Rating</label>
                        <select name="rating" required>
                          @for($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" {{ (int) $review->rating === $r ? 'selected' : '' }}>{{ $r }} Bintang</option>
                          @endfor
                        </select>
                      </div>
                      <div class="form-group" style="margin-bottom:8px;">
                        <label>Komentar</label>
                        <textarea name="comment" rows="2" maxlength="1000" required>{{ $review->comment }}</textarea>
                      </div>
                      <button type="submit" class="btn btn--primary btn--sm">Simpan Perubahan</button>
                    </form>
                  </details>
                  <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan Anda ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn--danger-soft btn--sm">
                      <i data-lucide="trash-2" class="icon-sm"></i>
                      <span>Hapus</span>
                    </button>
                  </form>
                </div>
              @endif
            @endauth
            @if($review->workshop_reply)
            <div style="margin-top:10px;padding:10px 14px;border-radius:10px;background:var(--surface-muted);border-left:3px solid var(--accent);">
              <div style="font-size:0.78rem;font-weight:700;color:var(--ink-primary);margin-bottom:3px;">
                Balasan {{ $workshop->name }}
                @if($review->replied_at)
                  <span style="font-weight:400;color:var(--ink-muted);margin-left:6px;">· {{ $review->replied_at->diffForHumans() }}</span>
                @endif
              </div>
              <p style="margin:0;color:var(--ink-secondary);font-size:0.86rem;line-height:1.5;">{{ $review->workshop_reply }}</p>
            </div>
            @endif
          </div>
          @endforeach
        </div>
        @else
        <div class="empty-state" style="padding:32px 20px;">
          <div class="empty-state__icon"><i data-lucide="star" class="icon"></i></div>
          <h3>Belum ada ulasan</h3>
          <p style="margin-bottom:0;">Jadilah yang pertama memberikan ulasan setelah servis selesai.</p>
        </div>
        @endif
      </div>
    </div>

    {{-- Sticky Sidebar --}}
    <aside class="detail-sidebar">
      <div class="detail-panel" style="margin-bottom:0;">
        <h3 style="margin-bottom:8px;">Pesan Servis Sekarang</h3>
        @if($workshop->min_price)
        <p style="color:var(--ink-secondary);font-size:0.92rem;margin-bottom:16px;">
          Harga layanan mulai dari <strong class="tabular-nums" style="color:var(--ink-primary);">Rp{{ number_format($workshop->min_price, 0, ',', '.') }}</strong>
        </p>
        @else
        <p style="color:var(--ink-secondary);font-size:0.92rem;margin-bottom:16px;">Pilih layanan dan tentukan jadwal kedatangan Anda.</p>
        @endif

        <div style="display:flex;flex-direction:column;gap:10px;">
          @auth
          <a href="{{ route('bookings.create', ['workshop_id' => $workshop->id]) }}" class="btn btn--primary btn--full btn--lg">
            <i data-lucide="calendar-plus" class="icon"></i>
            <span>Booking Sekarang</span>
          </a>
          <button type="button" onclick="toggleFav()" id="favBtn" class="btn btn--outline btn--full">
            <i data-lucide="heart" class="icon-sm" style="{{ $isFavorited ? 'fill:var(--accent);color:var(--accent);' : '' }}"></i>
            <span>{{ $isFavorited ? 'Hapus dari Favorit' : 'Simpan ke Favorit' }}</span>
          </button>
          @else
          <a href="{{ route('login') }}" class="btn btn--primary btn--full btn--lg">Masuk untuk Booking</a>
          @endauth

          @if($workshop->phone)
          <a href="https://wa.me/62{{ ltrim($workshop->phone, '0') }}?text=Halo%20{{ urlencode($workshop->name) }}%2C%20saya%20ingin%20bertanya%20tentang%20layanan" target="_blank" rel="noopener" class="btn btn--whatsapp btn--full">
            <i data-lucide="message-circle" class="icon-sm"></i>
            <span>Chat WhatsApp Bengkel</span>
          </a>
          @endif
        </div>
      </div>

      <div class="detail-panel" style="margin-bottom:0;">
        <p style="font-weight:700;font-size:0.9rem;margin-bottom:10px;">Bagikan Bengkel</p>
        <div style="display:flex;gap:8px;">
          <a href="https://api.whatsapp.com/send?text={{ urlencode($workshop->name . ' - ' . url('/bengkel/' . $workshop->slug)) }}" target="_blank" rel="noopener" class="btn btn--outline btn--sm" style="flex:1;">
            <i data-lucide="message-circle" class="icon-sm"></i> WhatsApp
          </a>
          <button type="button" onclick="copyLink()" class="btn btn--outline btn--sm" style="flex:1;">
            <i data-lucide="link" class="icon-sm"></i> Salin Link
          </button>
        </div>
      </div>
    </aside>
  </div>
</section>

{{-- Mobile Sticky Booking Bar --}}
<div class="mobile-booking-bar">
  <div>
    <div style="font-size:0.76rem;color:var(--ink-muted);">Mulai dari</div>
    <div class="tabular-nums" style="font-weight:700;font-size:1rem;">
      {{ $workshop->min_price ? 'Rp' . number_format($workshop->min_price, 0, ',', '.') : 'Lihat Layanan' }}
    </div>
  </div>
  <a href="{{ auth()->check() ? route('bookings.create', ['workshop_id' => $workshop->id]) : route('login') }}" class="btn btn--primary">
    <i data-lucide="calendar-plus" class="icon-sm"></i>
    <span>Booking Sekarang</span>
  </a>
</div>
@endsection

@section('scripts')
<script>
function switchGallery(src, btn) {
  var img = document.getElementById('mainGalleryImg');
  if (img) img.src = src;
  document.querySelectorAll('.detail-gallery__thumb').forEach(function(el) { el.classList.remove('is-active'); });
  if (btn) btn.classList.add('is-active');
}

@if($hasCoordinates)
var workshopLat = {{ $lat }};
var workshopLng = {{ $lng }};
var detailMap = null;

document.addEventListener('DOMContentLoaded', function() {
  if (typeof L === 'undefined') return;
  detailMap = L.map('workshopMap').setView([workshopLat, workshopLng], 15);
  var osmLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors',
    maxZoom: 19
  });
  var esriStreetLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles &copy; Esri',
    maxZoom: 19
  });
  var esriSatLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles &copy; Esri',
    maxZoom: 19
  });

  osmLayer.addTo(detailMap);
  L.control.layers({
    'Peta Jalan (OSM)': osmLayer,
    'Peta Street (Esri)': esriStreetLayer,
    'Satelit (Esri)': esriSatLayer
  }, null, { position: 'topright' }).addTo(detailMap);

  setTimeout(function() { if (detailMap) detailMap.invalidateSize(); }, 200);
  window.addEventListener('resize', function() { if (detailMap) detailMap.invalidateSize(); });

  var pinIcon = L.divIcon({
    className: 'otogap-pin-wrapper',
    html: '<div class="otogap-pin is-active">{{ addslashes($workshop->name) }}</div>',
    iconSize: null,
    iconAnchor: [0, 0]
  });

  L.marker([workshopLat, workshopLng], { icon: pinIcon }).addTo(detailMap)
    .bindPopup('<strong>{{ addslashes($workshop->name) }}</strong><br>{{ addslashes($workshop->address) }}');
});

function haversineKm(lat1, lon1, lat2, lon2) {
  var R = 6371;
  var dLat = (lat2 - lat1) * Math.PI / 180;
  var dLon = (lon2 - lon1) * Math.PI / 180;
  var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
          Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
          Math.sin(dLon / 2) * Math.sin(dLon / 2);
  return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
}

var routeLayer = null;
var userMarkerLayer = null;

function setDistanceBadge(km, etaMin, isRoadRoute) {
  var badge = document.getElementById('liveDistanceBadge');
  if (!badge) return;
  badge.style.display = 'inline-flex';
  var label = km.toFixed(1).replace('.', ',') + ' km' + (isRoadRoute ? ' via jalan' : ' dari Anda') + ' (~' + etaMin + ' mnt)';
  badge.innerHTML = '<i data-lucide="navigation" class="icon-sm"></i> ' + label;
  if (window.lucide) lucide.createIcons();
}

function computeDistanceFromMe() {
  if (!navigator.geolocation) {
    window.showOtogapToast('Browser tidak mendukung geolocation.', 'error');
    return;
  }
  navigator.geolocation.getCurrentPosition(function(pos) {
    var userLat = pos.coords.latitude;
    var userLng = pos.coords.longitude;
    var fallbackKm = haversineKm(userLat, userLng, workshopLat, workshopLng);
    var fallbackEta = Math.max(2, Math.round((fallbackKm / 25) * 60));

    setDistanceBadge(fallbackKm, fallbackEta, false);

    if (detailMap) {
      if (userMarkerLayer) detailMap.removeLayer(userMarkerLayer);
      userMarkerLayer = L.circleMarker([userLat, userLng], {
        radius: 7, color: '#FFFFFF', weight: 2, fillColor: '#1E40AF', fillOpacity: 1
      }).addTo(detailMap).bindPopup('Lokasi Anda');
      detailMap.fitBounds([[userLat, userLng], [workshopLat, workshopLng]], { padding: [40, 40] });
    }

    var osrmUrl = 'https://router.project-osrm.org/route/v1/driving/' + userLng + ',' + userLat + ';' + workshopLng + ',' + workshopLat + '?overview=full&geometries=geojson';
    fetch(osrmUrl)
      .then(function(r) { return r.json(); })
      .then(function(data) {
        if (!data || !data.routes || !data.routes.length) return;
        var route = data.routes[0];
        var roadKm = (route.distance || 0) / 1000;
        var roadEta = Math.max(1, Math.round((route.duration || 0) / 60));
        setDistanceBadge(roadKm, roadEta, true);

        if (detailMap && route.geometry) {
          if (routeLayer) detailMap.removeLayer(routeLayer);
          routeLayer = L.geoJSON(route.geometry, {
            style: { color: '#D94E1F', weight: 4, opacity: 0.9 }
          }).addTo(detailMap);
          detailMap.fitBounds(routeLayer.getBounds(), { padding: [36, 36] });
        }
      })
      .catch(function() {
        // Fallback already rendered above
      });
  }, function(err) {
    window.showOtogapToast('Gagal membaca lokasi: ' + err.message, 'error');
  }, { enableHighAccuracy: true, timeout: 10000 });
}
@endif

function toggleFav() {
  fetch('{{ route('customer.favorites.toggle') }}', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    body: JSON.stringify({ workshop_id: {{ $workshop->id }} })
  })
  .then(function(r) { return r.json(); })
  .then(function(data) {
    var btn = document.getElementById('favBtn');
    var added = data.status === 'added';
    btn.innerHTML = '<i data-lucide="heart" class="icon-sm" style="' + (added ? 'fill:var(--accent);color:var(--accent);' : '') + '"></i><span>' + (added ? 'Hapus dari Favorit' : 'Simpan ke Favorit') + '</span>';
    if (window.lucide) lucide.createIcons();
    window.showOtogapToast(data.message, 'success');
  });
}

function copyLink() {
  navigator.clipboard.writeText('{{ url("/bengkel/" . $workshop->slug) }}');
  window.showOtogapToast('Link bengkel berhasil disalin.', 'success');
}

@if(request()->query('booking_id'))
window.addEventListener('load', function() {
  setTimeout(function() {
    var reviewSection = document.getElementById('review-section');
    if (reviewSection) {
      reviewSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
      reviewSection.style.borderColor = 'var(--accent)';
    }
  }, 350);
});
@endif

var starButtons = document.querySelectorAll('.star');
var ratingInput = document.getElementById('ratingInput');
var starWrap = document.querySelector('.star-rating');
if (starButtons.length && ratingInput && starWrap) {
  function paintStars(val) {
    starButtons.forEach(function(s) {
      s.style.color = parseInt(s.dataset.rating, 10) <= val ? '#D97706' : '#D1D5DB';
    });
  }
  starButtons.forEach(function(star) {
    star.addEventListener('click', function() {
      var val = parseInt(this.dataset.rating, 10);
      ratingInput.value = val;
      paintStars(val);
    });
    star.addEventListener('mouseover', function() {
      paintStars(parseInt(this.dataset.rating, 10));
    });
  });
  starWrap.addEventListener('mouseleave', function() {
    paintStars(parseInt(ratingInput.value || '0', 10));
  });
}
</script>
@endsection
