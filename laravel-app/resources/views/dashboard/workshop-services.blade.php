@extends('layouts.app')
@section('title', 'Layanan Bengkel')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Layanan Bengkel</h1>
        <p class="subtitle">Kelola daftar layanan, tarif, dan jenis kendaraan yang didukung.</p>
      </div>
    </div>

    @if($services->count())
    <div tabindex="0" role="region" aria-label="Daftar layanan bengkel" class="table-wrapper" style="margin-bottom:28px;">
      <table>
        <thead>
          <tr><th>Nama Layanan</th><th>Kategori</th><th>Harga</th><th>Jenis Kendaraan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach($services as $s)
          <tr>
            <td><strong>{{ $s->name }}</strong></td>
            <td>{{ $s->serviceCategory->name ?? '-' }}</td>
            <td class="tabular-nums" style="font-weight:600;">{{ $s->price_formatted }}</td>
            <td style="text-transform:capitalize;">{{ $s->vehicle_type }}</td>
            <td>
              <form action="{{ route('workshop.services.destroy', $s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus layanan ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn--danger-soft btn--sm">Hapus</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif

    <div class="card" style="max-width:580px;">
      <h2 style="font-size:1.1rem;margin-bottom:14px;">Tambah Layanan Baru</h2>
      @if($errors->any())<div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
      <form method="POST" action="{{ route('workshop.services.store') }}" class="auth-form">
        @csrf
        <div class="form-group"><label>Nama Layanan *</label><input type="text" name="name" required placeholder="Contoh: Ganti Oli Mesin"></div>
        <div class="form-grid-2">
          <div class="form-group"><label>Kategori *</label>
            <select name="service_category_id" required>
              <option value="">-- Pilih --</option>
              @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
            </select>
          </div>
          <div class="form-group"><label>Harga (Rp) *</label><input type="number" name="price" min="0" required placeholder="75000"></div>
        </div>
        <div class="form-group"><label>Jenis Kendaraan *</label>
          <select name="vehicle_type" required>
            <option value="semua">Semua Kendaraan</option>
            <option value="mobil">Mobil</option>
            <option value="motor">Motor</option>
          </select>
        </div>
        <div class="form-group"><label>Deskripsi</label><textarea name="description" placeholder="Deskripsi singkat layanan"></textarea></div>
        <button type="submit" class="btn btn--primary btn--full">Tambah Layanan</button>
      </form>
    </div>
  </div>
</div>
@endsection
