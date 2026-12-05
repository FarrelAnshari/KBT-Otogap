<div class="dash-mobile-bar">
  <span style="font-family:var(--font-display);font-weight:700;font-size:0.95rem;">Menu Admin</span>
  <button type="button" id="dashDrawerOpen" aria-controls="dashNavDrawer" aria-expanded="false">
    <i data-lucide="panel-left" class="icon-sm"></i>
    <span>Menu</span>
  </button>
</div>

<aside class="sidebar" aria-label="Menu Admin">
  <p class="sidebar__title">Utama</p>
  <a href="{{ route('admin.dashboard') }}" class="sidebar__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
    <i data-lucide="layout-dashboard" class="icon"></i> <span>Dashboard</span>
  </a>

  <div class="sidebar__divider"></div>
  <p class="sidebar__title">Kelola Platform</p>
  <a href="{{ route('admin.users') }}" class="sidebar__link {{ request()->routeIs('admin.users*') ? 'is-active' : '' }}">
    <i data-lucide="users" class="icon"></i> <span>Pengguna</span>
  </a>
  <a href="{{ route('admin.workshops') }}" class="sidebar__link {{ request()->routeIs('admin.workshops*') ? 'is-active' : '' }}">
    <i data-lucide="store" class="icon"></i> <span>Mitra Bengkel</span>
  </a>
  <a href="{{ route('admin.bookings') }}" class="sidebar__link {{ request()->routeIs('admin.bookings*') ? 'is-active' : '' }}">
    <i data-lucide="clipboard-list" class="icon"></i> <span>Semua Booking</span>
  </a>
  <a href="{{ route('admin.promos') }}" class="sidebar__link {{ request()->routeIs('admin.promos*') ? 'is-active' : '' }}">
    <i data-lucide="tag" class="icon"></i> <span>Kode Promo</span>
  </a>
  <a href="{{ route('admin.categories') }}" class="sidebar__link {{ request()->routeIs('admin.categories*') ? 'is-active' : '' }}">
    <i data-lucide="folder-kanban" class="icon"></i> <span>Kategori</span>
  </a>
  <a href="{{ route('admin.cities') }}" class="sidebar__link {{ request()->routeIs('admin.cities*') ? 'is-active' : '' }}">
    <i data-lucide="map-pin" class="icon"></i> <span>Kota &amp; Wilayah</span>
  </a>
  <a href="{{ route('admin.messages') }}" class="sidebar__link {{ request()->routeIs('admin.messages*') ? 'is-active' : '' }}">
    <i data-lucide="inbox" class="icon"></i> <span>Pesan &amp; Buletin</span>
  </a>
  <a href="{{ route('admin.broadcast') }}" class="sidebar__link {{ request()->routeIs('admin.broadcast*') ? 'is-active' : '' }}">
    <i data-lucide="megaphone" class="icon"></i> <span>Pengumuman &amp; Audit</span>
  </a>
  <a href="{{ route('admin.auditLogs') }}" class="sidebar__link {{ request()->routeIs('admin.auditLogs*') ? 'is-active' : '' }}">
    <i data-lucide="shield-check" class="icon"></i> <span>Audit Log</span>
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

<dialog class="app-drawer" id="dashNavDrawer" aria-label="Menu Admin">
  <div class="app-drawer__panel" style="background:var(--charcoal-900);color:#FFFFFF;border-color:var(--charcoal-700);">
    <div class="app-drawer__head" style="border-color:var(--charcoal-700);">
      <span style="font-family:var(--font-display);font-weight:700;">Menu Admin</span>
      <button type="button" class="app-drawer__close" id="dashDrawerClose" aria-label="Tutup menu" style="background:var(--charcoal-800);border-color:var(--charcoal-700);color:#FFFFFF;" autofocus>
        <i data-lucide="x" class="icon"></i>
      </button>
    </div>
    <nav class="app-drawer__nav">
      <a href="{{ route('admin.dashboard') }}" class="sidebar__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
        <i data-lucide="layout-dashboard" class="icon"></i> <span>Dashboard</span>
      </a>
      <a href="{{ route('admin.users') }}" class="sidebar__link {{ request()->routeIs('admin.users*') ? 'is-active' : '' }}">
        <i data-lucide="users" class="icon"></i> <span>Pengguna</span>
      </a>
      <a href="{{ route('admin.workshops') }}" class="sidebar__link {{ request()->routeIs('admin.workshops*') ? 'is-active' : '' }}">
        <i data-lucide="store" class="icon"></i> <span>Mitra Bengkel</span>
      </a>
      <a href="{{ route('admin.bookings') }}" class="sidebar__link {{ request()->routeIs('admin.bookings*') ? 'is-active' : '' }}">
        <i data-lucide="clipboard-list" class="icon"></i> <span>Semua Booking</span>
      </a>
      <a href="{{ route('admin.promos') }}" class="sidebar__link {{ request()->routeIs('admin.promos*') ? 'is-active' : '' }}">
        <i data-lucide="tag" class="icon"></i> <span>Kode Promo</span>
      </a>
      <a href="{{ route('admin.categories') }}" class="sidebar__link {{ request()->routeIs('admin.categories*') ? 'is-active' : '' }}">
        <i data-lucide="folder-kanban" class="icon"></i> <span>Kategori</span>
      </a>
      <a href="{{ route('admin.cities') }}" class="sidebar__link {{ request()->routeIs('admin.cities*') ? 'is-active' : '' }}">
        <i data-lucide="map-pin" class="icon"></i> <span>Kota &amp; Wilayah</span>
      </a>
      <a href="{{ route('admin.messages') }}" class="sidebar__link {{ request()->routeIs('admin.messages*') ? 'is-active' : '' }}">
        <i data-lucide="inbox" class="icon"></i> <span>Pesan &amp; Buletin</span>
      </a>
      <a href="{{ route('admin.broadcast') }}" class="sidebar__link {{ request()->routeIs('admin.broadcast*') ? 'is-active' : '' }}">
        <i data-lucide="megaphone" class="icon"></i> <span>Pengumuman &amp; Audit</span>
      </a>
      <a href="{{ route('admin.auditLogs') }}" class="sidebar__link {{ request()->routeIs('admin.auditLogs*') ? 'is-active' : '' }}">
        <i data-lucide="shield-check" class="icon"></i> <span>Audit Log</span>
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
