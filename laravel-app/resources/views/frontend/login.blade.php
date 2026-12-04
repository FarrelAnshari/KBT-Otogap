@extends('frontend.layout')

@section('title', 'Login - OtoGap')

@section('content')
<div class="auth-wrap">
  <div class="auth-card">
    <img src="{{ asset('images/logo.png') }}" alt="OtoGap" class="auth-card__logo">
    <p class="auth-card__tagline">Platform pencarian dan booking bengkel otomotif tepercaya.</p>
    <h2>Login dengan Email</h2>

    @if(session('success'))
      <div class="auth-success is-shown">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="auth-success" style="background:#fee2e2;color:#991b1b;">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}" noValidate>
      @csrf
      <div class="auth-field">
        <label for="loginEmail">Email</label>
        <input
          id="loginEmail"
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
        <label for="loginPassword">Password</label>
        <input
          id="loginPassword"
          type="password"
          name="password"
          placeholder="Masukkan password"
          autocomplete="current-password"
          required
        />
        @error('password')
          <div class="auth-field__error">{{ $message }}</div>
        @enderror
      </div>
      <div class="auth-extra">
        <button type="button" class="link-muted">Lupa password?</button>
      </div>
      <button type="submit" class="btn btn--primary btn--full">Login</button>
    </form>

    <div class="auth-divider">OR</div>
    <div class="auth-socials">
      <button type="button" title="Login dengan Google">🔴</button>
      <button type="button" title="Login dengan Facebook">📘</button>
      <button type="button" title="Login dengan nomor HP">📞</button>
    </div>

    <p class="auth-card__footer">
      Belum punya akun? <a href="{{ route('register') }}" class="link-arrow">Daftar sekarang</a>
    </p>
  </div>
</div>
@endsection