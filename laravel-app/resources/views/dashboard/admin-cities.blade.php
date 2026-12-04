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

    <div tabindex="0" role="region" aria-label="Daftar kota terdaftar" class="table-wrapper" style="max-width:540px;margin-bottom:28px;">
      <table>
        <thead>
          <tr><th>Nama Kota</th><th>Jumlah Bengkel</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach($cities as $c)
          <tr>
            <td><strong>{{ $c->name }}</strong></td>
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

    <div class="card" style="max-width:440px;">
      <h2 style="font-size:1.08rem;margin-bottom:14px;">Tambah Kota</h2>
      <form method="POST" action="{{ route('admin.cities.store') }}" class="auth-form">
        @csrf
        <div class="form-group"><label>Nama Kota *</label><input type="text" name="name" required placeholder="Contoh: Denpasar"></div>
        <button type="submit" class="btn btn--primary btn--full">Tambah Kota</button>
      </form>
    </div>
  </div>
</div>
@endsection
