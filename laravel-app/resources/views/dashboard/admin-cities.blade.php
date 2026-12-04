@extends('layouts.app')
@section('title', 'Kelola Kota')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <h1>Kelola Kota</h1>
    @if(session('success'))<div class="alert alert--success"><p>{{ session('success') }}</p></div>@endif
    <div class="data-table" style="max-width:500px;margin-bottom:32px;">
      <table>
        <thead><tr><th>Nama</th><th>Bengkel</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($cities as $c)
          <tr>
            <td><strong>{{ $c->name }}</strong></td>
            <td>{{ $c->workshops_count }}</td>
            <td>
              <form action="{{ route('admin.cities.destroy', $c->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn--danger btn--sm">Hapus</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:24px;max-width:400px;">
      <h3 style="margin-bottom:12px;">Tambah Kota</h3>
      <form method="POST" action="{{ route('admin.cities.store') }}" class="auth-form">
        @csrf
        <div class="form-group"><label>Nama Kota</label><input type="text" name="name" required></div>
        <button type="submit" class="btn btn--primary btn--full">Tambah</button>
      </form>
    </div>
  </div>
</div>
@endsection