@extends('layouts.app')
@section('title', 'Kelola Users')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Kelola Pengguna</h1>
        <p class="subtitle">Atur peran akses akun pelanggan, mitra bengkel, dan admin.</p>
      </div>
    </div>

    <form method="GET" action="{{ route('admin.users') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px;">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..." class="finder-input" style="max-width:260px;height:38px;">
      <select name="role" class="finder-select" style="height:38px;" aria-label="Filter peran">
        <option value="">Semua Peran</option>
        <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
        <option value="bengkel" {{ request('role') === 'bengkel' ? 'selected' : '' }}>Bengkel</option>
        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
      </select>
      <button type="submit" class="btn btn--charcoal btn--sm">Filter</button>
      @if(request()->filled('q') || request()->filled('role'))
        <a href="{{ route('admin.users') }}" class="btn btn--outline btn--sm">Reset</a>
      @endif
    </form>

    <div tabindex="0" role="region" aria-label="Daftar pengguna terdaftar" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Ubah Peran</th></tr>
        </thead>
        <tbody>
          @foreach($users as $u)
          <tr>
            <td><strong>{{ $u->name }}</strong></td>
            <td>{{ $u->email }}</td>
            <td><span class="badge badge--{{ $u->role == 'admin' ? 'blue' : ($u->role == 'bengkel' ? 'orange' : 'gray') }}">{{ ucfirst($u->role) }}</span></td>
            <td><span class="badge badge--{{ $u->is_active ? 'green' : 'red' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td>
              <form action="{{ route('admin.users.update', $u->id) }}" method="POST" style="display:inline;">
                @csrf @method('PUT')
                <select name="role" aria-label="Ubah peran user" onchange="this.form.submit()" class="finder-select" style="height:34px;font-size:0.82rem;">
                  <option value="customer" {{ $u->role == 'customer' ? 'selected' : '' }}>Customer</option>
                  <option value="bengkel" {{ $u->role == 'bengkel' ? 'selected' : '' }}>Bengkel</option>
                  <option value="admin" {{ $u->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                <input type="hidden" name="is_active" value="{{ $u->is_active ? 1 : 0 }}">
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="pagination-wrap">
      {{ $users->links() }}
    </div>
  </div>
</div>
@endsection
