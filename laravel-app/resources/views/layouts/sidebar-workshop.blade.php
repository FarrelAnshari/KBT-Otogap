<div class="dash-mobile-bar">
  <span style="font-family:var(--font-display);font-weight:700;font-size:0.95rem;">Menu Bengkel</span>
  <button type="button" id="dashDrawerOpen" aria-controls="dashNavDrawer" aria-expanded="false">
    <i data-lucide="panel-left" class="icon-sm"></i>
    <span>Menu</span>
  </button>
</div>

<aside class="sidebar" aria-label="Menu Bengkel">
  <p class="sidebar__title">Utama</p>
  <a href="{{ route('workshop.dashboard') }}" class="sidebar__link {{ request()->routeIs('workshop.dashboard') ? 'is-active' : '' }}">
    <i data-lucide="layout-dashboard" class="icon"></i> <span>Dashboard</span>
  </a>

  <div class="sidebar__divider"></div>
  <p class="sidebar__title">Operasional Bengkel</p>
  <a href="{{ route('workshop.bookings') }}" class="sidebar__link {{ request()->routeIs('workshop.bookings*') ? 'is-active' : '' }}">
    <i data-lucide="clipboard-list" class="icon"></i> <span>Booking Masuk</span>
  </a>
  <a href="{{ route('workshop.calendar') }}" class="sidebar__link {{ request()->routeIs('workshop.calendar*') ? 'is-active' : '' }}">
    <i data-lucide="calendar-days" class="icon"></i> <span>Kalender Antrean</span>
  </a>
  <a href="{{ route('workshop.services') }}" class="sidebar__link {{ request()->routeIs('workshop.services*') ? 'is-active' : '' }}">
    <i data-lucide="wrench" class="icon"></i> <span>Layanan &amp; Tarif</span>
  </a>
  <a href="{{ route('workshop.reviews') }}" class="sidebar__link {{ request()->routeIs('workshop.reviews*') ? 'is-active' : '' }}">
    <i data-lucide="message-square" class="icon"></i> <span>Ulasan Pelanggan</span>
  </a>
  <a href="{{ route('workshop.edit') }}" class="sidebar__link {{ request()->routeIs('workshop.edit') ? 'is-active' : '' }}">
    <i data-lucide="store" class="icon"></i> <span>Profil &amp; Lokasi</span>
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

<dialog class="app-drawer" id="dashNavDrawer" aria-label="Menu Bengkel">
  <div class="app-drawer__panel" style="background:var(--charcoal-900);color:#FFFFFF;border-color:var(--charcoal-700);">
    <div class="app-drawer__head" style="border-color:var(--charcoal-700);">
      <span style="font-family:var(--font-display);font-weight:700;">Menu Bengkel</span>
      <button type="button" class="app-drawer__close" id="dashDrawerClose" aria-label="Tutup menu" style="background:var(--charcoal-800);border-color:var(--charcoal-700);color:#FFFFFF;" autofocus>
        <i data-lucide="x" class="icon"></i>
      </button>
    </div>
    <nav class="app-drawer__nav">
      <a href="{{ route('workshop.dashboard') }}" class="sidebar__link {{ request()->routeIs('workshop.dashboard') ? 'is-active' : '' }}">
        <i data-lucide="layout-dashboard" class="icon"></i> <span>Dashboard</span>
      </a>
      <a href="{{ route('workshop.bookings') }}" class="sidebar__link {{ request()->routeIs('workshop.bookings*') ? 'is-active' : '' }}">
        <i data-lucide="clipboard-list" class="icon"></i> <span>Booking Masuk</span>
      </a>
      <a href="{{ route('workshop.calendar') }}" class="sidebar__link {{ request()->routeIs('workshop.calendar*') ? 'is-active' : '' }}">
        <i data-lucide="calendar-days" class="icon"></i> <span>Kalender Antrean</span>
      </a>
      <a href="{{ route('workshop.services') }}" class="sidebar__link {{ request()->routeIs('workshop.services*') ? 'is-active' : '' }}">
        <i data-lucide="wrench" class="icon"></i> <span>Layanan &amp; Tarif</span>
      </a>
      <a href="{{ route('workshop.reviews') }}" class="sidebar__link {{ request()->routeIs('workshop.reviews*') ? 'is-active' : '' }}">
        <i data-lucide="message-square" class="icon"></i> <span>Ulasan Pelanggan</span>
      </a>
      <a href="{{ route('workshop.edit') }}" class="sidebar__link {{ request()->routeIs('workshop.edit') ? 'is-active' : '' }}">
        <i data-lucide="store" class="icon"></i> <span>Profil &amp; Lokasi</span>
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
