@extends('layouts.app')
@section('title', 'Booking Servis - ' . $workshop->name)

@php
$paymentIcon = function ($name) {
    $lower = strtolower($name ?? '');
    if (str_contains($lower, 'transfer') || str_contains($lower, 'bank')) return 'landmark';
    if (str_contains($lower, 'wallet') || str_contains($lower, 'ovo') || str_contains($lower, 'gopay')) return 'wallet';
    return 'banknote';
};
@endphp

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
            <select name="vehicle_id" id="vehicleSelect" required onchange="onVehicleChanged()">
              <option value="">-- Pilih Kendaraan --</option>
              @foreach($vehicles as $v)
              <option value="{{ $v->id }}" data-vehicle-category="{{ $v->vehicle_category ?? 'mobil' }}" {{ (string) old('vehicle_id', request('vehicle_id')) === (string) $v->id ? 'selected' : '' }}>
                [{{ $v->category_label }}] {{ $v->brand }} {{ $v->type }} ({{ $v->year }}) — {{ $v->license_plate }}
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

        {{-- STEP 02: JADWAL DINAMIS --}}
        <div class="booking-step-card">
          <div class="booking-step-head">
            <span class="booking-step-num">02</span>
            <h2 style="font-size:1.12rem;">Tanggal &amp; Jam Kedatangan</h2>
          </div>

          <div class="form-group" style="margin-bottom:16px;">
            <label for="bookingDate">Tanggal Booking *</label>
            <input type="date" id="bookingDate" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ old('booking_date', date('Y-m-d')) }}" onchange="loadAvailableSlots()">
          </div>

          <div class="form-group">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
              <label for="bookingTimeInput">Pilih Jam Kedatangan *</label>
              <span id="hoursCaption" class="tabular-nums" style="font-size:0.8rem;color:var(--ink-muted);">Memuat slot...</span>
            </div>
            <input type="hidden" name="booking_time" id="bookingTimeInput" value="{{ old('booking_time') }}" required>
            <div id="slotContainer">
              <div class="slot-grid" id="slotGrid"></div>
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
          <div id="serviceFilterNotice" style="display:none;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:9px 12px;margin-bottom:10px;border-radius:8px;background:var(--surface-page);border:1px solid var(--border-crisp);font-size:0.82rem;">
            <span id="serviceFilterText" style="color:var(--ink-secondary);"></span>
            <button type="button" id="toggleAllServicesBtn" class="btn btn--outline btn--sm" onclick="toggleShowAllServices()">Tampilkan semua</button>
          </div>
          <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:18px;" id="servicesList">
            @foreach($workshop->services as $service)
            <label class="service-option" data-vehicle-type="{{ strtolower($service->vehicle_type ?? 'semua') }}">
              <input type="checkbox" name="services[]" value="{{ $service->id }}" class="service-checkbox" data-name="{{ $service->name }}" data-price="{{ $service->price }}" {{ in_array($service->id, old('services', [])) ? 'checked' : '' }} onchange="onServicesChanged()">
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

        {{-- STEP 04: PEMBAYARAN & KODE PROMO --}}
        <div class="booking-step-card">
          <div class="booking-step-head">
            <span class="booking-step-num">04</span>
            <h2 style="font-size:1.12rem;">Metode Pembayaran &amp; Kode Promo</h2>
          </div>

          <div class="form-group" style="margin-bottom:18px;">
            <label>Pilih Metode Pembayaran *</label>
            @if($paymentMethods->count())
            <div class="payment-grid">
              @foreach($paymentMethods as $pm)
              @php
                $isChecked = old('payment_method_id') ? (old('payment_method_id') == $pm->id) : $loop->first;
              @endphp
              <label class="payment-option">
                <input type="radio" name="payment_method_id" value="{{ $pm->id }}" data-label="{{ $pm->name }}" {{ $isChecked ? 'checked' : '' }} onchange="updateBookingSummary()">
                <i data-lucide="{{ $paymentIcon($pm->name) }}" class="icon-sm" style="color:var(--accent);"></i>
                <span style="font-weight:600;font-size:0.88rem;">{{ $pm->name }}</span>
              </label>
              @endforeach
            </div>
            @endif
          </div>

          <div class="form-group">
            <label for="promoCodeInput">Kode Promo (Opsional)</label>
            <div class="promo-row">
              <input type="text" name="promo_code" id="promoCodeInput" value="{{ old('promo_code') }}" placeholder="Contoh: HEMAT20">
              <button type="button" class="btn btn--charcoal btn--sm" style="height:40px;" onclick="applyPromoCode()">Terapkan</button>
            </div>
            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px;align-items:center;">
              <span style="font-size:0.78rem;color:var(--ink-muted);">Kode tersedia:</span>
              <button type="button" class="chip-btn" style="padding:3px 9px;font-size:0.76rem;" onclick="pickPromo('HEMAT20')">HEMAT20</button>
              <button type="button" class="chip-btn" style="padding:3px 9px;font-size:0.76rem;" onclick="pickPromo('SERVIS10')">SERVIS10</button>
              <button type="button" class="chip-btn" style="padding:3px 9px;font-size:0.76rem;" onclick="pickPromo('OTOGAP50')">OTOGAP50</button>
            </div>
            <p id="promoFeedback" style="font-size:0.82rem;margin-top:6px;min-height:18px;"></p>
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
              <label for="vCat">Jenis Kendaraan *</label>
              <select id="vCat" name="vehicle_category" required>
                <option value="mobil">Mobil</option>
                <option value="motor">Motor</option>
              </select>
            </div>
            <div class="form-group">
              <label for="vYear">Tahun *</label>
              <input id="vYear" type="number" name="year" min="1990" max="{{ date('Y') + 1 }}" value="{{ date('Y') }}" required>
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label for="vPlate">Nomor Polisi *</label>
              <input id="vPlate" type="text" name="license_plate" placeholder="B 1234 ABC" required>
            </div>
            <div class="form-group">
              <label for="vColor">Warna (Opsional)</label>
              <input id="vColor" type="text" name="color" placeholder="Putih, Hitam, Silver...">
            </div>
          </div>

          <div class="form-group">
            <label for="vTax">Jatuh Tempo Pajak STNK (Opsional)</label>
            <input id="vTax" type="date" name="tax_due_date">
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
          <div style="display:flex;justify-content:space-between;gap:8px;">
            <span style="color:var(--ink-secondary);">Pembayaran</span>
            <strong id="sumPayment">-</strong>
          </div>
        </div>

        <div style="margin-bottom:14px;">
          <div style="font-size:0.84rem;font-weight:600;color:var(--ink-secondary);margin-bottom:8px;">Layanan Dipilih</div>
          <div id="sumServices" style="font-size:0.86rem;color:var(--ink-muted);">Belum ada layanan dipilih.</div>
        </div>

        <div style="display:flex;flex-direction:column;gap:6px;padding:12px 14px;background:var(--surface-page);border-radius:var(--radius-sm);margin-bottom:16px;">
          <div style="display:flex;justify-content:space-between;font-size:0.86rem;color:var(--ink-secondary);">
            <span>Subtotal</span>
            <span id="subtotalPrice" class="tabular-nums">Rp0</span>
          </div>
          <div id="discountRow" style="display:none;justify-content:space-between;font-size:0.86rem;color:var(--success);font-weight:600;">
            <span>Diskon Promo</span>
            <span id="discountPrice" class="tabular-nums">-Rp0</span>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;padding-top:6px;border-top:1px solid var(--border-crisp);">
            <span style="font-weight:700;">Total Akhir</span>
            <strong id="totalPrice" class="tabular-nums" style="font-size:1.25rem;color:var(--accent);">Rp0</strong>
          </div>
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
var currentSubtotal = 0;
var appliedDiscount = 0;
var showAllServicesOverride = false;

