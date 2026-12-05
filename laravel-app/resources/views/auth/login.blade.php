@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-header">
      <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;justify-content:center;">
        <img src="{{ asset('logo.png') }}" alt="OtoGap" style="height:44px;width:auto;">
      </a>
      <h1>Masuk ke Akun Anda</h1>
      <p>Kelola booking servis dan pantau perawatan kendaraan Anda.</p>
    </div>

    @if(session('status'))
    <div class="alert alert--success" role="status">
      <p>{{ session('status') }}</p>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert--error" role="alert">
      @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="auth-form">
      @csrf
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="contoh@email.com" autofocus>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="password-wrap">
          <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
          <button type="button" class="password-toggle" aria-label="Tampilkan password" onclick="togglePasswordVisibility('password', this)">
            <i data-lucide="eye" class="icon-sm"></i>
          </button>
        </div>
      </div>

      <div class="form-row">
        <label class="checkbox-label">
          <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
          <span>Ingat saya</span>
        </label>
        <a href="{{ route('password.request') }}" style="font-size:0.86rem;font-weight:600;color:var(--accent);">Lupa password?</a>
      </div>

      <button type="submit" class="btn btn--primary btn--full btn--lg">Masuk</button>
    </form>

    <p class="auth-footer">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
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
