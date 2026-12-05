@extends('layouts.app')
@section('title', 'Cari Bengkel di Peta')
@section('body_class', 'page-map-finder')

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<style>
  .marker-cluster-small, .marker-cluster-medium, .marker-cluster-large {
    background-color: rgba(217, 78, 31, 0.22);
  }
  .marker-cluster-small div, .marker-cluster-medium div, .marker-cluster-large div {
    background-color: var(--accent);
    color: #FFFFFF;
    font-family: var(--font-display);
    font-weight: 700;
  }
</style>
@endsection

@section('content')
<div class="finder-toolbar">
  <div class="container">
    <form action="{{ route('workshops.index') }}" method="GET" id="finderForm">
      <input type="hidden" name="lat" id="inputLat" value="{{ request('lat') }}">
      <input type="hidden" name="lng" id="inputLng" value="{{ request('lng') }}">
      <input type="hidden" name="radius" id="inputRadius" value="{{ request('radius') }}">
      <input type="hidden" name="open_now" id="inputOpenNow" value="{{ request('open_now') }}">
      <input type="hidden" name="vehicle_type" id="inputVehicleType" value="{{ request('vehicle_type') }}">
      <input type="hidden" name="rating" id="inputRating" value="{{ request('rating') }}">
      <input type="hidden" name="min_price" id="inputMinPrice" value="{{ request('min_price') }}">
      <input type="hidden" name="max_price" id="inputMaxPrice" value="{{ request('max_price') }}">
      <input type="hidden" name="sw_lat" id="inputSwLat" value="{{ request('sw_lat') }}">
      <input type="hidden" name="sw_lng" id="inputSwLng" value="{{ request('sw_lng') }}">
      <input type="hidden" name="ne_lat" id="inputNeLat" value="{{ request('ne_lat') }}">
      <input type="hidden" name="ne_lng" id="inputNeLng" value="{{ request('ne_lng') }}">

      <div class="finder-toolbar__row">
        <div class="finder-search-group">
          <i data-lucide="search" class="icon-sm" style="color:var(--ink-muted);"></i>
          <label for="finderSearch" class="sr-only">Cari bengkel, alamat, atau layanan</label>
          <input id="finderSearch" type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama bengkel, alamat, kota, atau layanan...">
        </div>

        <select name="city" class="finder-select finder-select--desktop" aria-label="Filter kota" onchange="this.form.submit()">
          <option value="">Semua Kota</option>
          @foreach($cities as $city)
          <option value="{{ $city->id }}" {{ request('city') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
          @endforeach
        </select>

        <select name="category" class="finder-select finder-select--desktop" aria-label="Filter kategori" onchange="this.form.submit()">
          <option value="">Semua Layanan</option>
          @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>

        <select name="sort" class="finder-select finder-select--desktop" aria-label="Urutkan hasil" onchange="this.form.submit()">
          <option value="rekomendasi" {{ $sort === 'rekomendasi' ? 'selected' : '' }}>Rekomendasi</option>
          @if($hasUserLocation)
          <option value="terdekat" {{ $sort === 'terdekat' ? 'selected' : '' }}>Terdekat</option>
          @endif
          <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
          <option value="harga" {{ $sort === 'harga' ? 'selected' : '' }}>Harga Terendah</option>
          <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
        </select>

        <button type="button" class="btn btn--outline btn--sm" style="height:42px;" onclick="findNearest()">
          <i data-lucide="crosshair" class="icon-sm" style="color:var(--accent);"></i>
          <span>Lokasi Saya</span>
        </button>

        <button type="button" id="filterDialogOpen" class="btn btn--outline btn--sm" style="height:42px;" aria-controls="filterDialog" aria-expanded="false">
          <i data-lucide="sliders-horizontal" class="icon-sm"></i>
          <span>Filter</span>
        </button>

        <button type="submit" class="btn btn--primary btn--sm" style="height:42px;">Cari</button>
      </div>
    </form>

    <div class="finder-pills">
      <button type="button" class="chip-btn {{ request('vehicle_type') === 'mobil' ? 'is-active' : '' }}" onclick="toggleQuickParam('inputVehicleType', '{{ request('vehicle_type') === 'mobil' ? '' : 'mobil' }}')">
        <i data-lucide="car" class="icon-sm"></i>
        <span>Mobil</span>
      </button>
      <button type="button" class="chip-btn {{ request('vehicle_type') === 'motor' ? 'is-active' : '' }}" onclick="toggleQuickParam('inputVehicleType', '{{ request('vehicle_type') === 'motor' ? '' : 'motor' }}')">
        <i data-lucide="bike" class="icon-sm"></i>
        <span>Motor</span>
      </button>
      <button type="button" class="chip-btn {{ request('open_now') ? 'is-active' : '' }}" onclick="toggleQuickParam('inputOpenNow', '{{ request('open_now') ? '' : '1' }}')">
        <i data-lucide="clock" class="icon-sm"></i>
        <span>Buka Sekarang</span>
      </button>
      <button type="button" class="chip-btn {{ request('rating') == '4.5' ? 'is-active' : '' }}" onclick="toggleQuickParam('inputRating', '{{ request('rating') == '4.5' ? '' : '4.5' }}')">
        <i data-lucide="star" class="icon-sm"></i>
        <span>Rating 4.5+</span>
      </button>
      <button type="button" class="chip-btn {{ request('rating') == '4.0' ? 'is-active' : '' }}" onclick="toggleQuickParam('inputRating', '{{ request('rating') == '4.0' ? '' : '4.0' }}')">
        <span>Rating 4.0+</span>
      </button>

      @if($hasUserLocation)
        @foreach([3, 5, 10, 25] as $km)
        <button type="button" class="chip-btn {{ request('radius') == $km ? 'is-active' : '' }}" onclick="toggleQuickParam('inputRadius', '{{ request('radius') == $km ? '' : $km }}')">
          <span>Radius {{ $km }} km</span>
        </button>
        @endforeach
        <button type="button" class="chip-btn" onclick="clearGeoParams()">
          <i data-lucide="x" class="icon-sm"></i>
          <span>Hapus Lokasi GPS</span>
        </button>
      @endif

      <span id="geoStatus" style="font-size:0.82rem;color:var(--ink-secondary);margin-left:auto;"></span>
    </div>
  </div>
</div>

{{-- SPLIT VIEW: LIST + INTERACTIVE MAP --}}
<section class="map-finder" id="mapFinderRoot" data-mobile-view="list">
  <div class="map-finder__list">
    <div class="map-finder__head">
      <div>
        <h1 style="font-size:1.25rem;">Daftar Bengkel</h1>
        <p style="font-size:0.86rem;color:var(--ink-secondary);">
          Menampilkan <strong class="tabular-nums">{{ $workshops->total() }}</strong> bengkel
          @if($hasUserLocation) · Diurutkan dari lokasi Anda @endif
        </p>
      </div>
      @if(request()->hasAny(['q', 'city', 'category', 'vehicle_type', 'rating', 'min_price', 'max_price', 'open_now', 'radius', 'sw_lat']))
      <a href="{{ route('workshops.index') }}" class="btn btn--ghost btn--sm">
        <i data-lucide="rotate-ccw" class="icon-sm"></i>
        <span>Reset Semua</span>
      </a>
      @endif
    </div>

    <div class="map-finder__cards" id="workshopCardsList">
      @forelse($workshops as $bengkel)
      @php
        $isOpen = $bengkel->isOpenNow();
        $distKm = ($hasUserLocation && $bengkel->distance_km !== null) ? round((float) $bengkel->distance_km, 1) : null;
        $etaMin = $distKm !== null ? max(2, (int) round(($distKm / 25) * 60)) : null;
      @endphp
      <article class="workshop-card" data-workshop-id="{{ $bengkel->id }}">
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
            @if($distKm !== null)
            <span class="pill pill--distance tabular-nums">
              <i data-lucide="navigation" class="icon-sm"></i>
              {{ number_format($distKm, 1, ',', '.') }} km (~{{ $etaMin }} mnt)
            </span>
            @endif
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
              <button type="button" class="btn btn--outline btn--sm compare-toggle-btn" data-compare-id="{{ $bengkel->id }}" onclick="toggleCompareWorkshop({{ $bengkel->id }}, {{ \Illuminate\Support\Js::from($bengkel->name) }})" title="Tambahkan ke perbandingan">
                <i data-lucide="git-compare" class="icon-sm"></i>
                <span>Bandingkan</span>
              </button>
              <a href="{{ route('workshops.show', $bengkel->slug) }}" class="btn btn--outline btn--sm">Detail</a>
              <a href="{{ auth()->check() ? route('bookings.create', ['workshop_id' => $bengkel->id]) : route('login') }}" class="btn btn--primary btn--sm">Booking</a>
            </div>
          </div>
        </div>
      </article>
      @empty
      <div class="empty-state">
        <div class="empty-state__icon"><i data-lucide="map-pin-off" class="icon"></i></div>
        <h3>Tidak ada bengkel ditemukan</h3>
        <p>Coba perluas radius pencarian, geser area peta, atau atur ulang filter yang aktif.</p>
        <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">Reset Filter</a>
      </div>
      @endforelse
    </div>

    @if($workshops->hasPages())
    <div class="pagination-wrap">
      {{ $workshops->links() }}
    </div>
    @endif
  </div>

  <div class="map-finder__map-col">
    <button type="button" id="searchAreaBtn" class="map-area-btn" onclick="searchInMapArea()">
      <i data-lucide="scan-search" class="icon-sm" style="color:var(--accent);"></i>
      <span>Cari di area peta ini</span>
    </button>
    <div id="workshopsMap" class="map-finder__map" aria-label="Peta sebaran bengkel"></div>
  </div>
</section>

<button type="button" class="btn btn--charcoal mobile-view-switch" id="mobileViewSwitch" onclick="toggleMobileMapView()">
  <i data-lucide="map" class="icon-sm" id="mobileViewIcon"></i>
  <span id="mobileViewLabel">Lihat Peta</span>
</button>

<div class="compare-tray" id="compareTray" hidden role="region" aria-label="Baki Perbandingan Bengkel">
  <div class="compare-tray__info">
    <strong id="compareCountLabel">0/3 Bengkel dipilih</strong>
    <span id="compareNamesLabel" class="compare-tray__names"></span>
  </div>
  <div class="compare-tray__actions">
    <button type="button" class="btn btn--outline btn--sm" onclick="clearCompareSelection()" style="color:#FFFFFF;border-color:rgba(255,255,255,0.28);background:transparent;">Reset</button>
    <a href="{{ route('workshops.compare') }}" class="btn btn--primary btn--sm" id="compareGoBtn">Bandingkan</a>
  </div>
</div>

{{-- FILTER DIALOG MODAL --}}
<dialog class="app-drawer app-drawer--right" id="filterDialog" aria-label="Filter lanjutan">
  <div class="app-drawer__panel">
    <div class="app-drawer__head">
      <h2 style="font-size:1.1rem;">Filter Lanjutan</h2>
      <button type="button" class="app-drawer__close" id="filterDialogClose" aria-label="Tutup filter" autofocus>
        <i data-lucide="x" class="icon"></i>
      </button>
    </div>

    <div class="auth-form">
      <div class="form-group">
        <label for="dlgCity">Kota</label>
        <select id="dlgCity">
          <option value="">Semua Kota</option>
          @foreach($cities as $city)
          <option value="{{ $city->id }}" {{ request('city') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label for="dlgCategory">Kategori Layanan</label>
        <select id="dlgCategory">
          <option value="">Semua Layanan</option>
          @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label for="dlgVehicleType">Jenis Kendaraan</label>
        <select id="dlgVehicleType">
          <option value="">Mobil &amp; Motor</option>
          <option value="mobil" {{ request('vehicle_type') === 'mobil' ? 'selected' : '' }}>Mobil</option>
          <option value="motor" {{ request('vehicle_type') === 'motor' ? 'selected' : '' }}>Motor</option>
        </select>
      </div>
      <div class="form-group">
        <label for="dlgSort">Urutkan</label>
        <select id="dlgSort">
          <option value="rekomendasi" {{ $sort === 'rekomendasi' ? 'selected' : '' }}>Rekomendasi</option>
          @if($hasUserLocation)
          <option value="terdekat" {{ $sort === 'terdekat' ? 'selected' : '' }}>Terdekat</option>
          @endif
          <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
          <option value="harga" {{ $sort === 'harga' ? 'selected' : '' }}>Harga Terendah</option>
          <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
        </select>
      </div>
      <div class="form-group">
        <label for="dlgMinPrice">Harga Minimum (Rp)</label>
        <input id="dlgMinPrice" type="number" min="0" step="5000" value="{{ request('min_price') }}" placeholder="Contoh: 50000">
      </div>
      <div class="form-group">
        <label for="dlgMaxPrice">Harga Maksimum (Rp)</label>
        <input id="dlgMaxPrice" type="number" min="0" step="5000" value="{{ request('max_price') }}" placeholder="Contoh: 500000">
      </div>
      <div class="form-group">
        <label for="dlgRating">Rating Minimal</label>
        <select id="dlgRating">
          <option value="">Semua Rating</option>
          <option value="4.5" {{ request('rating') == '4.5' ? 'selected' : '' }}>4.5 ke atas</option>
          <option value="4.0" {{ request('rating') == '4.0' ? 'selected' : '' }}>4.0 ke atas</option>
          <option value="3.5" {{ request('rating') == '3.5' ? 'selected' : '' }}>3.5 ke atas</option>
        </select>
      </div>
      <label class="checkbox-label">
        <input type="checkbox" id="dlgOpenNow" {{ request('open_now') ? 'checked' : '' }}>
        <span>Hanya tampilkan bengkel yang buka sekarang</span>
      </label>

      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="button" class="btn btn--primary btn--full" onclick="applyDialogFilters()">Terapkan Filter</button>
      </div>
      <a href="{{ route('workshops.index') }}" class="btn btn--outline btn--full">Reset Semua</a>
    </div>
  </div>
</dialog>
@endsection

@section('scripts')
<script>
var mapWorkshops = @json($mapWorkshops);
var hasUserLocation = @json($hasUserLocation);
var userLat = @json($lat);
var userLng = @json($lng);
var activeRadius = @json(request('radius') ? (float) request('radius') : null);
var finderMap = null;
var markerRefs = {};

function toggleQuickParam(inputId, val) {
  var el = document.getElementById(inputId);
  if (!el) return;
  el.value = val;
  document.getElementById('finderForm').submit();
}

function clearGeoParams() {
  document.getElementById('inputLat').value = '';
  document.getElementById('inputLng').value = '';
  document.getElementById('inputRadius').value = '';
  document.getElementById('finderForm').submit();
}

function applyDialogFilters() {
  var form = document.getElementById('finderForm');
  var citySel = form.querySelector('select[name="city"]');
  var catSel = form.querySelector('select[name="category"]');
  var sortSel = form.querySelector('select[name="sort"]');
  if (citySel && document.getElementById('dlgCity')) citySel.value = document.getElementById('dlgCity').value;
  if (catSel && document.getElementById('dlgCategory')) catSel.value = document.getElementById('dlgCategory').value;
  if (sortSel && document.getElementById('dlgSort')) sortSel.value = document.getElementById('dlgSort').value;

  if (document.getElementById('dlgVehicleType')) {
    document.getElementById('inputVehicleType').value = document.getElementById('dlgVehicleType').value;
  }
  document.getElementById('inputMinPrice').value = document.getElementById('dlgMinPrice').value;
  document.getElementById('inputMaxPrice').value = document.getElementById('dlgMaxPrice').value;
  document.getElementById('inputRating').value = document.getElementById('dlgRating').value;
  document.getElementById('inputOpenNow').value = document.getElementById('dlgOpenNow').checked ? '1' : '';
  form.submit();
}

function findNearest() {
  var status = document.getElementById('geoStatus');
  if (!navigator.geolocation) {
    status.textContent = 'Geolocation tidak didukung browser Anda.';
    return;
  }
  status.textContent = 'Mengambil lokasi GPS...';
  navigator.geolocation.getCurrentPosition(
    function(pos) {
      document.getElementById('inputLat').value = pos.coords.latitude.toFixed(6);
      document.getElementById('inputLng').value = pos.coords.longitude.toFixed(6);
      document.getElementById('inputSwLat').value = '';
      document.getElementById('inputSwLng').value = '';
      document.getElementById('inputNeLat').value = '';
      document.getElementById('inputNeLng').value = '';
      var sortSelect = document.querySelector('#finderForm select[name="sort"]');
      if (sortSelect) {
        var opt = sortSelect.querySelector('option[value="terdekat"]');
        if (!opt) {
          opt = document.createElement('option');
          opt.value = 'terdekat';
          opt.textContent = 'Terdekat';
          sortSelect.appendChild(opt);
        }
        sortSelect.value = 'terdekat';
      }
      document.getElementById('finderForm').submit();
    },
    function(err) {
      status.textContent = 'Gagal mengakses lokasi: ' + err.message;
    },
    { enableHighAccuracy: true, timeout: 10000 }
  );
}

function searchInMapArea() {
  if (!finderMap) return;
  var b = finderMap.getBounds();
  document.getElementById('inputSwLat').value = b.getSouthWest().lat.toFixed(6);
  document.getElementById('inputSwLng').value = b.getSouthWest().lng.toFixed(6);
  document.getElementById('inputNeLat').value = b.getNorthEast().lat.toFixed(6);
  document.getElementById('inputNeLng').value = b.getNorthEast().lng.toFixed(6);
  document.getElementById('finderForm').submit();
}

function toggleMobileMapView() {
  var root = document.getElementById('mapFinderRoot');
  var label = document.getElementById('mobileViewLabel');
  var isMap = root.getAttribute('data-mobile-view') === 'map';
  root.setAttribute('data-mobile-view', isMap ? 'list' : 'map');
  label.textContent = isMap ? 'Lihat Peta' : 'Lihat Daftar';
  if (!isMap && finderMap) {
    setTimeout(function() { finderMap.invalidateSize(); }, 120);
  }
}

function formatRupiahShort(amount) {
  if (!amount) return 'Cek';
  if (amount >= 1000) return 'Rp' + Math.round(amount / 1000) + 'rb';
  return 'Rp' + amount;
}

function escapeHtml(str) {
  var div = document.createElement('div');
  div.textContent = str || '';
  return div.innerHTML;
}

function highlightCard(workshopId, scrollIntoView) {
  document.querySelectorAll('.workshop-card.is-highlighted').forEach(function(el) {
    el.classList.remove('is-highlighted');
  });
  var card = document.querySelector('.workshop-card[data-workshop-id="' + workshopId + '"]');
  if (card) {
    card.classList.add('is-highlighted');
    if (scrollIntoView) {
      card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  }
}

function setActivePin(workshopId, active) {
  var marker = markerRefs[workshopId];
  if (!marker) return;
  var el = marker.getElement();
  if (el) {
    var pin = el.querySelector('.otogap-pin');
    if (pin) pin.classList.toggle('is-active', active);
  }
}

document.addEventListener('DOMContentLoaded', function() {
  if (window.setupDialogDrawer) {
    window.setupDialogDrawer('filterDialog', 'filterDialogOpen', 'filterDialogClose');
  }

  var mapContainer = document.getElementById('workshopsMap');
  if (!mapContainer || typeof L === 'undefined') return;

  var initialLat = hasUserLocation ? userLat : -7.536064;
  var initialLng = hasUserLocation ? userLng : 112.238402;
  finderMap = L.map('workshopsMap', { scrollWheelZoom: true }).setView([initialLat, initialLng], hasUserLocation ? 12 : 7);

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

  osmLayer.addTo(finderMap);
  L.control.layers({
    'Peta Jalan (OSM)': osmLayer,
    'Peta Street (Esri)': esriStreetLayer,
    'Satelit (Esri)': esriSatLayer
  }, null, { position: 'topright' }).addTo(finderMap);

  setTimeout(function() { if (finderMap) finderMap.invalidateSize(); }, 200);
  window.addEventListener('resize', function() { if (finderMap) finderMap.invalidateSize(); });

  var bounds = [];

  if (hasUserLocation) {
    var userIcon = L.divIcon({
      className: 'user-loc-wrap',
      html: '<div style="width:16px;height:16px;border-radius:50%;background:#1E40AF;border:3px solid #FFFFFF;box-shadow:0 2px 8px rgba(0,0,0,0.3);"></div>',
      iconSize: [16, 16],
      iconAnchor: [8, 8]
    });
    L.marker([userLat, userLng], { icon: userIcon }).addTo(finderMap).bindPopup('<strong>Lokasi Anda</strong>');
    bounds.push([userLat, userLng]);

    if (activeRadius) {
      L.circle([userLat, userLng], {
        radius: activeRadius * 1000,
        color: '#D94E1F',
        fillColor: '#D94E1F',
        fillOpacity: 0.08,
        weight: 1.5
      }).addTo(finderMap);
    }
  }

  var clusterGroup = typeof L.markerClusterGroup === 'function'
    ? L.markerClusterGroup({ maxClusterRadius: 42, showCoverageOnHover: false })
    : L.layerGroup();

  mapWorkshops.forEach(function(w) {
    var badgeLabel = w.min_price ? formatRupiahShort(w.min_price) : (w.rating ? w.rating.toFixed(1) + '★' : 'Bengkel');
    var pinIcon = L.divIcon({
      className: 'otogap-pin-wrapper',
      html: '<div class="otogap-pin">' + escapeHtml(badgeLabel) + '</div>',
      iconSize: null,
      iconAnchor: [0, 0]
    });

    var distText = w.distance_km !== null ? ' · ' + w.distance_km.toFixed(1) + ' km' : '';
    var popupHtml = '' +
      '<img class="map-popup__img" src="' + escapeHtml(w.image_url) + '" alt="' + escapeHtml(w.name) + '">' +
      '<div class="map-popup__body">' +
        '<div class="map-popup__title">' + escapeHtml(w.name) + '</div>' +
        '<div class="map-popup__meta">★ ' + (w.rating || 0).toFixed(1) + ' (' + w.reviews_count + ')' + escapeHtml(distText) + '</div>' +
        '<div class="map-popup__actions">' +
          '<a href="' + escapeHtml(w.url) + '" class="btn btn--outline btn--sm" style="flex:1;">Detail</a>' +
          '<a href="' + escapeHtml(w.booking_url) + '" class="btn btn--primary btn--sm" style="flex:1;">Booking</a>' +
        '</div>' +
      '</div>';

    var marker = L.marker([w.lat, w.lng], { icon: pinIcon }).bindPopup(popupHtml);
    marker.on('click', function() {
      highlightCard(w.id, true);
    });
    markerRefs[w.id] = marker;
    clusterGroup.addLayer(marker);
    bounds.push([w.lat, w.lng]);
  });

  finderMap.addLayer(clusterGroup);

  if (bounds.length > 1) {
    finderMap.fitBounds(bounds, { padding: [48, 48], maxZoom: 14 });
  } else if (bounds.length === 1) {
    finderMap.setView(bounds[0], 14);
  }

  var initialMoveSkipped = false;
  finderMap.on('moveend', function() {
    if (!initialMoveSkipped) {
      initialMoveSkipped = true;
      return;
    }
    var areaBtn = document.getElementById('searchAreaBtn');
    if (areaBtn) areaBtn.classList.add('is-visible');
  });

  document.querySelectorAll('.workshop-card[data-workshop-id]').forEach(function(card) {
    var id = parseInt(card.dataset.workshopId, 10);
    card.addEventListener('mouseenter', function() {
      setActivePin(id, true);
    });
    card.addEventListener('mouseleave', function() {
      setActivePin(id, false);
    });
  });

  renderCompareTray();
});

var COMPARE_KEY = 'otogap_compare_items';

function getCompareItems() {
  try {
    var raw = sessionStorage.getItem(COMPARE_KEY);
    var parsed = raw ? JSON.parse(raw) : [];
    return Array.isArray(parsed) ? parsed : [];
  } catch (e) {
    return [];
  }
}

function saveCompareItems(items) {
  try {
    sessionStorage.setItem(COMPARE_KEY, JSON.stringify(items));
  } catch (e) {}
}

function toggleCompareWorkshop(id, name) {
  var items = getCompareItems();
  var idx = items.findIndex(function(item) { return Number(item.id) === Number(id); });
  if (idx !== -1) {
    items.splice(idx, 1);
  } else {
    if (items.length >= 3) {
      if (window.showOtogapToast) {
        window.showOtogapToast('Maksimal 3 bengkel dapat dibandingkan sekaligus.', 'error');
      }
      return;
    }
    items.push({ id: Number(id), name: name });
  }
  saveCompareItems(items);
  renderCompareTray();
}

function clearCompareSelection() {
  saveCompareItems([]);
  renderCompareTray();
}

function renderCompareTray() {
  var items = getCompareItems();
  var tray = document.getElementById('compareTray');
  var countLabel = document.getElementById('compareCountLabel');
  var namesLabel = document.getElementById('compareNamesLabel');
  var goBtn = document.getElementById('compareGoBtn');

  document.querySelectorAll('.compare-toggle-btn[data-compare-id]').forEach(function(btn) {
    var id = Number(btn.getAttribute('data-compare-id'));
    var selected = items.some(function(item) { return Number(item.id) === id; });
    btn.classList.toggle('is-selected', selected);
    var label = btn.querySelector('span');
    if (label) label.textContent = selected ? 'Dipilih' : 'Bandingkan';
  });

  if (!tray) return;
  if (items.length === 0) {
    tray.hidden = true;
    return;
  }
  tray.hidden = false;
  if (countLabel) countLabel.textContent = items.length + '/3 Bengkel dipilih';
  if (namesLabel) namesLabel.textContent = items.map(function(i) { return i.name; }).join(' • ');
  if (goBtn) {
    goBtn.href = "{{ route('workshops.compare') }}?ids=" + encodeURIComponent(items.map(function(i) { return i.id; }).join(','));
  }
}
</script>
@endsection
