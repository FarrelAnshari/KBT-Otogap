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
    <div class="card" style="max-width:540px;">
      <h2 style="font-size:1.12rem;margin-bottom:16px;">Edit Kendaraan</h2>
      <form method="POST" action="{{ route('customer.vehicles.update', $vehicle->id) }}" class="auth-form">
        @csrf @method('PUT')
        <div class="form-grid-2">
          <div class="form-group"><label>Merk *</label><input type="text" name="brand" value="{{ $vehicle->brand }}" required></div>
          <div class="form-group"><label>Model *</label><input type="text" name="type" value="{{ $vehicle->type }}" required></div>
        </div>
        <div class="form-grid-2">
          <div class="form-group"><label>Tahun *</label><input type="number" name="year" value="{{ $vehicle->year }}" min="1990" max="{{ date('Y') + 1 }}" required></div>
          <div class="form-group"><label>Nomor Polisi *</label><input type="text" name="license_plate" value="{{ $vehicle->license_plate }}" required></div>
        </div>
        <div class="form-group"><label>Warna</label><input type="text" name="color" value="{{ $vehicle->color }}"></div>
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
        <div class="card">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
            <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="car" class="icon-sm"></i></span>
            <div>
              <strong style="font-size:1rem;">{{ $v->brand }} {{ $v->type }}</strong>
              <div class="tabular-nums" style="font-size:0.84rem;color:var(--ink-secondary);">{{ $v->year }} · <strong>{{ $v->license_plate }}</strong></div>
            </div>
          </div>
          <p style="font-size:0.84rem;color:var(--ink-muted);">Warna: {{ $v->color ?: '-' }}</p>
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

      <div class="card" style="max-width:540px;">
        <h2 style="font-size:1.12rem;margin-bottom:16px;">Tambah Kendaraan Baru</h2>
        <form method="POST" action="{{ route('customer.vehicles.store') }}" class="auth-form">
          @csrf
          <div class="form-grid-2">
            <div class="form-group"><label>Merk *</label><input type="text" name="brand" placeholder="Toyota, Honda, Yamaha..." required></div>
            <div class="form-group"><label>Model *</label><input type="text" name="type" placeholder="Avanza, Beat, Vario..." required></div>
          </div>
          <div class="form-grid-2">
            <div class="form-group"><label>Tahun *</label><input type="number" name="year" min="1990" max="{{ date('Y') + 1 }}" value="{{ date('Y') }}" required></div>
            <div class="form-group"><label>Nomor Polisi *</label><input type="text" name="license_plate" placeholder="B 1234 ABC" required></div>
          </div>
          <div class="form-group"><label>Warna (Opsional)</label><input type="text" name="color" placeholder="Putih, Hitam, Silver..."></div>
          <button type="submit" class="btn btn--primary btn--full">Tambah Kendaraan</button>
        </form>
      </div>
    @endif
  </div>
</div>
@endsection
