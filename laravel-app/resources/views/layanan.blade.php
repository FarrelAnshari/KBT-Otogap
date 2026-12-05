@extends('layouts.app')
@section('title', 'Kategori Layanan')

@php
$categoryIcon = function ($name) {
    $lower = strtolower($name ?? '');
    if (str_contains($lower, 'mobil')) return 'car';
    if (str_contains($lower, 'motor')) return 'bike';
    if (str_contains($lower, 'ban')) return 'disc';
    if (str_contains($lower, 'body') || str_contains($lower, 'cat')) return 'paintbrush';
    if (str_contains($lower, 'aki') || str_contains($lower, 'listrik')) return 'battery-charging';
    if (str_contains($lower, 'spare') || str_contains($lower, 'part')) return 'package';
    if (str_contains($lower, 'ac')) return 'wind';
    return 'wrench';
};
@endphp

@section('content')
<section class="page-header">
  <div class="container">
    <div class="page-header__kicker">
      <i data-lucide="wrench" class="icon-sm"></i>
      <span>Katalog Layanan</span>
    </div>
    <h1>Layanan Perawatan Kendaraan</h1>
    <p>Pilih kategori servis untuk langsung melihat bengkel mitra yang menyediakan layanan terkait beserta kisaran biayanya.</p>
  </div>
</section>

<section class="container section">
  <div class="category-grid category-grid--3">
    @forelse($categories as $category)
    <a href="{{ route('workshops.index', ['category' => $category->id]) }}" class="category-card">
      <div class="category-card__icon">
        <i data-lucide="{{ $categoryIcon($category->name) }}" class="icon-lg"></i>
      </div>
      <div class="category-card__name">{{ $category->name }}</div>
      <p class="category-card__desc">{{ $category->description ?: 'Layanan perawatan dan perbaikan kendaraan oleh teknisi berpengalaman.' }}</p>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:10px;border-top:1px solid var(--surface-subtle);">
        <span class="category-card__count tabular-nums" style="margin-top:0;">{{ $category->services_count ?? 0 }} layanan</span>
        <span class="link-action" style="font-size:0.84rem;">
          <span>Cari bengkel</span>
          <i data-lucide="arrow-right" class="icon-sm"></i>
        </span>
      </div>
    </a>
    @empty
    <div class="empty-state" style="grid-column:1/-1;">
      <div class="empty-state__icon"><i data-lucide="wrench" class="icon"></i></div>
      <h3>Belum ada kategori layanan</h3>
      <p>Kategori layanan akan tampil setelah ditambahkan oleh admin.</p>
    </div>
    @endforelse
  </div>
</section>

@if(!empty($estimatorData))
<section class="container section" style="padding-top:0;">
  <div class="card" style="padding:28px;border:1px solid var(--border-crisp);">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:20px;">
      <div>
        <span class="section__label">Simulasi Tarif</span>
        <h2 style="font-size:1.45rem;margin-top:4px;">Kalkulator Estimasi Biaya Servis</h2>
        <p style="color:var(--ink-secondary);font-size:0.92rem;margin-top:4px;">Pilih jenis kendaraan dan layanan yang dibutuhkan untuk melihat kisaran tarif dari seluruh bengkel mitra OtoGap.</p>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;" role="group" aria-label="Pilih jenis kendaraan">
        <button type="button" class="chip-btn is-active" data-est-vehicle="semua" onclick="setEstimatorVehicle('semua', this)">Semua</button>
        <button type="button" class="chip-btn" data-est-vehicle="mobil" onclick="setEstimatorVehicle('mobil', this)">Mobil</button>
        <button type="button" class="chip-btn" data-est-vehicle="motor" onclick="setEstimatorVehicle('motor', this)">Motor</button>
      </div>
    </div>

    <div class="grid-3" id="estimatorOptions" style="margin-bottom:22px;">
      @foreach($estimatorData as $item)
        <label class="card" style="padding:14px 16px;display:flex;align-items:flex-start;gap:10px;cursor:pointer;box-shadow:none;background:var(--surface-page);">
          <input type="checkbox" class="estimator-cat-check" value="{{ $item['id'] }}" onchange="recalcEstimator()" style="margin-top:3px;width:16px;height:16px;">
          <div style="flex:1;min-width:0;">
            <strong style="display:block;font-size:0.95rem;">{{ $item['name'] }}</strong>
            <span class="tabular-nums estimator-item-price" data-cat-id="{{ $item['id'] }}" style="font-size:0.82rem;color:var(--ink-secondary);"></span>
          </div>
        </label>
      @endforeach
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;padding:18px 20px;border-radius:12px;background:var(--charcoal-900);color:#FFFFFF;">
      <div>
        <div style="font-size:0.8rem;color:#B4B8C4;text-transform:uppercase;letter-spacing:0.05em;">Estimasi Total Biaya (<span id="estSelectedCount">0</span> layanan)</div>
        <div id="estTotalRange" class="tabular-nums" style="font-family:var(--font-display);font-size:1.55rem;font-weight:700;margin-top:2px;color:#FDBA8C;">Rp0</div>
      </div>
      <a href="{{ route('workshops.index') }}" id="estSearchBtn" class="btn btn--primary">
        <i data-lucide="map-pin" class="icon-sm"></i>
        <span>Cari Bengkel Cocok</span>
      </a>
    </div>
  </div>
