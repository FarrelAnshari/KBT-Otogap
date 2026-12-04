@extends('layouts.app')
@section('title', 'Kelola Kategori')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <h1>Kelola Kategori Layanan</h1>
    @if(session('success'))<div class="alert alert--success"><p>{{ session('success') }}</p></div>@endif
    <div class="data-table" style="max-width:600px;margin-bottom:32px;">
      <table>
        <thead><tr><th>Icon</th><th>Nama</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($categories as $c)
          <tr>
            <td>{{ $c->icon ?? '🔧' }}</td>
            <td><strong>{{ $c->name }}</strong></td>
            <td>
              <form action="{{ route('admin.categories.destroy', $c->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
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
      <h3 style="margin-bottom:12px;">Tambah Kategori</h3>
      <form method="POST" action="{{ route('admin.categories.store') }}" class="auth-form">
        @csrf
        <div class="form-group"><label>Icon (emoji)</label><input type="text" name="icon" placeholder="🔧" maxlength="10"></div>
        <div class="form-group"><label>Nama</label><input type="text" name="name" required></div>
        <button type="submit" class="btn btn--primary btn--full">Tambah</button>
      </form>
    </div>
  </div>
</div>
@endsection