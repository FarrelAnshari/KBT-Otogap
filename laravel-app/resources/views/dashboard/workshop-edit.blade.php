@extends('layouts.app')
@section('title', 'Edit Bengkel')

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Edit Informasi Bengkel</h1>
        <p class="subtitle">Perbarui profil, titik koordinat di peta, dan jam operasional bengkel Anda.</p>
      </div>
    </div>

    <div class="card" style="max-width:760px;">
      @if($errors->any())
      <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
      @endif

      <form method="POST" action="{{ route('workshop.update') }}" enctype="multipart/form-data" class="auth-form">
        @csrf @method('PUT')
        <div class="form-group">
          <label for="wName">Nama Bengkel *</label>
          <input id="wName" type="text" name="name" value="{{ old('name', $workshop->name) }}" required>
        </div>

        <div class="form-group">
          <label for="wDesc">Deskripsi</label>
          <textarea id="wDesc" name="description">{{ old('description', $workshop->description) }}</textarea>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label for="wAddress">Alamat *</label>
            <input id="wAddress" type="text" name="address" value="{{ old('address', $workshop->address) }}" required>
          </div>
          <div class="form-group">
            <label for="wPhone">Telepon / WhatsApp</label>
            <input id="wPhone" type="text" name="phone" value="{{ old('phone', $workshop->phone) }}">
          </div>
        </div>

        {{-- Foto Profil & Galeri --}}
        <div class="pin-picker">
          <label style="display:block;font-size:0.86rem;font-weight:700;margin-bottom:8px;">Foto Profil &amp; Galeri Bengkel</label>
          <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;margin-bottom:12px;">
            <img id="mainPhotoPreview" src="{{ $workshop->image_url }}" alt="{{ $workshop->name }}" style="width:120px;height:84px;border-radius:8px;object-fit:cover;border:1px solid var(--border-crisp);">
            <div style="flex:1;min-width:200px;">
              <label for="wImage" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:4px;">Foto Utama (JPG/PNG/WebP, maks. 3 MB)</label>
              <input id="wImage" type="file" name="image" accept="image/*" onchange="previewMainPhoto(this)">
            </div>
          </div>
          <div class="form-group">
            <label for="wImageUrl">Atau Gunakan URL Foto Publik Bengkel (Google / CDN)</label>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <input id="wImageUrl" type="url" name="image_url" value="{{ old('image_url', str_starts_with((string) $workshop->image, 'http') ? $workshop->image : '') }}" placeholder="https://..." style="flex:1;min-width:220px;">
              <a href="{{ $workshop->google_maps_search_url }}" target="_blank" rel="noopener" class="btn btn--outline btn--sm">Lihat di Google Maps</a>
            </div>
          </div>
          @php
            $existingGallery = \App\Support\GalleryManager::normalize(is_array($workshop->gallery) ? $workshop->gallery : []);
            $remainingGallerySlots = \App\Support\GalleryManager::remainingSlots($existingGallery);
          @endphp
          <div class="form-group">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap;">
              <label for="wGallery" style="margin:0;">Galeri Foto Bengkel ({{ count($existingGallery) }} / 3 foto terisi)</label>
              <span style="font-size:0.78rem;color:var(--ink-muted);">
                @if($remainingGallerySlots > 0)
                  Sisa {{ $remainingGallerySlots }} slot lagi
                @else
                  Slot penuh — hapus salah satu foto untuk mengganti
                @endif
              </span>
            </div>
            @if(count($existingGallery) > 0)
              <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:10px;margin-bottom:10px;">
                @foreach($existingGallery as $idx => $gPath)
                  @php
                    $gUrl = str_starts_with($gPath, 'http') ? $gPath : asset('storage/' . ltrim($gPath, '/'));
                  @endphp
                  <div style="border:1px solid var(--border-crisp);border-radius:10px;padding:6px;background:var(--surface-page);display:flex;flex-direction:column;gap:6px;">
                    <img src="{{ $gUrl }}" alt="Galeri {{ $idx + 1 }}" style="width:100%;height:78px;object-fit:cover;border-radius:7px;">
                    <button
                      type="submit"
                      form="deleteGalleryForm_{{ $idx }}"
                      class="btn btn--danger-soft btn--sm"
                      style="width:100%;"
                      onclick="return confirm('Hapus foto galeri ini?')"
                    >Hapus</button>
                  </div>
                @endforeach
              </div>
            @endif
            <input id="wGallery" type="file" name="gallery[]" accept="image/*" multiple @if($remainingGallerySlots <= 0) disabled @endif>
          </div>
        </div>

        {{-- Interactive Map Pin Picker --}}
        <div class="pin-picker">
          <label style="display:block;font-size:0.86rem;font-weight:700;margin-bottom:4px;">Titik Lokasi di Peta</label>
          <p style="font-size:0.82rem;color:var(--ink-secondary);margin-bottom:10px;">Cari alamat, klik di peta, atau geser pin ke lokasi tepat bengkel Anda.</p>
          <div class="pin-picker__toolbar">
            <input type="text" id="geocodeQuery" placeholder="Cari alamat (mis. Jl. Merdeka Malang)..." onkeydown="if(event.key==='Enter'){event.preventDefault();geocodeAddress();}">
            <button type="button" class="btn btn--outline btn--sm" onclick="geocodeAddress()">
              <i data-lucide="search" class="icon-sm"></i> Cari di Peta
            </button>
            <button type="button" class="btn btn--outline btn--sm" onclick="useCurrentGps()">
              <i data-lucide="crosshair" class="icon-sm" style="color:var(--accent);"></i> GPS Saat Ini
            </button>
          </div>
          <div id="pinPickerMap" class="pin-picker__map"></div>
          <div class="pin-picker__coords">
            <div class="form-group">
              <label for="latInput">Latitude</label>
              <input id="latInput" type="number" step="any" name="latitude" value="{{ old('latitude', $workshop->latitude) }}" placeholder="-7.977200">
            </div>
            <div class="form-group">
              <label for="lngInput">Longitude</label>
              <input id="lngInput" type="number" step="any" name="longitude" value="{{ old('longitude', $workshop->longitude) }}" placeholder="112.633800">
            </div>
          </div>
        </div>

        <div style="padding-top:16px;border-top:1px solid var(--border-crisp);">
          <h2 style="font-size:1.08rem;margin-bottom:6px;">Jam Operasional</h2>
          <p style="font-size:0.84rem;color:var(--ink-secondary);margin-bottom:14px;">Gunakan format <code>08:00 - 17:00</code> atau ketik <code>Tutup</code> untuk hari libur.</p>

          @php
          $days = ['senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu'];
          $fallbackEn = ['senin' => 'monday', 'selasa' => 'tuesday', 'rabu' => 'wednesday', 'kamis' => 'thursday', 'jumat' => 'friday', 'sabtu' => 'saturday', 'minggu' => 'sunday'];
          $rawHours = $workshop->opening_hours ?? [];
          $normalizedHours = [];
          foreach ($rawHours as $k => $v) {
              $normalizedHours[strtolower((string) $k)] = $v;
          }
          @endphp

          <div class="hours-grid">
            @foreach($days as $key => $label)
            @php
              $val = $normalizedHours[$key] ?? $normalizedHours[$fallbackEn[$key]] ?? ($key === 'minggu' ? 'Tutup' : '08:00 - 17:00');
            @endphp
            <div class="form-group">
              <label for="hours_{{ $key }}">{{ $label }}</label>
              <input id="hours_{{ $key }}" type="text" name="opening_hours[{{ $key }}]" value="{{ $val }}" placeholder="08:00 - 17:00 atau Tutup" style="font-family:var(--font-mono);">
            </div>
            @endforeach
          </div>

          <div class="form-grid-2" style="margin-top:16px;">
            <div class="form-group">
              <label for="wMaxSlot">Kapasitas Antrean per Jam</label>
              <input id="wMaxSlot" type="number" name="max_bookings_per_slot" min="1" max="10" value="{{ old('max_bookings_per_slot', $workshop->max_bookings_per_slot ?? 2) }}">
              <span style="font-size:0.78rem;color:var(--ink-muted);">Jumlah maksimal kendaraan diterima per jam (1–10).</span>
            </div>
            <div class="form-group">
              <label for="wClosedDates">Tanggal Libur Khusus (Opsional)</label>
              <input id="wClosedDates" type="text" name="closed_dates_text" value="{{ old('closed_dates_text', implode(', ', $workshop->closed_dates ?? [])) }}" placeholder="2026-12-25, 2027-01-01" style="font-family:var(--font-mono);">
              <span style="font-size:0.78rem;color:var(--ink-muted);">Format YYYY-MM-DD, pisahkan dengan koma.</span>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn--primary btn--full btn--lg" style="margin-top:8px;">Simpan Perubahan</button>
      </form>
      @foreach($existingGallery as $idx => $gPath)
        <form id="deleteGalleryForm_{{ $idx }}" method="POST" action="{{ route('workshop.gallery.destroy') }}" style="display:none;">
          @csrf
          @method('DELETE')
          <input type="hidden" name="index" value="{{ $idx }}">
        </form>
      @endforeach
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
var pickerMap = null;
var pickerMarker = null;
var existingLat = @json($workshop->latitude);
var existingLng = @json($workshop->longitude);