</section>
@endif
@endsection

@section('scripts')
<script>
var ESTIMATOR_DATA = @json($estimatorData ?? []);
var estVehicle = 'semua';

function formatIdr(n) {
  return 'Rp' + Number(n || 0).toLocaleString('id-ID');
}

function setEstimatorVehicle(vt, btn) {
  estVehicle = vt;
  document.querySelectorAll('[data-est-vehicle]').forEach(function(b) {
    b.classList.toggle('is-active', b.getAttribute('data-est-vehicle') === vt);
  });
  recalcEstimator();
}

function recalcEstimator() {
  document.querySelectorAll('.estimator-item-price[data-cat-id]').forEach(function(span) {
    var cid = Number(span.getAttribute('data-cat-id'));
    var row = ESTIMATOR_DATA.find(function(x) { return Number(x.id) === cid; });
    if (!row || !row.prices[estVehicle]) return;
    var p = row.prices[estVehicle];
    span.textContent = p.min === p.max ? formatIdr(p.min) : (formatIdr(p.min) + ' – ' + formatIdr(p.max));
  });

  var minTotal = 0;
  var maxTotal = 0;
  var selectedIds = [];

  document.querySelectorAll('.estimator-cat-check:checked').forEach(function(cb) {
    var cid = Number(cb.value);
    var row = ESTIMATOR_DATA.find(function(x) { return Number(x.id) === cid; });
    if (row && row.prices[estVehicle]) {
      minTotal += Number(row.prices[estVehicle].min || 0);
      maxTotal += Number(row.prices[estVehicle].max || 0);
      selectedIds.push(cid);
    }
  });

  var countEl = document.getElementById('estSelectedCount');
  var totalEl = document.getElementById('estTotalRange');
  var searchBtn = document.getElementById('estSearchBtn');
  if (countEl) countEl.textContent = String(selectedIds.length);
  if (totalEl) {
    if (selectedIds.length === 0) totalEl.textContent = 'Rp0';
    else if (minTotal === maxTotal) totalEl.textContent = formatIdr(minTotal);
    else totalEl.textContent = formatIdr(minTotal) + ' – ' + formatIdr(maxTotal);
  }
  if (searchBtn) {
    var params = new URLSearchParams();
    if (estVehicle !== 'semua') params.set('vehicle_type', estVehicle);
    if (selectedIds.length > 0) params.set('category', String(selectedIds[0]));
    var qs = params.toString();
    searchBtn.href = "{{ route('workshops.index') }}" + (qs ? '?' + qs : '');
  }
}

document.addEventListener('DOMContentLoaded', recalcEstimator);
</script>
@endsection
