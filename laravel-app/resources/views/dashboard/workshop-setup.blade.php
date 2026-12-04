@extends('layouts.app')
@section('title', 'Setup Bengkel')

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
        <h1>Setup Profil Bengkel</h1>
        <p class="subtitle">Lengkapi informasi bengkel dan tandai titik lokasinya di peta agar mudah ditemukan pelanggan.</p>
      </div>
    </div>

    <div class="card" style="max-width:740px;">
      @if($errors->any())
      <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
      @endif

      <form method="POST" action="{{ route('workshop.setup') }}" enctype="multipart/form-data" class="auth-form">
        @csrf
        <div class="form-group">
          <label for="wName">Nama Bengkel *</label>
          <input id="wName" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Bengkel Jaya Motor">
        </div>

        <div class="form-group">
          <label for="wDesc">Deskripsi</label>
          <textarea id="wDesc" name="description" placeholder="Jelaskan spesialisasi bengkel Anda...">{{ old('description') }}</textarea>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label for="wCity">Kota *</label>
            <select id="wCity" name="city_id" required>
              <option value="">-- Pilih Kota --</option>
              @foreach(\App\Models\City::all() as $city)
              <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label for="wPhone">Telepon / WhatsApp</label>
            <input id="wPhone" type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx">
          </div>
        </div>

        <div class="form-group">
          <label for="wAddress">Alamat Lengkap *</label>
          <input id="wAddress" type="text" name="address" value="{{ old('address') }}" required placeholder="Jl. Merdeka No. 10">
        </div>

        <div class="pin-picker">
          <label style="display:block;font-size:0.86rem;font-weight:700;margin-bottom:8px;">Foto Profil &amp; Galeri Bengkel (Opsional)</label>
          <div class="form-grid-2">
            <div class="form-group">
              <label for="wImage">Foto Utama (maks. 3 MB)</label>
              <input id="wImage" type="file" name="image" accept="image/*">
            </div>
            <div class="form-group">
              <label for="wGallery">Galeri Tambahan (maks. 3 foto)</label>
              <input id="wGallery" type="file" name="gallery[]" accept="image/*" multiple>
            </div>
          </div>
        </div>

        <div class="pin-picker">
          <label style="display:block;font-size:0.86rem;font-weight:700;margin-bottom:8px;">Titik Koordinat Bengkel di Peta</label>
          <div class="pin-picker__toolbar">
            <input type="text" id="geocodeQuery" placeholder="Cari jalan/kecamatan/kota (mis. Klojen Malang)..." onkeydown="if(event.key==='Enter'){event.preventDefault();geocodeAddress();}">
            <button type="button" class="btn btn--outline btn--sm" onclick="geocodeAddress()">Cari Peta</button>
            <button type="button" class="btn btn--outline btn--sm" onclick="useCurrentGps()">Gunakan GPS</button>
          </div>
          <div id="pinPickerMap" class="pin-picker__map"></div>
          <div class="pin-picker__coords">
            <div class="form-group">
              <label for="latInput">Latitude</label>
              <input id="latInput" type="number" step="any" name="latitude" value="{{ old('latitude') }}" placeholder="-7.977200">
            </div>
            <div class="form-group">
              <label for="lngInput">Longitude</label>
              <input id="lngInput" type="number" step="any" name="longitude" value="{{ old('longitude') }}" placeholder="112.633800">
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn--primary btn--full btn--lg">Simpan &amp; Buat Bengkel</button>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
var pickerMap = null;
var pickerMarker = null;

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
      } else {
        window.showOtogapToast('Lokasi tidak ditemukan. Coba kata kunci yang lebih umum.', 'error');
      }
    });
}

function useCurrentGps() {
  if (!navigator.geolocation) return;
  navigator.geolocation.getCurrentPosition(function(pos) {
    setPin(pos.coords.latitude, pos.coords.longitude, 16);
  });
}

document.addEventListener('DOMContentLoaded', function() {
  if (typeof L === 'undefined') return;
  pickerMap = L.map('pinPickerMap').setView([-7.7956, 110.3695], 6);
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
  pickerMap.on('click', function(e) {
    setPin(e.latlng.lat, e.latlng.lng, Math.max(pickerMap.getZoom(), 15));
  });
});
</script>
@endsection
