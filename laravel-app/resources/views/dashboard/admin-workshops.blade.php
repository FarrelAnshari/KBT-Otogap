@extends('layouts.app')
@section('title', 'Kelola Bengkel')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <h1>Kelola Bengkel</h1>
    <p class="subtitle">Semua bengkel terdaftar.</p>
    @if(session('success'))<div class="alert alert--success"><p>{{ session('success') }}</p></div>@endif
    <div class="data-table">
      <table>
        <thead><tr><th>Nama</th><th>Pemilik</th><th>Kota</th><th>Verified</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($workshops as $w)
          <tr>
            <td><strong>{{ $w->name }}</strong></td>
            <td>{{ $w->user->name ?? '-' }}</td>
            <td>{{ $w->city->name ?? '-' }}</td>
            <td><span class="badge badge--{{ $w->is_verified ? 'green' : 'yellow' }}">{{ $w->is_verified ? 'Ya' : 'Belum' }}</span></td>
            <td>
              <form action="{{ route('admin.workshops.verify', $w->id) }}" method="POST" style="display:inline;">
                @csrf @method('PUT')
                <button type="submit" class="btn {{ $w->is_verified ? 'btn--danger' : 'btn--success' }} btn--sm">
                  {{ $w->is_verified ? 'Cabut Verifikasi' : 'Verifikasi' }}
                </button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $workshops->links() }}
  </div>
</div>
@endsection