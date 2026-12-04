@extends('layouts.app')
@section('title', 'Booking - ' . $workshop->name)

@section('content')
<section class="container section" style="max-width:700px;">
  <h1 style="margin-bottom:4px;">Booking</h1>
  <p class="subtitle">Bengkel: <strong>{{ $workshop->name }}</strong></p>

  @if(session('success'))
  <div class="alert alert--success"><p>{{ session('success') }}</p></div>
  @endif

  @if(session('error'))
  <div class="alert alert--error"><p>{{ session('error') }}</p></div>
  @endif

  @if($errors->any())
  <div class="alert alert--error">
    @foreach($errors->all() as $error)
    <p>{{ $error }}</p>
    @endforeach
  </div>
  @endif

  {{-- Form Booking --}}
  <form method="POST" action="{{ route('bookings.store') }}" id="bookingForm" class="auth-form" style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px;">
    @csrf
    <input type="hidden" name="workshop_id" value="{{ $workshop->id }}">

    {{-- Pilih Kendaraan --}}
    <div class="form-group">
      <label style="font-weight:700;">Pilih Kendaraan *</label>
      @if($vehicles->count())
      <select name="vehicle_id" id="vehicleSelect" required style="width:100%;padding:11px 14px;border:1px solid var(--line);border-radius:10px;font-size:0.92rem;">
        <option value="">-- Pilih Kendaraan --</option>
        @foreach($vehicles as $v)
        <option value="{{ $v->id }}">{{ $v->brand }} {{ $v->type }} {{ $v->year }} - {{ $v->license_plate }}{{ $v->color ? ' (' . $v->color . ')' : '' }}</option>
        @endforeach
      </select>
      @else
      <p style="color:var(--muted);margin-bottom:12px;">Anda belum memiliki kendaraan. Tambahkan kendaraan terlebih dahulu.</p>
      @endif
      <p style="font-size:0.82rem;margin-top:6px;">
        <button type="button" onclick="document.getElementById('addVehicleSection').style.display='block'" style="color:var(--blue-600);font-weight:600;background:none;border:none;cursor:pointer;font-size:0.85rem;">+ Tambah Kendaraan Baru</button>
      </p>
    </div>

    {{-- Tanggal & Jam --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <div class="form-group">
        <label style="font-weight:700;">Tanggal Booking *</label>
        <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ old('booking_date') }}">
      </div>
      <div class="form-group">
        <label style="font-weight:700;">Jam Booking *</label>
        <select name="booking_time" required>
          <option value="">-- Pilih Jam --</option>
          @foreach(range(8, 17) as $hour)
          <option value="{{ sprintf('%02d:00', $hour) }}" {{ old('booking_time') == sprintf('%02d:00', $hour) ? 'selected' : '' }}>{{ sprintf('%02d:00', $hour) }}</option>
          @endforeach
        </select>
      </div>
    </div>

    {{-- Pilih Layanan --}}
    <div class="form-group">
      <label style="font-weight:700;">Pilih Layanan * <span style="font-weight:400;color:var(--muted);font-size:0.82rem;">(pilih minimal 1)</span></label>
      @if($workshop->services->count())
      <div style="display:flex;flex-direction:column;gap:8px;" id="servicesList">
        @foreach($workshop->services as $service)
        <label class="checkbox-label" style="display:flex;align-items:center;gap:10px;padding:12px;border:1px solid var(--line);border-radius:8px;cursor:pointer;transition:border-color .15s;" onmouseover="this.style.borderColor='var(--blue-600)'" onmouseout="this.style.borderColor='var(--line)'">
          <input type="checkbox" name="services[]" value="{{ $service->id }}" class="service-checkbox" data-price="{{ $service->price }}" onchange="updateTotal()">
          <span style="flex:1;">
            <strong>{{ $service->name }}</strong>
            <span style="color:var(--muted);font-size:0.82rem;display:block;">{{ $service->description ?? $service->serviceCategory->name ?? '' }}</span>
          </span>
          <span style="font-weight:700;color:var(--navy-800);white-space:nowrap;">{{ $service->price_formatted }}</span>
          <span style="color:var(--muted);font-size:0.78rem;text-transform:capitalize;white-space:nowrap;">{{ $service->vehicle_type }}</span>
        </label>
        @endforeach
      </div>
      <div style="margin-top:12px;padding:12px;background:var(--bg-soft);border-radius:8px;display:flex;justify-content:space-between;align-items:center;">
        <span style="font-weight:600;">Total Harga:</span>
        <span id="totalPrice" style="font-weight:700;font-size:1.1rem;color:var(--blue-600);">Rp0</span>
      </div>
      @else
      <p style="color:var(--muted);">Belum ada layanan tersedia di bengkel ini.</p>
      @endif
    </div>

    {{-- Catatan --}}
    <div class="form-group">
      <label>Catatan (Opsional)</label>
      <textarea name="notes" placeholder="Contoh: mobil matic, tahun 2020, keluhan suara aneh...">{{ old('notes') }}</textarea>
    </div>

    <button type="submit" class="btn btn--primary btn--full" id="submitBtn">Submit Booking</button>
  </form>

  {{-- Form Tambah Kendaraan (Hidden) --}}
  <div id="addVehicleSection" style="display:none;margin-top:24px;background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
      <h3>Tambah Kendaraan Baru</h3>
      <button type="button" onclick="document.getElementById('addVehicleSection').style.display='none'" style="background:none;border:none;font-size:1.2rem;cursor:pointer;color:var(--muted);">✕</button>
    </div>
    <form method="POST" action="{{ route('customer.vehicles.store') }}" class="auth-form">
      @csrf
      <input type="hidden" name="from_booking" value="1">
      <input type="hidden" name="workshop_id" value="{{ $workshop->id }}">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="form-group">
          <label style="font-weight:700;">Merk *</label>
          <input type="text" name="brand" placeholder="Toyota, Honda, Yamaha..." required>
        </div>
        <div class="form-group">
          <label style="font-weight:700;">Model *</label>
          <input type="text" name="type" placeholder="Avanza, Beat, Vario..." required>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="form-group">
          <label style="font-weight:700;">Tahun *</label>
          <input type="number" name="year" min="1990" max="{{ date('Y')+1 }}" value="{{ date('Y') }}" required>
        </div>
        <div class="form-group">
          <label style="font-weight:700;">Nomor Polisi *</label>
          <input type="text" name="license_plate" placeholder="B 1234 ABC" required>
        </div>
      </div>
      <div class="form-group">
        <label>Warna (Opsional)</label>
        <input type="text" name="color" placeholder="Putih, Hitam, Silver...">
      </div>
      <button type="submit" class="btn btn--primary btn--full">Simpan Kendaraan</button>
    </form>
  </div>
</section>

@endsection

@section('scripts')
<script>
function updateTotal() {
  let total = 0;
  document.querySelectorAll('.service-checkbox:checked').forEach(function(cb) {
    var price = parseInt(cb.getAttribute('data-price')) || 0;
    total += price;
  });
  document.getElementById('totalPrice').textContent = 'Rp' + total.toLocaleString('id-ID');
}
</script>
@endsection
