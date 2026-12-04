@extends('frontend.layout')

@section('title', 'Daftar - OtoGap')

@section('content')
<div class="auth-wrap">
  <div class="auth-card">
    <img src="{{ asset('images/logo.png') }}" alt="OtoGap" class="auth-card__logo">
    <p class="auth-card__tagline">Platform pencarian dan booking bengkel otomotif tepercaya.</p>
    <h2>Daftar Akun Baru</h2>

    @if(session('success'))
      <div class="auth-success is-shown">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="auth-success" style="background:#fee2e2;color:#991b1b;">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('register') }}" noValidate>
      @csrf
      <div class="auth-field">
        <label for="registerNama">Nama Lengkap</label>
        <input
          id="registerNama"
          type="text"
          name="name"
          value="{{ old('name') }}"
          placeholder="Nama kamu"
          autocomplete="name"
          required
        />
        @error('name')
          <div class="auth-field__error">{{ $message }}</div>
        @enderror
      </div>
      <div class="auth-field">
        <label for="registerEmail">Email</label>
        <input
          id="registerEmail"
          type="email"
          name="email"
          value="{{ old('email') }}"
          placeholder="youraccount@gmail.com"
          autocomplete="email"
          required
        />
        @error('email')
          <div class="auth-field__error">{{ $message }}</div>
        @enderror
      </div>
      <div class="auth-field">
        <label for="registerPassword">Password</label>
        <input
          id="registerPassword"
          type="password"
          name="password"
          placeholder="Minimal 8 karakter"
          autocomplete="new-password"
          required
        />
        @error('password')
          <div class="auth-field__error">{{ $message }}</div>
        @enderror
      </div>
      <div class="auth-field">
        <label for="registerPassword2">Konfirmasi Password</label>
        <input
          id="registerPassword2"
          type="password"
          name="password_confirmation"
          placeholder="Ulangi password"
          autocomplete="new-password"
          required
        />
      </div>
      <button type="submit" class="btn btn--primary btn--full">Daftar</button>
    </form>

    <div class="auth-divider">OR</div>
    <div class="auth-socials">
      <button type="button" title="Daftar dengan Google">🔴</button>
      <button type="button" title="Daftar dengan Facebook">📘</button>
      <button type="button" title="Daftar dengan nomor HP">📞</button>
    </div>

    <p class="auth-card__footer">
      Sudah punya akun? <a href="{{ route('login') }}" class="link-arrow">Login</a>
    </p>
  </div>
</div>
@endsection