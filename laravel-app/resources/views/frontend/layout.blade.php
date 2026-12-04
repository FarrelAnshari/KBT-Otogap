<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'OtoGap - Platform Bengkel Otomotif')</title>
  <meta name="description" content="Platform pencarian dan booking bengkel otomotif tepercaya di seluruh Indonesia.">
  
  <!-- CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body>
  <header class="navbar">
    <div class="container navbar__inner">
      <a href="{{ route('home') }}" class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="OtoGap" class="brand__logo">
      </a>

      <nav class="navlinks" id="navlinks">
        @auth
          @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="navlink">Dashboard Admin</a>
          @elseif(auth()->user()->role === 'workshop')
            <a href="{{ route('workshop.dashboard') }}" class="navlink">Dashboard</a>
            <a href="{{ route('workshops.index') }}" class="navlink">Bengkel</a>
          @else
            <a href="{{ route('home') }}" class="navlink {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
            <a href="{{ route('workshops.index') }}" class="navlink {{ request()->routeIs('workshops.*') ? 'is-active' : '' }}">Bengkel</a>
            <a href="{{ route('layanan') }}" class="navlink {{ request()->routeIs('layanan') ? 'is-active' : '' }}">Layanan</a>
            <a href="{{ route('tentang') }}" class="navlink {{ request()->routeIs('tentang') ? 'is-active' : '' }}">Tentang Kami</a>
          @endif
        @else
          <a href="{{ route('home') }}" class="navlink {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
          <a href="{{ route('workshops.index') }}" class="navlink {{ request()->routeIs('workshops.*') ? 'is-active' : '' }}">Bengkel</a>
          <a href="{{ route('layanan') }}" class="navlink {{ request()->routeIs('layanan') ? 'is-active' : '' }}">Layanan</a>
          <a href="{{ route('tentang') }}" class="navlink {{ request()->routeIs('tentang') ? 'is-active' : '' }}">Tentang Kami</a>
        @endauth
      </nav>

      <div class="navbar__actions">
        @guest
          <a href="{{ route('login') }}" class="link-muted">Masuk</a>
          <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Daftar</a>
        @else
          <span class="navbar__usertag">
            👤 <strong>{{ auth()->user()->name }}</strong>
          </span>
          <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn--outline btn--sm">Keluar</button>
          </form>
        @endguest
      </div>

      <button class="navtoggle" aria-label="Buka menu" onclick="document.getElementById('navlinks').classList.toggle('is-open')">
        ☰
      </button>
    </div>
  </header>

  <main>
    @yield('content')
  </main>

  <footer class="footer">
    <div class="container footer__grid">
      <div class="footer__brand">
        <img src="{{ asset('images/logo-white.png') }}" alt="OtoGap" class="footer__logo">
        <p>Platform pencarian dan booking bengkel otomotif tepercaya di seluruh Indonesia.</p>
        <div class="footer__social">
          <span>📘</span>
          <span>📸</span>
          <span>🐦</span>
        </div>
      </div>
      <div class="footer__col">
        <h4>Perusahaan</h4>
        <a href="{{ route('tentang') }}" class="link-arrow">Tentang Kami</a>
        <a href="#" class="link-arrow">Karier</a>
        <a href="#" class="link-arrow">Hubungi Kami</a>
        <a href="#" class="link-arrow">Press</a>
      </div>
      <div class="footer__col">
        <h4>Dukungan</h4>
        <a href="#" class="link-arrow">Pusat Bantuan</a>
        <a href="#" class="link-arrow">FAQ</a>
        <a href="#" class="link-arrow">Syarat & Ketentuan</a>
        <a href="#" class="link-arrow">Kebijakan Privasi</a>
      </div>
      <div class="footer__col footer__col--newsletter">
        <h4>Newsletter</h4>
        <p>Dapatkan update promo & bengkel baru tiap minggu.</p>
        <form class="newsletter" onsubmit="event.preventDefault(); alert('Newsletter subscription coming soon!');">
          <input type="email" placeholder="Alamat email" required>
          <button type="submit">➤</button>
        </form>
      </div>
    </div>
    <div class="container footer__bottom">
      <span>© 2026 OtoGap. Seluruh hak cipta dilindungi.</span>
    </div>
  </footer>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="{{ asset('js/app.js') }}"></script>
  @stack('scripts')
</body>
</html>