function setPin(lat, lng, zoom) {
  document.getElementById('latInput').value = lat.toFixed(6);
  document.getElementById('lngInput').value = lng.toFixed(6);
  if (!pickerMap) return;
  if (pickerMarker) {
    pickerMarker.setLatLng([lat, lng]);
  } else {
    pickerMarker = L.marker([lat, lng], { draggable: true }).addTo(pickerMap);
    pickerMarker.on('dragend', function(e) {
      var pos = e.target.getLatLng();
      document.getElementById('latInput').value = pos.lat.toFixed(6);
      document.getElementById('lngInput').value = pos.lng.toFixed(6);
    });
  }
  pickerMap.setView([lat, lng], zoom || 15);
}

function geocodeAddress() {
  var q = document.getElementById('geocodeQuery').value.trim();
  if (!q) return;
  fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=' + encodeURIComponent(q))
    .then(function(r) { return r.json(); })
    .then(function(results) {
      if (results && results.length) {
        setPin(parseFloat(results[0].lat), parseFloat(results[0].lon), 16);
        window.showOtogapToast('Lokasi ditemukan di peta.', 'success');
      } else {
        window.showOtogapToast('Alamat tidak ditemukan. Geser pin secara manual.', 'error');
      }
    });
}

function useCurrentGps() {
  if (!navigator.geolocation) {
    window.showOtogapToast('Geolocation tidak didukung browser Anda.', 'error');
    return;
  }
  navigator.geolocation.getCurrentPosition(function(pos) {
    setPin(pos.coords.latitude, pos.coords.longitude, 16);
    window.showOtogapToast('Titik koordinat diperbarui ke posisi GPS Anda.', 'success');
  }, function(err) {
    window.showOtogapToast('Gagal mengakses GPS: ' + err.message, 'error');
  }, { enableHighAccuracy: true, timeout: 10000 });
}

