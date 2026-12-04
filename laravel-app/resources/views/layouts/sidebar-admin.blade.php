<aside class="sidebar" id="sidebar">
  <p class="sidebar__title">Menu Admin</p>
  <a href="{{ route('admin.dashboard') }}" class="sidebar__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">📊 Dashboard</a>
  <a href="{{ route('admin.users') }}" class="sidebar__link {{ request()->routeIs('admin.users*') ? 'is-active' : '' }}">👥 Users</a>
  <a href="{{ route('admin.workshops') }}" class="sidebar__link {{ request()->routeIs('admin.workshops*') ? 'is-active' : '' }}">🏪 Bengkel</a>
  <a href="{{ route('admin.categories') }}" class="sidebar__link {{ request()->routeIs('admin.categories*') ? 'is-active' : '' }}">📂 Kategori</a>
  <a href="{{ route('admin.cities') }}" class="sidebar__link {{ request()->routeIs('admin.cities*') ? 'is-active' : '' }}">🏙️ Kota</a>
  <a href="{{ route('admin.bookings') }}" class="sidebar__link {{ request()->routeIs('admin.bookings*') ? 'is-active' : '' }}">📋 Semua Booking</a>
  <a href="{{ route('profile.edit') }}" class="sidebar__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">👤 Profil</a>
  <a href="{{ route('home') }}" class="sidebar__link">🏠 Beranda</a>
</aside>