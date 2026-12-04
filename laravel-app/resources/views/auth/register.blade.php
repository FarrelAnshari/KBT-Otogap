@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-header">
      <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;justify-content:center;">
        <img src="{{ asset('logo.png') }}" alt="OtoGap" style="height:44px;width:auto;">
      </a>
      <h1>Buat Akun Baru</h1>
      <p>Daftar untuk menemukan bengkel tepercaya dan booking lebih cepat.</p>
    </div>

    @if($errors->any())
    <div class="alert alert--error" role="alert">
      @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
    @endif

    @php
      $selectedRole = old('role', request('role') === 'bengkel' ? 'bengkel' : 'customer');
    @endphp

    <form method="POST" action="{{ route('register') }}" class="auth-form">
      @csrf
      <div class="form-group">
        <label>Daftar Sebagai</label>
        <div class="role-selector">
          <label class="role-option">
            <span class="role-option__head">
              <input type="radio" name="role" value="customer" {{ $selectedRole === 'customer' ? 'checked' : '' }}>
              <span>Pemilik Kendaraan</span>
            </span>
            <span class="role-option__sub">Cari bengkel &amp; booking servis</span>
          </label>
          <label class="role-option">
            <span class="role-option__head">
              <input type="radio" name="role" value="bengkel" {{ $selectedRole === 'bengkel' ? 'checked' : '' }}>
              <span>Mitra Bengkel</span>
            </span>
            <span class="role-option__sub">Kelola jadwal, peta &amp; layanan</span>
          </label>
        </div>
      </div>

      <div class="form-group">
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Masukkan nama lengkap">
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="contoh@email.com">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="password-wrap">
          <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
          <button type="button" class="password-toggle" aria-label="Tampilkan password" onclick="togglePasswordVisibility('password', this)">
            <i data-lucide="eye" class="icon-sm"></i>
          </button>
        </div>
      </div>

      <div class="form-group">
        <label for="password_confirmation">Konfirmasi Password</label>
        <div class="password-wrap">
          <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
          <button type="button" class="password-toggle" aria-label="Tampilkan konfirmasi password" onclick="togglePasswordVisibility('password_confirmation', this)">
            <i data-lucide="eye" class="icon-sm"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn--primary btn--full btn--lg">Daftar</button>
    </form>

    <p class="auth-footer">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
  </div>
</div>
@endsection

@section('scripts')
<script>
function togglePasswordVisibility(inputId, btn) {
  var input = document.getElementById(inputId);
  if (!input) return;
  var show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
  btn.innerHTML = '<i data-lucide="' + (show ? 'eye-off' : 'eye') + '" class="icon-sm"></i>';
  if (window.lucide) lucide.createIcons();
}
</script>
@endsection
