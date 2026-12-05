<div class="dash-mobile-bar">
  <span style="font-family:var(--font-display);font-weight:700;font-size:0.95rem;">Menu Customer</span>
  <button type="button" id="dashDrawerOpen" aria-controls="dashNavDrawer" aria-expanded="false">
    <i data-lucide="panel-left" class="icon-sm"></i>
    <span>Menu</span>
  </button>
</div>

<aside class="sidebar" aria-label="Menu Customer">
  <p class="sidebar__title">Utama</p>
  <a href="{{ route('customer.dashboard') }}" class="sidebar__link {{ request()->routeIs('customer.dashboard') ? 'is-active' : '' }}">
    <i data-lucide="layout-dashboard" class="icon"></i> <span>Dashboard</span>
  </a>

  <div class="sidebar__divider"></div>
  <p class="sidebar__title">Aktivitas Saya</p>
  <a href="{{ route('customer.bookings') }}" class="sidebar__link {{ request()->routeIs('customer.bookings*') ? 'is-active' : '' }}">
    <i data-lucide="calendar-check" class="icon"></i> <span>Booking Saya</span>
  </a>
  <a href="{{ route('customer.service-history') }}" class="sidebar__link {{ request()->routeIs('customer.service-history') ? 'is-active' : '' }}">
    <i data-lucide="book-open" class="icon"></i> <span>Buku Servis</span>
  </a>
  <a href="{{ route('customer.vehicles') }}" class="sidebar__link {{ request()->routeIs('customer.vehicles*') ? 'is-active' : '' }}">
    <i data-lucide="car" class="icon"></i> <span>Garasi Kendaraan</span>
  </a>
  <a href="{{ route('customer.favorites') }}" class="sidebar__link {{ request()->routeIs('customer.favorites') ? 'is-active' : '' }}">
    <i data-lucide="heart" class="icon"></i> <span>Bengkel Favorit</span>
  </a>

  <div class="sidebar__divider"></div>
  <p class="sidebar__title">Akun</p>
  <a href="{{ route('profile.edit') }}" class="sidebar__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
    <i data-lucide="user" class="icon"></i> <span>Profil Saya</span>
  </a>
  <a href="{{ route('home') }}" class="sidebar__link">
    <i data-lucide="external-link" class="icon"></i> <span>Situs Publik</span>
  </a>
</aside>

<dialog class="app-drawer" id="dashNavDrawer" aria-label="Menu Customer">
  <div class="app-drawer__panel" style="background:var(--charcoal-900);color:#FFFFFF;border-color:var(--charcoal-700);">
    <div class="app-drawer__head" style="border-color:var(--charcoal-700);">
      <span style="font-family:var(--font-display);font-weight:700;">Menu Customer</span>
      <button type="button" class="app-drawer__close" id="dashDrawerClose" aria-label="Tutup menu" style="background:var(--charcoal-800);border-color:var(--charcoal-700);color:#FFFFFF;" autofocus>
        <i data-lucide="x" class="icon"></i>
      </button>
    </div>
    <nav class="app-drawer__nav">
      <a href="{{ route('customer.dashboard') }}" class="sidebar__link {{ request()->routeIs('customer.dashboard') ? 'is-active' : '' }}">
        <i data-lucide="layout-dashboard" class="icon"></i> <span>Dashboard</span>
      </a>
      <a href="{{ route('customer.bookings') }}" class="sidebar__link {{ request()->routeIs('customer.bookings*') ? 'is-active' : '' }}">
        <i data-lucide="calendar-check" class="icon"></i> <span>Booking Saya</span>
      </a>
      <a href="{{ route('customer.service-history') }}" class="sidebar__link {{ request()->routeIs('customer.service-history') ? 'is-active' : '' }}">
        <i data-lucide="book-open" class="icon"></i> <span>Buku Servis</span>
      </a>
      <a href="{{ route('customer.vehicles') }}" class="sidebar__link {{ request()->routeIs('customer.vehicles*') ? 'is-active' : '' }}">
        <i data-lucide="car" class="icon"></i> <span>Garasi Kendaraan</span>
      </a>
      <a href="{{ route('customer.favorites') }}" class="sidebar__link {{ request()->routeIs('customer.favorites') ? 'is-active' : '' }}">
        <i data-lucide="heart" class="icon"></i> <span>Bengkel Favorit</span>
      </a>
      <a href="{{ route('profile.edit') }}" class="sidebar__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
        <i data-lucide="user" class="icon"></i> <span>Profil Saya</span>
      </a>
      <a href="{{ route('home') }}" class="sidebar__link">
        <i data-lucide="external-link" class="icon"></i> <span>Situs Publik</span>
      </a>
    </nav>
  </div>
</dialog>
