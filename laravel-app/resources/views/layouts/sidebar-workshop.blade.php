<aside class="sidebar" id="sidebar">
  <p class="sidebar__title">Menu Bengkel</p>
  <a href="{{ route('workshop.dashboard') }}" class="sidebar__link {{ request()->routeIs('workshop.dashboard') ? 'is-active' : '' }}">📊 Dashboard</a>
  <a href="{{ route('workshop.edit') }}" class="sidebar__link {{ request()->routeIs('workshop.edit') ? 'is-active' : '' }}">🏪 Edit Bengkel</a>
  <a href="{{ route('workshop.services') }}" class="sidebar__link {{ request()->routeIs('workshop.services*') ? 'is-active' : '' }}">🔧 Layanan</a>
  <a href="{{ route('workshop.bookings') }}" class="sidebar__link {{ request()->routeIs('workshop.bookings*') ? 'is-active' : '' }}">📋 Booking</a>
  <a href="{{ route('profile.edit') }}" class="sidebar__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">👤 Profil</a>
  <a href="{{ route('home') }}" class="sidebar__link">🏠 Beranda</a>
</aside>