function previewMainPhoto(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      var img = document.getElementById('mainPhotoPreview');
      if (img) img.src = e.target.result;
    };
    reader.readAsDataURL(input.files[0]);
  }
}

document.addEventListener('DOMContentLoaded', function() {
  if (typeof L === 'undefined') return;
  var startLat = existingLat !== null ? parseFloat(existingLat) : -7.7956;
  var startLng = existingLng !== null ? parseFloat(existingLng) : 110.3695;
  var startZoom = existingLat !== null ? 15 : 6;

  pickerMap = L.map('pinPickerMap').setView([startLat, startLng], startZoom);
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

  osmLayer.addTo(pickerMap);
  L.control.layers({
    'Peta Jalan (OSM)': osmLayer,
    'Peta Street (Esri)': esriStreetLayer,
    'Satelit (Esri)': esriSatLayer
  }, null, { position: 'topright' }).addTo(pickerMap);

  setTimeout(function() { if (pickerMap) pickerMap.invalidateSize(); }, 200);
  window.addEventListener('resize', function() { if (pickerMap) pickerMap.invalidateSize(); });

  if (existingLat !== null && existingLng !== null) {
    setPin(startLat, startLng, 15);
  }

  pickerMap.on('click', function(e) {
    setPin(e.latlng.lat, e.latlng.lng, Math.max(pickerMap.getZoom(), 15));
  });
});
</script>
@endsection
