@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="dashboard">
  @if(auth()->user()->role === 'admin')
    @include('layouts.sidebar-admin')
  @elseif(auth()->user()->role === 'bengkel')
    @include('layouts.sidebar-workshop')
  @else
    @include('layouts.sidebar-customer')
  @endif
  <div class="main-content">
    <h1>Profil Saya</h1>
    <p class="subtitle">Kelola informasi akun Anda.</p>

    @if(session('success'))<div class="alert alert--success"><p>{{ session('success') }}</p></div>@endif
    @if(session('error'))<div class="alert alert--error"><p>{{ session('error') }}</p></div>@endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;max-width:900px;">
      <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px;">
        <h3 style="margin-bottom:16px;">Informasi Profil</h3>
        @if($errors->any())<div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
        <form method="POST" action="{{ route('profile.update') }}" class="auth-form">
          @csrf @method('PUT')
          <div class="form-group"><label>Nama</label><input type="text" name="name" value="{{ $user->name }}" required></div>
          <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ $user->email }}" required></div>
          <div class="form-group"><label>Telepon</label><input type="text" name="phone" value="{{ $user->phone }}"></div>
          <div class="form-group"><label>Alamat</label><textarea name="address">{{ $user->address }}</textarea></div>
          <button type="submit" class="btn btn--primary btn--full">Simpan Profil</button>
        </form>
      </div>

      <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px;">
        <h3 style="margin-bottom:16px;">Ganti Password</h3>
        <form method="POST" action="{{ route('profile.password') }}" class="auth-form">
          @csrf @method('PUT')
          <div class="form-group"><label>Password Lama</label><input type="password" name="current_password" required></div>
          <div class="form-group"><label>Password Baru</label><input type="password" name="password" required></div>
          <div class="form-group"><label>Konfirmasi Password Baru</label><input type="password" name="password_confirmation" required></div>
          <button type="submit" class="btn btn--primary btn--full">Ubah Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection