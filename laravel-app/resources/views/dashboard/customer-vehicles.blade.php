@extends('layouts.app')
@section('title', 'Kendaraan Saya')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Garasi Kendaraan</h1>
        <p class="subtitle">Kelola data kendaraan Anda agar proses booking servis lebih cepat.</p>
      </div>
    </div>

    @if($errors->any())
    <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
    @endif

    @if(isset($vehicle))
    <div class="card" style="max-width:560px;">
      <h2 style="font-size:1.12rem;margin-bottom:16px;">Edit Kendaraan</h2>
      <form method="POST" action="{{ route('customer.vehicles.update', $vehicle->id) }}" class="auth-form">
        @csrf @method('PUT')
        <div class="form-grid-2">
          <div class="form-group"><label>Merk *</label><input type="text" name="brand" value="{{ old('brand', $vehicle->brand) }}" required></div>
          <div class="form-group"><label>Model *</label><input type="text" name="type" value="{{ old('type', $vehicle->type) }}" required></div>
        </div>
        <div class="form-grid-2">
          <div class="form-group">
            <label for="editVehicleCategory">Jenis Kendaraan *</label>
            <select id="editVehicleCategory" name="vehicle_category" required>
              <option value="mobil" {{ old('vehicle_category', $vehicle->vehicle_category ?? 'mobil') === 'mobil' ? 'selected' : '' }}>Mobil</option>
              <option value="motor" {{ old('vehicle_category', $vehicle->vehicle_category ?? 'mobil') === 'motor' ? 'selected' : '' }}>Motor</option>
            </select>
          </div>
          <div class="form-group"><label>Tahun *</label><input type="number" name="year" value="{{ old('year', $vehicle->year) }}" min="1990" max="{{ date('Y') + 1 }}" required></div>
        </div>
        <div class="form-grid-2">
          <div class="form-group"><label>Nomor Polisi *</label><input type="text" name="license_plate" value="{{ old('license_plate', $vehicle->license_plate) }}" required></div>
          <div class="form-group"><label>Warna</label><input type="text" name="color" value="{{ old('color', $vehicle->color) }}"></div>
        </div>
        <div class="form-group">
          <label for="editTaxDueDate">Jatuh Tempo Pajak STNK (Opsional)</label>
          <input id="editTaxDueDate" type="date" name="tax_due_date" value="{{ old('tax_due_date', $vehicle->tax_due_date?->format('Y-m-d')) }}">
        </div>
        <div style="display:flex;gap:10px;">
          <button type="submit" class="btn btn--primary">Simpan Perubahan</button>
          <a href="{{ route('customer.vehicles') }}" class="btn btn--outline">Batal</a>
        </div>
      </form>
    </div>
    @else
      @if($vehicles->count())
      <div class="cards-grid">
        @foreach($vehicles as $v)
        @php
          $tax = $v->tax_reminder;
          $isMotor = ($v->vehicle_category ?? 'mobil') === 'motor';
        @endphp
        <div class="card">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:8px;">
            <div style="display:flex;align-items:center;gap:10px;">
              <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="{{ $isMotor ? 'bike' : 'car' }}" class="icon-sm"></i></span>
              <div>
                <strong style="font-size:1rem;">{{ $v->brand }} {{ $v->type }}</strong>
                <div class="tabular-nums" style="font-size:0.84rem;color:var(--ink-secondary);">{{ $v->year }} · <strong>{{ $v->license_plate }}</strong></div>
              </div>
            </div>
            <span class="badge badge--gray">{{ $v->category_label }}</span>
          </div>
          <p style="font-size:0.84rem;color:var(--ink-muted);">Warna: {{ $v->color ?: '-' }}</p>
          <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;margin-top:8px;padding-top:8px;border-top:1px solid var(--border-crisp);">
            <span style="font-size:0.8rem;color:var(--ink-secondary);">
              Pajak STNK: <strong class="tabular-nums">{{ $v->tax_due_date ? $v->tax_due_date->format('d M Y') : '-' }}</strong>
            </span>
            <span class="badge badge--{{ $tax['badge'] }} tabular-nums">{{ $tax['label'] }}</span>
          </div>
          <div style="display:flex;gap:8px;margin-top:14px;flex-wrap:wrap;">
            <a href="{{ route('customer.service-history', ['vehicle_id' => $v->id]) }}" class="btn btn--outline btn--sm">
              <i data-lucide="book-open" class="icon-sm"></i> Buku Servis
            </a>
            <a href="{{ route('customer.vehicles.edit', $v->id) }}" class="btn btn--outline btn--sm">
              <i data-lucide="pencil" class="icon-sm"></i> Edit
            </a>
            <form action="{{ route('customer.vehicles.destroy', $v->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn--danger-soft btn--sm">
                <i data-lucide="trash-2" class="icon-sm"></i> Hapus
              </button>
            </form>
          </div>
        </div>
        @endforeach
      </div>
      @else
      <p style="color:var(--ink-secondary);margin-bottom:20px;">Belum ada kendaraan terdaftar.</p>
      @endif

      <div class="card" style="max-width:560px;">
        <h2 style="font-size:1.12rem;margin-bottom:16px;">Tambah Kendaraan Baru</h2>
        <form method="POST" action="{{ route('customer.vehicles.store') }}" class="auth-form">
          @csrf
          <div class="form-grid-2">
            <div class="form-group"><label>Merk *</label><input type="text" name="brand" value="{{ old('brand') }}" placeholder="Toyota, Honda, Yamaha..." required></div>
            <div class="form-group"><label>Model *</label><input type="text" name="type" value="{{ old('type') }}" placeholder="Avanza, Beat, Vario..." required></div>
          </div>
          <div class="form-grid-2">
            <div class="form-group">
              <label for="addVehicleCategory">Jenis Kendaraan *</label>
              <select id="addVehicleCategory" name="vehicle_category" required>
                <option value="mobil" {{ old('vehicle_category', 'mobil') === 'mobil' ? 'selected' : '' }}>Mobil</option>
                <option value="motor" {{ old('vehicle_category') === 'motor' ? 'selected' : '' }}>Motor</option>
              </select>
            </div>
            <div class="form-group"><label>Tahun *</label><input type="number" name="year" min="1990" max="{{ date('Y') + 1 }}" value="{{ old('year', date('Y')) }}" required></div>
          </div>
          <div class="form-grid-2">
            <div class="form-group"><label>Nomor Polisi *</label><input type="text" name="license_plate" value="{{ old('license_plate') }}" placeholder="B 1234 ABC" required></div>
            <div class="form-group"><label>Warna (Opsional)</label><input type="text" name="color" value="{{ old('color') }}" placeholder="Putih, Hitam, Silver..."></div>
          </div>
          <div class="form-group">
            <label for="addTaxDueDate">Jatuh Tempo Pajak STNK (Opsional)</label>
            <input id="addTaxDueDate" type="date" name="tax_due_date" value="{{ old('tax_due_date') }}">
          </div>
          <button type="submit" class="btn btn--primary btn--full">Tambah Kendaraan</button>
        </form>
      </div>
    @endif
  </div>
</div>
@endsection
