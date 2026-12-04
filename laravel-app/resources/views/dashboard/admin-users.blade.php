@extends('layouts.app')
@section('title', 'Kelola Users')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <h1>Kelola Users</h1>
    <p class="subtitle">Semua pengguna terdaftar.</p>
    @if(session('success'))<div class="alert alert--success"><p>{{ session('success') }}</p></div>@endif
    <div class="data-table">
      <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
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
                <select name="role" onchange="this.form.submit()" style="padding:4px;border:1px solid var(--line);border-radius:6px;font-size:0.8rem;">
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
    {{ $users->links() }}
  </div>
</div>
@endsection