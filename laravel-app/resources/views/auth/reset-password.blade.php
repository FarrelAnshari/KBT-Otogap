@extends('layouts.app')
@section('title', 'Atur Password Baru')

@section('content')
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-header">
      <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;justify-content:center;">
        <img src="{{ asset('logo.png') }}" alt="OtoGap" style="height:44px;width:auto;">
      </a>
      <h1>Buat Password Baru</h1>
      <p>Masukkan password baru yang kuat minimal 8 karakter untuk akun OtoGap Anda.</p>
    </div>

    @if($errors->any())
      <div class="alert alert--error" role="alert">
        @foreach($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="auth-form">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" placeholder="contoh@email.com">
      </div>

      <div class="form-group">
        <label for="password">Password Baru</label>
        <input type="password" id="password" name="password" required autocomplete="new-password" minlength="8" placeholder="Minimal 8 karakter">
      </div>

      <div class="form-group">
        <label for="password_confirmation">Konfirmasi Password Baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" minlength="8" placeholder="Ulangi password baru">
      </div>

      <button type="submit" class="btn btn--primary btn--full btn--lg">Simpan Password Baru</button>
    </form>

    <p class="auth-footer"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
  </div>
</div>
@endsection