function filterServicesByVehicle() {
  var vehicleSelect = document.getElementById('vehicleSelect');
  var options = document.querySelectorAll('#servicesList .service-option');
  var notice = document.getElementById('serviceFilterNotice');
  var textEl = document.getElementById('serviceFilterText');
  var toggleBtn = document.getElementById('toggleAllServicesBtn');
  if (!vehicleSelect || !options.length) return;

  var selected = vehicleSelect.options[vehicleSelect.selectedIndex];
  var category = selected && selected.value ? (selected.getAttribute('data-vehicle-category') || 'mobil').toLowerCase() : '';

  if (!category) {
    options.forEach(function(row) { row.style.display = ''; });
    if (notice) notice.style.display = 'none';
    return;
  }

  var hiddenCount = 0;
  options.forEach(function(row) {
    var svcType = (row.getAttribute('data-vehicle-type') || 'semua').toLowerCase();
    var compatible = svcType === 'semua' || svcType === '' || svcType === category;
    if (!compatible) hiddenCount++;

    if (!showAllServicesOverride && !compatible) {
      row.style.display = 'none';
      var cb = row.querySelector('.service-checkbox');
      if (cb && cb.checked) cb.checked = false;
    } else {
      row.style.display = '';
    }
  });

  if (notice && textEl && toggleBtn) {
    if (hiddenCount > 0) {
      var labelCat = category === 'motor' ? 'Motor' : 'Mobil';
      notice.style.display = 'flex';
      textEl.textContent = showAllServicesOverride
        ? 'Menampilkan seluruh layanan (termasuk yang bukan ' + labelCat + ').'
        : 'Menampilkan layanan cocok untuk ' + labelCat + ' (' + hiddenCount + ' layanan lain disembunyikan).';
      toggleBtn.textContent = showAllServicesOverride ? 'Filter sesuai kendaraan' : 'Tampilkan semua';
    } else {
      notice.style.display = 'none';
    }
  }
}

