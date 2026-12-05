@extends('layouts.app')
@section('title', 'Lupa Password')

@section('content')
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-header">
      <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;justify-content:center;">
        <img src="{{ asset('logo.png') }}" alt="OtoGap" style="height:44px;width:auto;">
      </a>
      <h1>Reset Password</h1>
      <p>Masukkan email akun Anda untuk menerima tautan pengaturan ulang kata sandi.</p>
    </div>

    @if(session('status'))
      <div class="alert alert--success" role="status">
        <p>{{ session('status') }}</p>
        @if(session('dev_reset_url'))
          <p style="margin-top:6px;"><a href="{{ session('dev_reset_url') }}" style="font-weight:700;text-decoration:underline;">Buka Tautan Reset Sekarang</a></p>
        @endif
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert--error" role="alert">
        @foreach($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="auth-form">
      @csrf
      <div class="form-group">
        <label for="email">Email Terdaftar</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="contoh@email.com" autofocus>
      </div>
      <button type="submit" class="btn btn--primary btn--full btn--lg">Kirim Tautan Reset</button>
    </form>

    <p class="auth-footer">Ingat password Anda? <a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
  </div>
</div>
@endsection
