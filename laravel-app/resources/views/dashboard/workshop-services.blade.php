@extends('layouts.app')
@section('title', 'Layanan Bengkel')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <h1>Layanan Bengkel</h1>
    <p class="subtitle">Kelola daftar layanan dan harga.</p>
    @if(session('success'))<div class="alert alert--success"><p>{{ session('success') }}</p></div>@endif
    @if(session('error'))<div class="alert alert--error"><p>{{ session('error') }}</p></div>@endif

    @if($services->count())
    <div class="data-table" style="margin-bottom:32px;">
      <table>
        <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Jenis</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($services as $s)
          <tr>
            <td><strong>{{ $s->name }}</strong></td>
            <td>{{ $s->serviceCategory->name ?? '-' }}</td>
            <td>{{ $s->price_formatted }}</td>
            <td style="text-transform:capitalize;">{{ $s->vehicle_type }}</td>
            <td>
              <form action="{{ route('workshop.services.destroy', $s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus layanan ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif

    <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px;max-width:600px;">
      <h3 style="margin-bottom:16px;">Tambah Layanan</h3>
      @if($errors->any())<div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
      <form method="POST" action="{{ route('workshop.services.store') }}" class="auth-form">
        @csrf
        <div class="form-group"><label>Nama Layanan</label><input type="text" name="name" required placeholder="Contoh: Ganti Oli"></div>
        <div class="form-group"><label>Kategori</label>
          <select name="service_category_id" required>
            <option value="">-- Pilih --</option>
            @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
          </select>
        </div>
        <div class="form-group"><label>Harga (Rp)</label><input type="number" name="price" min="0" required></div>
        <div class="form-group"><label>Jenis Kendaraan</label>
          <select name="vehicle_type" required>
            <option value="semua">Semua</option><option value="mobil">Mobil</option><option value="motor">Motor</option>
          </select>
        </div>
        <div class="form-group"><label>Deskripsi</label><textarea name="description" placeholder="Deskripsi layanan"></textarea></div>
        <button type="submit" class="btn btn--primary btn--full">Tambah Layanan</button>
      </form>
    </div>
  </div>
</div>
@endsection