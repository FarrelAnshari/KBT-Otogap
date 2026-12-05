@extends('layouts.app')
@section('title', 'Kelola Kota')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Kelola Kota Jangkauan</h1>
        <p class="subtitle">Daftar kota yang tersedia pada filter pencarian bengkel.</p>
      </div>
    </div>

    <div tabindex="0" role="region" aria-label="Daftar kota terdaftar" class="table-wrapper" style="margin-bottom:28px;">
      <table>
        <thead>
          <tr><th>Nama Kota</th><th>Kecamatan</th><th>Jumlah Bengkel</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach($cities as $c)
          <tr>
            <td><strong>{{ $c->name }}</strong></td>
            <td>
              @if($c->districts->isNotEmpty())
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                  @foreach($c->districts as $d)
                    <form action="{{ route('admin.districts.destroy', $d->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kecamatan {{ $d->name }}?')">
                      @csrf @method('DELETE')
                      <span class="badge badge--gray" style="display:inline-flex;align-items:center;gap:6px;">
                        <span>{{ $d->name }}</span>
                        <button type="submit" aria-label="Hapus kecamatan {{ $d->name }}" style="border:0;background:transparent;color:var(--ink-muted);cursor:pointer;padding:0;line-height:1;font-weight:700;">&times;</button>
                      </span>
                    </form>
                  @endforeach
                </div>
              @else
                <span style="font-size:0.82rem;color:var(--ink-muted);">Belum ada kecamatan</span>
              @endif
            </td>
            <td class="tabular-nums">{{ $c->workshops_count }}</td>
            <td>
              <form action="{{ route('admin.cities.destroy', $c->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus kota ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn--danger-soft btn--sm">Hapus</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="cards-grid-2">
      <div class="card">
        <h2 style="font-size:1.08rem;margin-bottom:14px;">Tambah Kota</h2>
        <form method="POST" action="{{ route('admin.cities.store') }}" class="auth-form">
          @csrf
          <div class="form-group"><label>Nama Kota *</label><input type="text" name="name" required placeholder="Contoh: Denpasar"></div>
          <button type="submit" class="btn btn--primary btn--full">Tambah Kota</button>
        </form>
      </div>

      <div class="card">
        <h2 style="font-size:1.08rem;margin-bottom:14px;">Tambah Kecamatan</h2>
        <form method="POST" action="{{ route('admin.districts.store') }}" class="auth-form">
          @csrf
          <div class="form-group">
            <label>Pilih Kota *</label>
            <select name="city_id" required>
              <option value="">-- Pilih Kota --</option>
              @foreach($cities as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group"><label>Nama Kecamatan *</label><input type="text" name="name" required placeholder="Contoh: Tegalsari"></div>
          <button type="submit" class="btn btn--charcoal btn--full">Tambah Kecamatan</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
