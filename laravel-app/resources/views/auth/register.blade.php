@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-header">
      <a href="{{ route('home') }}" style="display:flex;align-items:center;justify-content:center;margin-bottom:8px;"><img src="{{ asset('logo.png') }}" alt="OtoGap" style="height:50px;width:auto;"></a>
      <h2>Buat Akun Baru</h2>
      <p>Daftar untuk mulai menemukan dan booking bengkel.</p>
    </div>

    @if($errors->any())
    <div class="alert alert--error">
      @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="auth-form">
      @csrf
      <div class="form-group">
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama Anda">
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="contoh@email.com">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter">
      </div>

      <div class="form-group">
        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password">
      </div>

      <button type="submit" class="btn btn--primary btn--full">Daftar</button>
    </form>

    <p class="auth-footer">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
  </div>
</div>
@endsection