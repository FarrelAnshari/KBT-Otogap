<aside class="sidebar" id="sidebar">
  <p class="sidebar__title">Menu Customer</p>
  <a href="{{ route('customer.dashboard') }}" class="sidebar__link {{ request()->routeIs('customer.dashboard') ? 'is-active' : '' }}">📊 Dashboard</a>
  <a href="{{ route('customer.bookings') }}" class="sidebar__link {{ request()->routeIs('customer.bookings') ? 'is-active' : '' }}">📋 Booking Saya</a>
  <a href="{{ route('customer.favorites') }}" class="sidebar__link {{ request()->routeIs('customer.favorites') ? 'is-active' : '' }}">❤️ Favorit</a>
  <a href="{{ route('customer.vehicles') }}" class="sidebar__link {{ request()->routeIs('customer.vehicles') ? 'is-active' : '' }}">🚗 Kendaraan</a>
  <a href="{{ route('profile.edit') }}" class="sidebar__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">👤 Profil</a>
  <a href="{{ route('home') }}" class="sidebar__link">🏠 Beranda</a>
</aside>