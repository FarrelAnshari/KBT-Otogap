@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-header">
      <a href="{{ route('home') }}" style="display:flex;align-items:center;justify-content:center;margin-bottom:8px;"><img src="{{ asset('logo.png') }}" alt="OtoGap" style="height:50px;width:auto;"></a>
      <h2>Masuk ke Akun Anda</h2>
      <p>Selamat datang kembali! Silakan masuk untuk melanjutkan.</p>
    </div>

    @if($errors->any())
    <div class="alert alert--error">
      @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="auth-form">
      @csrf
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="contoh@email.com" autofocus>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Masukkan password">
      </div>

      <div class="form-row">
        <label class="checkbox-label">
          <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Ingat saya
        </label>
      </div>

      <button type="submit" class="btn btn--primary btn--full">Masuk</button>
    </form>

    <p class="auth-footer">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
  </div>
</div>
@endsection