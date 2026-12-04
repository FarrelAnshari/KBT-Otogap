@extends('layouts.app')
@section('title', 'Booking Servis - ' . $workshop->name)

@section('content')
<section class="container section" style="padding-top:28px;">
  <div style="margin-bottom:24px;">
    <a href="{{ route('workshops.show', $workshop->slug) }}" class="link-muted" style="display:inline-flex;align-items:center;gap:6px;margin-bottom:10px;">
      <i data-lucide="arrow-left" class="icon-sm"></i>
      <span>Kembali ke {{ $workshop->name }}</span>
    </a>
    <h1 style="font-size:clamp(1.5rem,2.6vw,2rem);">Jadwalkan Servis Kendaraan</h1>
    <p style="color:var(--ink-secondary);margin-top:4px;">{{ $workshop->name }} · {{ $workshop->location ?: $workshop->address }}</p>
  </div>

  @if(session('success'))
  <div class="alert alert--success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
  <div class="alert alert--error">{{ session('error') }}</div>
  @endif
  @if($errors->any())
  <div class="alert alert--error">
    @foreach($errors->all() as $error)
    <p>{{ $error }}</p>
    @endforeach
  </div>
  @endif

  <div class="booking-layout">
    <div>
      <form method="POST" action="{{ route('bookings.store') }}" id="bookingForm">
        @csrf
        <input type="hidden" name="workshop_id" value="{{ $workshop->id }}">

        {{-- STEP 01: KENDARAAN --}}
        <div class="booking-step-card">
          <div class="booking-step-head">
            <span class="booking-step-num">01</span>
            <h2 style="font-size:1.12rem;">Pilih Kendaraan</h2>
          </div>

          <div class="form-group">
            @if($vehicles->count())
            <label for="vehicleSelect">Kendaraan dari Garasi Anda *</label>
            <select name="vehicle_id" id="vehicleSelect" required onchange="updateBookingSummary()">
              <option value="">-- Pilih Kendaraan --</option>
              @foreach($vehicles as $v)
              <option value="{{ $v->id }}" {{ old('vehicle_id') == $v->id ? 'selected' : '' }}>
                {{ $v->brand }} {{ $v->type }} ({{ $v->year }}) — {{ $v->license_plate }}
              </option>
              @endforeach
            </select>
            @else
            <p style="color:var(--ink-secondary);font-size:0.9rem;margin-bottom:8px;">Anda belum memiliki kendaraan tersimpan. Tambahkan kendaraan di bawah terlebih dahulu.</p>
            @endif
          </div>

          <button type="button" class="btn btn--outline btn--sm" style="margin-top:12px;" onclick="toggleAddVehicle(true)">
            <i data-lucide="plus" class="icon-sm"></i>
            <span>Tambah Kendaraan Baru</span>
          </button>
        </div>

        {{-- STEP 02: JADWAL --}}
        <div class="booking-step-card">
          <div class="booking-step-head">
            <span class="booking-step-num">02</span>
            <h2 style="font-size:1.12rem;">Tanggal &amp; Jam Kedatangan</h2>
          </div>

          <div class="form-group" style="margin-bottom:16px;">
            <label for="bookingDate">Tanggal Booking *</label>
            <input type="date" id="bookingDate" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ old('booking_date', date('Y-m-d')) }}" onchange="updateBookingSummary()">
          </div>

          <div class="form-group">
            <label for="bookingTimeSelect">Pilih Jam Kedatangan *</label>
            <input type="hidden" name="booking_time" id="bookingTimeInput" value="{{ old('booking_time') }}" required>
            <div class="slot-grid" id="slotGrid">
              @foreach(range(8, 17) as $hour)
              @php $timeVal = sprintf('%02d:00', $hour); @endphp
              <button type="button" class="slot-btn {{ old('booking_time') === $timeVal ? 'is-selected' : '' }}" data-time="{{ $timeVal }}" onclick="selectTimeSlot('{{ $timeVal }}', this)">
                {{ $timeVal }}
              </button>
              @endforeach
            </div>
          </div>
        </div>

        {{-- STEP 03: LAYANAN & CATATAN --}}
        <div class="booking-step-card">
          <div class="booking-step-head">
            <span class="booking-step-num">03</span>
            <h2 style="font-size:1.12rem;">Pilih Layanan &amp; Keluhan</h2>
          </div>

          @if($workshop->services->count())
          <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px;" id="servicesList">
            @foreach($workshop->services as $service)
            <label class="service-option">
              <input type="checkbox" name="services[]" value="{{ $service->id }}" class="service-checkbox" data-name="{{ $service->name }}" data-price="{{ $service->price }}" onchange="updateBookingSummary()">
              <span style="flex:1;min-width:0;">
                <strong style="display:block;font-size:0.94rem;">{{ $service->name }}</strong>
                <span style="color:var(--ink-secondary);font-size:0.82rem;">{{ $service->description ?? ($service->serviceCategory->name ?? 'Layanan bengkel') }} · <span style="text-transform:capitalize;">{{ $service->vehicle_type }}</span></span>
              </span>
              <span class="tabular-nums" style="font-weight:700;color:var(--ink-primary);white-space:nowrap;">{{ $service->price_formatted }}</span>
            </label>
            @endforeach
          </div>
          @else
          <p style="color:var(--ink-secondary);margin-bottom:16px;">Belum ada layanan tersedia di bengkel ini.</p>
          @endif

          <div class="form-group">
            <label for="bookingNotes">Catatan Tambahan (Opsional)</label>
            <textarea id="bookingNotes" name="notes" placeholder="Contoh: transmisi matic, ada suara berdecit saat mengerem...">{{ old('notes') }}</textarea>
          </div>
        </div>
      </form>

      {{-- Inline Add Vehicle Panel --}}
      <div id="addVehicleSection" class="booking-step-card" style="display:none;border-color:var(--accent);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
          <h3 style="font-size:1.05rem;">Tambah Kendaraan ke Garasi</h3>
          <button type="button" class="btn btn--ghost btn--sm" onclick="toggleAddVehicle(false)" aria-label="Tutup form tambah kendaraan">
            <i data-lucide="x" class="icon-sm"></i>
          </button>
        </div>

        <form method="POST" action="{{ route('customer.vehicles.store') }}" class="auth-form">
          @csrf
          <input type="hidden" name="from_booking" value="1">
          <input type="hidden" name="workshop_id" value="{{ $workshop->id }}">

          <div class="form-grid-2">
            <div class="form-group">
              <label for="vBrand">Merk *</label>
              <input id="vBrand" type="text" name="brand" placeholder="Toyota, Honda, Yamaha..." required>
            </div>
            <div class="form-group">
              <label for="vType">Model *</label>
              <input id="vType" type="text" name="type" placeholder="Avanza, Beat, Vario..." required>
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label for="vYear">Tahun *</label>
              <input id="vYear" type="number" name="year" min="1990" max="{{ date('Y') + 1 }}" value="{{ date('Y') }}" required>
            </div>
            <div class="form-group">
              <label for="vPlate">Nomor Polisi *</label>
              <input id="vPlate" type="text" name="license_plate" placeholder="B 1234 ABC" required>
            </div>
          </div>

          <div class="form-group">
            <label for="vColor">Warna (Opsional)</label>
            <input id="vColor" type="text" name="color" placeholder="Putih, Hitam, Silver...">
          </div>

          <button type="submit" class="btn btn--charcoal btn--full">Simpan Kendaraan</button>
        </form>
      </div>
    </div>

    {{-- Sticky Summary Sidebar --}}
    <aside class="detail-sidebar">
      <div class="detail-panel" style="margin-bottom:0;">
        <h2 style="margin-bottom:14px;">Ringkasan Booking</h2>

        <div style="padding-bottom:14px;margin-bottom:14px;border-bottom:1px solid var(--border-crisp);">
          <div style="font-weight:700;">{{ $workshop->name }}</div>
          <div style="font-size:0.84rem;color:var(--ink-secondary);margin-top:2px;">{{ $workshop->address }}</div>
        </div>

        <div style="display:flex;flex-direction:column;gap:8px;font-size:0.88rem;padding-bottom:14px;margin-bottom:14px;border-bottom:1px solid var(--border-crisp);">
          <div style="display:flex;justify-content:space-between;gap:8px;">
            <span style="color:var(--ink-secondary);">Kendaraan</span>
            <strong id="sumVehicle" style="text-align:right;">Belum dipilih</strong>
          </div>
          <div style="display:flex;justify-content:space-between;gap:8px;">
            <span style="color:var(--ink-secondary);">Tanggal</span>
            <strong id="sumDate" class="tabular-nums">{{ old('booking_date', date('Y-m-d')) }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;gap:8px;">
            <span style="color:var(--ink-secondary);">Jam</span>
            <strong id="sumTime" class="tabular-nums">{{ old('booking_time') ?: 'Belum dipilih' }}</strong>
          </div>
        </div>

        <div style="margin-bottom:14px;">
          <div style="font-size:0.84rem;font-weight:600;color:var(--ink-secondary);margin-bottom:8px;">Layanan Dipilih</div>
          <div id="sumServices" style="font-size:0.86rem;color:var(--ink-muted);">Belum ada layanan dipilih.</div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px;background:var(--surface-page);border-radius:var(--radius-sm);margin-bottom:16px;">
          <span style="font-weight:600;">Estimasi Total</span>
          <strong id="totalPrice" class="tabular-nums" style="font-size:1.25rem;color:var(--accent);">Rp0</strong>
        </div>

        <button type="submit" form="bookingForm" class="btn btn--primary btn--full btn--lg" onclick="return validateBookingSubmit()">
          <i data-lucide="check-circle-2" class="icon"></i>
          <span>Konfirmasi Booking</span>
        </button>
      </div>
    </aside>
  </div>
</section>
@endsection

@section('scripts')
<script>
function toggleAddVehicle(show) {
  var section = document.getElementById('addVehicleSection');
  if (!section) return;
  section.style.display = show ? 'block' : 'none';
  if (show) section.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function selectTimeSlot(time, btn) {
  var input = document.getElementById('bookingTimeInput');
  if (input) input.value = time;
  document.querySelectorAll('.slot-btn').forEach(function(el) { el.classList.remove('is-selected'); });
  if (btn) btn.classList.add('is-selected');
  updateBookingSummary();
}

function updateBookingSummary() {
  var vehicleSelect = document.getElementById('vehicleSelect');
  var sumVehicle = document.getElementById('sumVehicle');
  if (sumVehicle && vehicleSelect) {
    var opt = vehicleSelect.options[vehicleSelect.selectedIndex];
    sumVehicle.textContent = (opt && opt.value) ? opt.text : 'Belum dipilih';
  }

  var dateInput = document.getElementById('bookingDate');
  var sumDate = document.getElementById('sumDate');
  if (dateInput && sumDate) sumDate.textContent = dateInput.value || '-';

  var timeInput = document.getElementById('bookingTimeInput');
  var sumTime = document.getElementById('sumTime');
  if (timeInput && sumTime) sumTime.textContent = timeInput.value || 'Belum dipilih';

  var checked = document.querySelectorAll('.service-checkbox:checked');
  var sumServices = document.getElementById('sumServices');
  var totalEl = document.getElementById('totalPrice');
  var total = 0;

  if (checked.length === 0) {
    if (sumServices) sumServices.innerHTML = '<span style="color:var(--ink-muted);">Belum ada layanan dipilih.</span>';
  } else {
    var html = '<div style="display:flex;flex-direction:column;gap:6px;">';
    checked.forEach(function(cb) {
      var price = parseInt(cb.dataset.price || '0', 10);
      total += price;
      html += '<div style="display:flex;justify-content:space-between;gap:8px;"><span>' + cb.dataset.name + '</span><span class="tabular-nums" style="font-weight:600;">Rp' + price.toLocaleString('id-ID') + '</span></div>';
    });
    html += '</div>';
    if (sumServices) sumServices.innerHTML = html;
  }

  if (totalEl) totalEl.textContent = 'Rp' + total.toLocaleString('id-ID');
}

function validateBookingSubmit() {
  var timeInput = document.getElementById('bookingTimeInput');
  if (timeInput && !timeInput.value) {
    window.showOtogapToast('Silakan pilih jam kedatangan terlebih dahulu.', 'error');
    return false;
  }
  var checked = document.querySelectorAll('.service-checkbox:checked');
  if (checked.length === 0) {
    window.showOtogapToast('Pilih minimal satu layanan terlebih dahulu.', 'error');
    return false;
  }
  return true;
}

document.addEventListener('DOMContentLoaded', updateBookingSummary);
</script>
@endsection
