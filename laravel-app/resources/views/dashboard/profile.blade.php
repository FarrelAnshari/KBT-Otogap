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
    <div class="dash-head">
      <div>
        <h1>Profil Saya</h1>
        <p class="subtitle">Kelola data akun dan keamanan password Anda.</p>
      </div>
    </div>

    @if($errors->any())
    <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
    @endif

    <div class="cards-grid-2" style="max-width:920px;">
      <div class="card">
        <h2 style="font-size:1.1rem;margin-bottom:16px;">Informasi Akun</h2>
        <form method="POST" action="{{ route('profile.update') }}" class="auth-form">
          @csrf @method('PUT')
          <div class="form-group"><label>Nama Lengkap</label><input type="text" name="name" value="{{ $user->name }}" required></div>
          <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ $user->email }}" required></div>
          <div class="form-group"><label>Nomor Telepon</label><input type="text" name="phone" value="{{ $user->phone }}"></div>
          <div class="form-group"><label>Alamat</label><textarea name="address">{{ $user->address }}</textarea></div>
          <button type="submit" class="btn btn--primary btn--full">Simpan Perubahan</button>
        </form>
      </div>

      <div class="card">
        <h2 style="font-size:1.1rem;margin-bottom:16px;">Ganti Password</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="auth-form">
          @csrf @method('PUT')
          <div class="form-group"><label>Password Lama</label><input type="password" name="current_password" required></div>
          <div class="form-group"><label>Password Baru</label><input type="password" name="password" required></div>
          <div class="form-group"><label>Konfirmasi Password Baru</label><input type="password" name="password_confirmation" required></div>
          <button type="submit" class="btn btn--charcoal btn--full">Perbarui Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
