@extends('layouts.app')
@section('title', 'Kelola Kategori')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Kelola Kategori Layanan</h1>
        <p class="subtitle">Daftar kategori perawatan kendaraan yang tampil di katalog pencarian.</p>
      </div>
    </div>

    <div tabindex="0" role="region" aria-label="Daftar kategori layanan" class="table-wrapper" style="max-width:640px;margin-bottom:28px;">
      <table>
        <thead>
          <tr><th>Nama Kategori</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach($categories as $c)
          <tr>
            <td><strong>{{ $c->name }}</strong></td>
            <td>
              <form action="{{ route('admin.categories.destroy', $c->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus kategori ini?')">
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
      <h2 style="font-size:1.08rem;margin-bottom:14px;">Tambah Kategori</h2>
      <form method="POST" action="{{ route('admin.categories.store') }}" class="auth-form">
        @csrf
        <div class="form-group"><label>Nama Kategori *</label><input type="text" name="name" required placeholder="Contoh: Servis AC"></div>
        <button type="submit" class="btn btn--primary btn--full">Tambah Kategori</button>
      </form>
    </div>
  </div>
</div>
@endsection