function toggleShowAllServices() {
  showAllServicesOverride = !showAllServicesOverride;
  filterServicesByVehicle();
  onServicesChanged();
}

function onVehicleChanged() {
  showAllServicesOverride = false;
  filterServicesByVehicle();
  onServicesChanged();
}

function toggleAddVehicle(show) {
  var section = document.getElementById('addVehicleSection');
  if (!section) return;
  section.style.display = show ? 'block' : 'none';
  if (show) section.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function selectTimeSlot(time, btn) {
  if (btn && btn.disabled) return;
  var input = document.getElementById('bookingTimeInput');
  if (input) input.value = time;
  document.querySelectorAll('.slot-btn').forEach(function(el) { el.classList.remove('is-selected'); });
  if (btn) btn.classList.add('is-selected');
  updateBookingSummary();
}

function loadAvailableSlots() {
  var dateEl = document.getElementById('bookingDate');
  var container = document.getElementById('slotContainer');
  var hoursCaption = document.getElementById('hoursCaption');
  var timeInput = document.getElementById('bookingTimeInput');
  if (!dateEl || !container) return;

  var dateVal = dateEl.value;
  var selectedTime = timeInput ? timeInput.value : '';
  updateBookingSummary();

  fetch('{{ route('bookings.slots') }}?workshop_id={{ $workshop->id }}&date=' + encodeURIComponent(dateVal))
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (hoursCaption) {
        hoursCaption.textContent = data.closed ? 'Tutup' : 'Jam buka: ' + (data.hours || '08:00 - 17:00');
      }

      if (data.closed || !data.slots || !data.slots.length) {
        if (timeInput) timeInput.value = '';
        container.innerHTML = '<div class="slot-closed-banner">Bengkel tutup pada tanggal yang dipilih. Silakan pilih tanggal lain.</div>';
        updateBookingSummary();
        return;
      }

      var anyAvailable = false;
      var html = '<div class="slot-grid" id="slotGrid">';
      data.slots.forEach(function(slot) {
        var isSelected = selectedTime === slot.time && slot.available;
        if (slot.available) anyAvailable = true;
        var cls = 'slot-btn' + (isSelected ? ' is-selected' : '') + (!slot.available ? ' is-disabled' : '');
        var titleText = slot.is_full ? 'Penuh' : (slot.is_past ? 'Sudah lewat' : 'Tersedia (' + (slot.capacity - slot.booked_count) + ' slot)');
        html += '<button type="button" class="' + cls + '" data-time="' + slot.time + '" title="' + titleText + '" ' + (!slot.available ? 'disabled' : '') + ' onclick="selectTimeSlot(\'' + slot.time + '\', this)">' + slot.time + '</button>';
      });
      html += '</div>';

      if (!anyAvailable) {
        html += '<p style="font-size:0.82rem;color:var(--warning);margin-top:8px;">Semua slot jam hari ini sudah lewat atau penuh. Silakan pilih tanggal besok.</p>';
      }

      container.innerHTML = html;

      if (timeInput && timeInput.value) {
        var stillValid = data.slots.some(function(s) { return s.time === timeInput.value && s.available; });
        if (!stillValid) timeInput.value = '';
      }
      updateBookingSummary();
    })
    .catch(function() {
      if (hoursCaption) hoursCaption.textContent = '';
    });
}

