<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'OtoGap') — OtoGap</title>
   <link rel="stylesheet" href="{{ secure_asset('style.css') }}">
<link rel="stylesheet" href="{{ secure_asset('css/dashboard.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    @yield('head')
</head>
<body>

<header class="navbar">
  <div class="container navbar__inner">
    <a href="{{ route('home') }}" class="brand" style="display:flex;align-items:center;">
      <img src="{{ asset('logo.png') }}" alt="OtoGap Logo" style="height:40px;width:auto;">
    </a>
    <nav class="navlinks" id="navlinks">
      <a href="{{ route('home') }}" class="navlink {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
      <a href="{{ route('workshops.index') }}" class="navlink {{ request()->routeIs('workshops.*') ? 'is-active' : '' }}">Bengkel</a>
      <a href="{{ route('layanan') }}" class="navlink {{ request()->routeIs('layanan') ? 'is-active' : '' }}">Layanan</a>
      <a href="{{ route('tentang') }}" class="navlink {{ request()->routeIs('tentang') ? 'is-active' : '' }}">Tentang Kami</a>
    </nav>
    <div class="navbar__actions">
      @auth
        <a href="{{ route('dashboard') }}" class="link-muted" style="display:flex;align-items:center;gap:6px;">
          <span style="width:28px;height:28px;border-radius:50%;background:var(--blue-100);display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:var(--blue-600);">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
          {{ Auth::user()->name }}
        </a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="btn btn--outline btn--sm">Keluar</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="link-muted">Masuk</a>
        <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Daftar</a>
      @endauth
    </div>
    <button class="navtoggle" id="navtoggle" aria-label="Buka menu">☰</button>
  </div>
</header>

@yield('content')

<footer class="footer">
  <div class="container footer__grid">
    <div class="footer__brand">
      <img src="{{ asset('logo-white.png') }}" alt="OtoGap" style="height:40px;width:auto;margin-bottom:8px;">
      <p>Platform pencarian dan booking bengkel otomotif tepercaya di seluruh Indonesia.</p>
      <div class="footer__social">
        <a href="#" title="Instagram">📸</a>
        <a href="#" title="Facebook">📘</a>
        <a href="#" title="TikTok">🎵</a>
        <a href="#" title="LinkedIn">💼</a>
      </div>
    </div>
    <div class="footer__col">
      <h4>Perusahaan</h4>
      <a href="{{ route('tentang') }}">Tentang Kami</a>
      <a href="#">Karier</a>
      <a href="#">Hubungi Kami</a>
      <a href="#">Press</a>
    </div>
    <div class="footer__col">
      <h4>Dukungan</h4>
      <a href="#">Pusat Bantuan</a>
      <a href="#">FAQ</a>
      <a href="#">Syarat & Ketentuan</a>
      <a href="#">Kebijakan Privasi</a>
    </div>
    <div class="footer__col">
      <h4>Newsletter</h4>
      <p style="font-size:0.85rem;margin-bottom:8px;">Dapatkan update promo & bengkel baru tiap minggu.</p>
      <div class="newsletter" style="margin-top:10px;">
        <input type="email" placeholder="Alamat email">
        <button type="button" onclick="alert('Terima kasih! Anda akan menerima update dari OtoGap.')">➤</button>
      </div>
    </div>
  </div>
  <div class="container footer__bottom">
    <span>© {{ date('Y') }} OtoGap. Seluruh hak cipta dilindungi.</span>
    <span style="display:flex;gap:16px;">
      <a href="#" style="color:#aab3d8;">Privacy Policy</a>
      <a href="#" style="color:#aab3d8;">Terms of Service</a>
    </span>
  </div>
</footer>

{{-- Toast Notifications --}}
@if(session('success'))
<div class="toast toast--success" id="toastSuccess">
  <span>✅</span> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="toast toast--error" id="toastError">
  <span>❌</span> {{ session('error') }}
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Toast auto-dismiss
  var toast = document.getElementById('toastSuccess') || document.getElementById('toastError');
  if (toast) {
    setTimeout(function() { toast.style.opacity = '0'; toast.style.transform = 'translateX(100px)'; toast.style.transition = 'all .3s ease'; }, 3000);
    setTimeout(function() { toast.style.display = 'none'; }, 3300);
  }
  // Mobile nav toggle
  var toggle = document.getElementById('navtoggle');
  var navlinks = document.getElementById('navlinks');
  if (toggle && navlinks) {
    toggle.addEventListener('click', function() { navlinks.classList.toggle('is-open'); });
  }

  // Navbar scroll shadow
  var navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 10) { navbar.classList.add('scrolled'); }
      else { navbar.classList.remove('scrolled'); }
    });
  }
});
</script>
@yield('scripts')
{{-- WhatsApp Floating --}}
<a href="https://wa.me/6281234567890?text=Halo%20OtoGap%2C%20saya%20butuh%20bantuan" target="_blank" id="whatsappFloat" style="position:fixed;bottom:24px;right:24px;z-index:90;width:56px;height:56px;border-radius:50%;background:#25D366;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;box-shadow:0 4px 16px rgba(37,211,102,0.4);transition:var(--transition);text-decoration:none;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">💬</a>

{{-- Scroll to Top --}}
<button id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" style="position:fixed;bottom:90px;right:24px;z-index:90;width:44px;height:44px;border-radius:50%;background:var(--blue-600);color:#fff;border:none;font-size:1.2rem;cursor:pointer;box-shadow:var(--shadow-md);opacity:0;transform:translateY(20px);transition:var(--transition);display:flex;align-items:center;justify-content:center;">↑</button>

<script>
// ... existing scripts ...

// Scroll to Top
window.addEventListener('scroll', function() {
  var btn = document.getElementById('scrollTop');
  if (btn) {
    if (window.scrollY > 400) {
      btn.style.opacity = '1';
      btn.style.transform = 'translateY(0)';
    } else {
      btn.style.opacity = '0';
      btn.style.transform = 'translateY(20px)';
    }
  }
});
</script>
</body>
</html>
