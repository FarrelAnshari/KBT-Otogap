@extends('layouts.app')
@section('title', 'Kendaraan Saya')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    <h1>Kendaraan Saya</h1>
    <p class="subtitle">Kelola kendaraan untuk booking.</p>

    @if(session('success'))<div class="alert alert--success"><p>{{ session('success') }}</p></div>@endif
    @if(session('error'))<div class="alert alert--error"><p>{{ session('error') }}</p></div>@endif
    @if($errors->any())
    <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
    @endif

    @if(isset($vehicle))
    {{-- Edit Mode --}}
    <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px;max-width:500px;">
      <h3 style="margin-bottom:16px;">Edit Kendaraan</h3>
      <form method="POST" action="{{ route('customer.vehicles.update', $vehicle->id) }}" class="auth-form">
        @csrf @method('PUT')
        <div class="form-group"><label style="font-weight:700;">Merk *</label><input type="text" name="brand" value="{{ $vehicle->brand }}" required></div>
        <div class="form-group"><label style="font-weight:700;">Model *</label><input type="text" name="type" value="{{ $vehicle->type }}" required></div>
        <div class="form-group"><label style="font-weight:700;">Tahun *</label><input type="number" name="year" value="{{ $vehicle->year }}" min="1990" max="{{ date('Y')+1 }}" required></div>
        <div class="form-group"><label style="font-weight:700;">Nomor Polisi *</label><input type="text" name="license_plate" value="{{ $vehicle->license_plate }}" required></div>
        <div class="form-group"><label>Warna</label><input type="text" name="color" value="{{ $vehicle->color }}"></div>
        <div style="display:flex;gap:12px;">
          <button type="submit" class="btn btn--primary">Simpan Perubahan</button>
          <a href="{{ route('customer.vehicles') }}" class="btn btn--outline">Batal</a>
        </div>
      </form>
    </div>
    @else
    {{-- List Mode --}}
    @if($vehicles->count())
    <div class="cards-grid">
      @foreach($vehicles as $v)
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
          <div>
            <h3>🚗 {{ $v->brand }} {{ $v->type }}</h3>
            <p style="margin-top:4px;">Tahun: {{ $v->year }} · Plat: <strong>{{ $v->license_plate }}</strong> · Warna: {{ $v->color ?: '-' }}</p>
          </div>
        </div>
        <div style="display:flex;gap:8px;margin-top:12px;">
          <a href="{{ route('customer.vehicles.edit', $v->id) }}" class="btn btn--outline btn--sm">✏️ Edit</a>
          <form action="{{ route('customer.vehicles.destroy', $v->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn--danger btn--sm">🗑️ Hapus</button>
          </form>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <p style="color:var(--muted);margin-bottom:20px;">Belum ada kendaraan terdaftar.</p>
    @endif

    {{-- Form Tambah Kendaraan --}}
    <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px;max-width:500px;margin-top:24px;">
      <h3 style="margin-bottom:16px;">Tambah Kendaraan</h3>
      <form method="POST" action="{{ route('customer.vehicles.store') }}" class="auth-form">
        @csrf
        <div class="form-group"><label style="font-weight:700;">Merk *</label><input type="text" name="brand" placeholder="Toyota, Honda, Yamaha..." required></div>
        <div class="form-group"><label style="font-weight:700;">Model *</label><input type="text" name="type" placeholder="Avanza, Beat, Vario..." required></div>
        <div class="form-group"><label style="font-weight:700;">Tahun *</label><input type="number" name="year" min="1990" max="{{ date('Y')+1 }}" value="{{ date('Y') }}" required></div>
        <div class="form-group"><label style="font-weight:700;">Nomor Polisi *</label><input type="text" name="license_plate" placeholder="B 1234 ABC" required></div>
        <div class="form-group"><label>Warna (Opsional)</label><input type="text" name="color" placeholder="Putih, Hitam, Silver..."></div>
        <button type="submit" class="btn btn--primary btn--full">Tambah Kendaraan</button>
      </form>
    </div>
    @endif
  </div>
</div>
@endsection