function onServicesChanged() {
  updateBookingSummary();
  var code = document.getElementById('promoCodeInput') ? document.getElementById('promoCodeInput').value.trim() : '';
  if (code) {
    applyPromoCode(true);
  }
}

function pickPromo(code) {
  var input = document.getElementById('promoCodeInput');
  if (input) input.value = code;
  applyPromoCode(false);
}

function applyPromoCode(silent) {
  var input = document.getElementById('promoCodeInput');
  var feedback = document.getElementById('promoFeedback');
  if (!input || !feedback) return;
  var code = input.value.trim();

  if (!code) {
    appliedDiscount = 0;
    feedback.textContent = '';
    updateBookingSummary();
    return;
  }

  fetch('{{ route('bookings.checkPromo') }}?code=' + encodeURIComponent(code) + '&subtotal=' + encodeURIComponent(currentSubtotal))
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data.valid) {
        appliedDiscount = parseInt(data.discount || 0, 10);
        input.value = data.code || code.toUpperCase();
        feedback.style.color = 'var(--success)';
        feedback.textContent = data.message;
      } else {
        appliedDiscount = 0;
        feedback.style.color = silent ? 'var(--ink-muted)' : 'var(--danger)';
        feedback.textContent = data.message;
      }
      updateBookingSummary();
    });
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

  var checkedPay = document.querySelector('input[name="payment_method_id"]:checked');
  var sumPayment = document.getElementById('sumPayment');
  if (sumPayment) sumPayment.textContent = checkedPay ? (checkedPay.dataset.label || '-') : '-';

  var checked = document.querySelectorAll('.service-checkbox:checked');
  var sumServices = document.getElementById('sumServices');
  var subtotalEl = document.getElementById('subtotalPrice');
  var discountRow = document.getElementById('discountRow');
  var discountEl = document.getElementById('discountPrice');
  var totalEl = document.getElementById('totalPrice');
  var subtotal = 0;

  if (checked.length === 0) {
    if (sumServices) sumServices.innerHTML = '<span style="color:var(--ink-muted);">Belum ada layanan dipilih.</span>';
    appliedDiscount = 0;
  } else {
    var html = '<div style="display:flex;flex-direction:column;gap:6px;">';
    checked.forEach(function(cb) {
      var price = parseInt(cb.dataset.price || '0', 10);
      subtotal += price;
      html += '<div style="display:flex;justify-content:space-between;gap:8px;"><span>' + cb.dataset.name + '</span><span class="tabular-nums" style="font-weight:600;">Rp' + price.toLocaleString('id-ID') + '</span></div>';
    });
    html += '</div>';
    if (sumServices) sumServices.innerHTML = html;
  }

  currentSubtotal = subtotal;
  var effectiveDiscount = Math.min(subtotal, appliedDiscount);
  var finalTotal = Math.max(0, subtotal - effectiveDiscount);

  if (subtotalEl) subtotalEl.textContent = 'Rp' + subtotal.toLocaleString('id-ID');
  if (discountRow && discountEl) {
    if (effectiveDiscount > 0) {
      discountRow.style.display = 'flex';
      discountEl.textContent = '-Rp' + effectiveDiscount.toLocaleString('id-ID');
    } else {
      discountRow.style.display = 'none';
    }
  }
  if (totalEl) totalEl.textContent = 'Rp' + finalTotal.toLocaleString('id-ID');
}

function validateBookingSubmit() {
  var timeInput = document.getElementById('bookingTimeInput');
  if (timeInput && !timeInput.value) {
    window.showOtogapToast('Silakan pilih jam kedatangan yang tersedia.', 'error');
    return false;
  }
  var checked = document.querySelectorAll('.service-checkbox:checked');
  if (checked.length === 0) {
    window.showOtogapToast('Pilih minimal satu layanan terlebih dahulu.', 'error');
    return false;
  }
  return true;
}

document.addEventListener('DOMContentLoaded', function() {
  filterServicesByVehicle();
  updateBookingSummary();
  loadAvailableSlots();
});
</script>
@endsection
