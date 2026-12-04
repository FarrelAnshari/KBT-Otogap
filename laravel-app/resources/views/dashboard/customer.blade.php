@extends('layouts.app')
@section('title', 'Dashboard Customer')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    {{-- Greeting --}}
    <div style="margin-bottom:32px;">
      <h1>Halo, {{ $user->name }} 👋</h1>
      <p class="subtitle">Selamat datang kembali! Ada yang perlu kami bantu hari ini?</p>
    </div>

    {{-- Statistik --}}
    <div class="stat-cards">
      <div class="stat-card">
        <div class="stat-card__label">Booking Aktif</div>
        <div class="stat-card__value stat-card__value--blue">{{ $activeBookings->count() }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">Total Booking</div>
        <div class="stat-card__value">{{ $totalBookings }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">Favorit</div>
        <div class="stat-card__value stat-card__value--gold">{{ $favoriteCount }}</div>
      </div>
    </div>

    {{-- Reminder Servis --}}
    <div class="card" style="background:linear-gradient(135deg,var(--blue-600),var(--navy-700));color:#fff;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
      <div>
        <p style="font-weight:700;font-size:1.1rem;margin-bottom:4px;">🔧 Reminder Servis</p>
        <p style="font-size:0.9rem;color:rgba(255,255,255,0.85);">Servis terakhir Anda sudah 3 bulan lalu. Sudah waktunya servis lagi!</p>
      </div>
      <a href="{{ route('workshops.index') }}" class="btn" style="background:#fff;color:var(--blue-600);">Booking Sekarang</a>
    </div>

    {{-- Promo Hari Ini --}}
    <div class="cards-grid" style="grid-template-columns: repeat(2, 1fr); margin-bottom: 24px;">
      <div class="card" style="background:linear-gradient(135deg,#16a34a,#166534);color:#fff;">
        <span class="badge badge--green" style="font-size:0.75rem;">GRATIS</span>
        <h3 style="color:#fff;margin-top:8px;">Cek Mesin Gratis</h3>
        <p style="font-size:0.82rem;color:rgba(255,255,255,0.8);">Berlaku di semua bengkel</p>
      </div>
      <div class="card" style="background:linear-gradient(135deg,var(--gold),#d97706);color:#fff;">
        <span class="badge badge--gold" style="font-size:0.75rem;">VOUCHER</span>
        <h3 style="color:#fff;margin-top:8px;">Diskon Rp50.000</h3>
        <p style="font-size:0.82rem;color:rgba(255,255,255,0.8);">Booking pertama kali</p>
      </div>
    </div>

    {{-- Booking Aktif --}}
    @if($activeBookings->count())
    <div style="margin-bottom:24px;">
      <h3 style="margin-bottom:12px;">📋 Booking Aktif</h3>
      <div class="cards-grid" style="grid-template-columns: 1fr;">
        @foreach($activeBookings as $b)
        <div class="card" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
          <div>
            <strong style="font-size:1rem;">{{ $b->workshop->name ?? '-' }}</strong>
            <div style="display:flex;gap:12px;margin-top:4px;font-size:0.85rem;color:var(--muted);">
              <span>📅 {{ $b->booking_date->format('d M Y') }}</span>
              <span>🕐 {{ $b->booking_time }}</span>
              <span>Rp{{ number_format($b->total_price, 0, ',', '.') }}</span>
            </div>
          </div>
          <span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- Workshop Favorit --}}
    @php
    $favWorkshops = \App\Models\Favorite::where('user_id', $user->id)->with('workshop.city')->take(3)->get();
    @endphp
    @if($favWorkshops->count())
    <div style="margin-bottom:24px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h3>❤️ Workshop Favorit</h3>
        <a href="{{ route('customer.favorites') }}" class="link-arrow" style="font-size:0.85rem;">Lihat semua →</a>
      </div>
      <div class="cards-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
        @foreach($favWorkshops as $fav)
        @if($fav->workshop)
        <a href="{{ route('workshops.show', $fav->workshop->slug) }}" class="card" style="display:flex;gap:14px;text-decoration:none;color:inherit;padding:16px;">
          <img src="{{ $fav->workshop->image_url }}" style="width:60px;height:60px;border-radius:8px;object-fit:cover;">
          <div>
            <strong style="font-size:0.9rem;">{{ $fav->workshop->name }}</strong>
            <p style="font-size:0.82rem;color:var(--muted);margin-top:2px;">📍 {{ $fav->workshop->location }}</p>
            <p style="font-size:0.82rem;color:var(--gold);">★ {{ $fav->workshop->avg_rating }}</p>
          </div>
        </a>
        @endif
        @endforeach
      </div>
    </div>
    @endif

    {{-- Ulasan Saya --}}
    @php
    $myReviews = \App\Models\Review::where('user_id', $user->id)->with('workshop')->orderByDesc('created_at')->take(5)->get();
    @endphp
    @if($myReviews->count())
    <div style="margin-bottom:24px;">
      <h3 style="margin-bottom:12px;">⭐ Ulasan Saya</h3>
      <div class="cards-grid" style="grid-template-columns: 1fr;">
        @foreach($myReviews as $review)
        <div class="card" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
          <div>
            <strong style="font-size:0.95rem;">{{ $review->workshop->name ?? '-' }}</strong>
            <p style="font-size:0.82rem;color:var(--gold);margin-top:2px;">{{ str_repeat('★', $review->rating) }}</p>
            @if($review->comment)
            <p style="font-size:0.82rem;color:var(--muted);margin-top:4px;">"{{ Str::limit($review->comment, 100) }}"</p>
            @endif
          </div>
          <span style="font-size:0.78rem;color:var(--muted);">{{ $review->created_at->diffForHumans() }}</span>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- Booking Terakhir --}}
    <div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h3>📋 Booking Terakhir</h3>
        <a href="{{ route('customer.bookings') }}" class="link-arrow" style="font-size:0.85rem;">Lihat semua →</a>
      </div>
      @if($recentBookings->count())
      <div class="cards-grid" style="grid-template-columns: 1fr;">
        @foreach($recentBookings as $booking)
        <div class="card" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
          <div>
            <strong style="font-size:0.95rem;">{{ $booking->workshop->name ?? '-' }}</strong>
            <p style="font-size:0.82rem;color:var(--muted);">📅 {{ $booking->booking_date->format('d M Y') }} · Rp{{ number_format($booking->total_price, 0, ',', '.') }}</p>
          </div>
          <span class="badge badge--{{ $booking->status_color }}">{{ $booking->status_label }}</span>
        </div>
        @endforeach
      </div>
      @else
      <div class="empty-state">
        <div class="empty-state__icon">📋</div>
        <h3>Belum ada booking</h3>
        <p>Mulai cari bengkel dan buat booking pertama Anda.</p>
        <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">Cari Bengkel</a>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection
