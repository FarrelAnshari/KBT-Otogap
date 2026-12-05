@extends('layouts.app')
@section('title', 'Dashboard Customer')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Halo, {{ $user->name }}</h1>
        <p class="subtitle">Ringkasan jadwal servis aktif, pengingat berkala, kendaraan, dan bengkel favorit Anda.</p>
      </div>
      <div class="dash-head__actions">
        <a href="{{ route('customer.service-history') }}" class="btn btn--outline btn--sm">
          <i data-lucide="book-open" class="icon-sm"></i>
          <span>Buku Servis</span>
        </a>
        <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">
          <i data-lucide="map-pin" class="icon-sm"></i>
          <span>Cari Bengkel</span>
        </a>
      </div>
    </div>

    {{-- Statistik (3 cols balanced) --}}
    <div class="stat-cards stat-cards--3" style="margin-bottom:24px;">
      <div class="stat-card stat-card--featured">
        <div class="stat-card__top">
          <span class="stat-card__label">Booking Aktif</span>
          <span class="stat-card__icon"><i data-lucide="clock" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value tabular-nums">{{ $activeBookings->count() }}</div>
        <div class="stat-card__meta">Menunggu, dikonfirmasi, atau dikerjakan</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Booking</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="calendar-check" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--accent">{{ $totalBookings }}</div>
        <div class="stat-card__meta">Akumulasi pemesanan servis Anda</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Bengkel Favorit</span>
          <span class="stat-card__icon stat-card__icon--warning"><i data-lucide="heart" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value">{{ $favoriteCount }}</div>
        <div class="stat-card__meta">Mitra bengkel yang Anda simpan</div>
      </div>
    </div>

    {{-- Peringatan Pajak STNK --}}
    @if(isset($taxAlerts) && $taxAlerts->isNotEmpty())
      <div class="card" id="stnkTaxAlerts" style="margin-bottom:24px;border-color:var(--accent);">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:12px;">
          <div style="display:flex;align-items:center;gap:8px;font-weight:700;font-size:1.05rem;">
            <i data-lucide="file-warning" class="icon-sm" style="color:var(--accent);"></i>
            <span>Pengingat Pajak STNK ({{ $taxAlerts->count() }})</span>
          </div>
          <a href="{{ route('customer.vehicles') }}" class="btn btn--outline btn--sm">Kelola Garasi</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
          @foreach($taxAlerts as $alert)
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:10px 12px;border-radius:8px;background:var(--surface-page);border:1px solid var(--border-crisp);">
              <div>
                <strong>{{ $alert['vehicle']->brand }} {{ $alert['vehicle']->type }}</strong>
                <span class="tabular-nums" style="font-size:0.84rem;color:var(--ink-secondary);"> · {{ $alert['vehicle']->license_plate }} · jatuh tempo {{ $alert['vehicle']->tax_due_date->format('d M Y') }}</span>
              </div>
              <span class="badge badge--{{ $alert['tax']['badge'] }} tabular-nums">{{ $alert['tax']['label'] }}</span>
            </div>
          @endforeach
        </div>
      </div>
    @endif

    {{-- Reminder Servis --}}
    @if(isset($dueReminders) && $dueReminders->isNotEmpty())
      <div class="card" style="background:var(--charcoal-900);border-color:var(--charcoal-700);color:#FFFFFF;margin-bottom:24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:14px;">
          <div style="display:flex;align-items:center;gap:8px;font-weight:700;font-size:1.05rem;">
            <i data-lucide="bell-ring" class="icon-sm" style="color:#FDBA8C;"></i>
            <span>Pengingat Servis Berkala Anda ({{ $dueReminders->count() }})</span>
          </div>
          <a href="{{ route('customer.service-history') }}" class="btn btn--outline-light btn--sm">Buka Buku Servis</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
          @foreach($dueReminders as $item)
            @php
              $hist = $item['history'];
              $rem = $item['reminder'];
            @endphp
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding:12px 14px;border-radius:10px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
              <div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                  <strong>{{ $hist->vehicle ? ($hist->vehicle->brand . ' ' . $hist->vehicle->type . ' (' . $hist->vehicle->license_plate . ')') : 'Kendaraan Anda' }}</strong>
                  <span class="badge badge--{{ $rem['status'] === 'overdue' ? 'red' : 'yellow' }}">{{ $rem['label'] }}</span>
                </div>
                <p style="font-size:0.84rem;color:#B4B8C4;margin:4px 0 0;">
                  Servis terakhir: {{ $hist->service_name }} · Jadwal berikutnya: <strong style="color:#FFFFFF;">{{ $hist->next_service_date->format('d M Y') }}</strong>
                </p>
              </div>
              <a href="{{ $hist->workshop ? route('bookings.create', ['workshop_id' => $hist->workshop->id, 'vehicle_id' => $hist->vehicle_id]) : route('workshops.index') }}" class="btn btn--primary btn--sm">Booking Lagi</a>
            </div>
          @endforeach
        </div>
      </div>
    @else
      <div class="card" style="background:var(--charcoal-900);border-color:var(--charcoal-700);color:#FFFFFF;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
        <div>
          <div style="display:flex;align-items:center;gap:8px;font-weight:700;font-size:1.05rem;margin-bottom:4px;">
            <i data-lucide="wrench" class="icon-sm" style="color:#FDBA8C;"></i>
            <span>Pengingat Servis Berkala</span>
          </div>
          <p style="font-size:0.9rem;color:#B4B8C4;">Jadwalkan pemeriksaan oli, rem, dan kelistrikan secara rutin agar performa kendaraan tetap optimal.</p>
        </div>
        <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">Jadwalkan Sekarang</a>
      </div>
    @endif

    {{-- Booking Aktif dengan Status Tracker --}}
    @if($activeBookings->count())
    <div style="margin-bottom:28px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h2 class="section-heading" style="margin-bottom:0;"><i data-lucide="activity" class="icon" style="color:var(--accent);"></i> Booking Aktif</h2>
        <a href="{{ route('customer.bookings') }}" class="link-action" style="font-size:0.86rem;">Lihat semua</a>
      </div>
      <div style="display:flex;flex-direction:column;gap:12px;">
        @foreach($activeBookings as $b)
        @php
          $steps = ['pending' => 0, 'confirmed' => 1, 'on_process' => 2, 'completed' => 3];
          $curIdx = $steps[$b->status] ?? 0;
        @endphp
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
            <div>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <strong style="font-size:1rem;">{{ $b->workshop->name ?? '-' }}</strong>
                @if($b->booking_code)
                  <span class="badge badge--gray tabular-nums" style="font-family:var(--font-mono);">{{ $b->booking_code }}</span>
                @endif
              </div>
              <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:4px;font-size:0.84rem;color:var(--ink-secondary);">
                <span class="tabular-nums">{{ $b->booking_date->format('d M Y') }} · {{ $b->booking_time }}</span>
                <span class="tabular-nums" style="font-weight:600;color:var(--ink-primary);">Rp{{ number_format($b->total_price, 0, ',', '.') }}</span>
              </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
              <span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span>
              <a href="{{ route('bookings.invoice', $b->id) }}" class="btn btn--outline btn--sm">Invoice</a>
            </div>
          </div>
          <div class="status-tracker">
            @foreach(['Menunggu', 'Dikonfirmasi', 'Dikerjakan', 'Selesai'] as $i => $label)
            <div class="status-step {{ $i < $curIdx ? 'is-done' : ($i === $curIdx ? 'is-current' : '') }}">
              <span class="status-step__dot">{{ $i + 1 }}</span>
              <span>{{ $label }}</span>
            </div>
            @endforeach
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- Workshop Favorit --}}
    @if(isset($favWorkshops) && $favWorkshops->count())
    <div style="margin-bottom:28px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h2 class="section-heading" style="margin-bottom:0;"><i data-lucide="heart" class="icon" style="color:var(--accent);"></i> Bengkel Favorit</h2>
        <a href="{{ route('customer.favorites') }}" class="link-action" style="font-size:0.86rem;">Lihat semua</a>
      </div>
      <div class="cards-grid">
        @foreach($favWorkshops as $fav)
        @if($fav->workshop)
        <a href="{{ route('workshops.show', $fav->workshop->slug) }}" class="card" style="display:flex;gap:14px;align-items:center;padding:14px;">
          <img src="{{ $fav->workshop->image_url }}" alt="{{ $fav->workshop->name }}" style="width:64px;height:64px;border-radius:10px;object-fit:cover;flex-shrink:0;">
          <div style="min-width:0;">
            <strong style="font-size:0.94rem;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $fav->workshop->name }}</strong>
            <p style="font-size:0.82rem;color:var(--ink-secondary);margin-top:2px;">{{ $fav->workshop->location }}</p>
            <p class="tabular-nums" style="font-size:0.82rem;color:var(--star);font-weight:700;margin-top:4px;display:inline-flex;align-items:center;gap:4px;">
              <i data-lucide="star" class="icon-sm" style="width:13px;height:13px;fill:currentColor;"></i>
              <span>{{ number_format($fav->workshop->avg_rating, 1) }}</span>
            </p>
          </div>
        </a>
        @endif
        @endforeach
      </div>
    </div>
    @endif

    {{-- Booking Terakhir --}}
    <div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h2 class="section-heading" style="margin-bottom:0;"><i data-lucide="history" class="icon" style="color:var(--accent);"></i> Booking Terakhir</h2>
        <a href="{{ route('customer.bookings') }}" class="link-action" style="font-size:0.86rem;">Semua riwayat</a>
      </div>
      @if($recentBookings->count())
      <div style="display:flex;flex-direction:column;gap:10px;">
        @foreach($recentBookings as $booking)
        <div class="card" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding:16px 20px;">
          <div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <strong style="font-size:0.96rem;">{{ $booking->workshop->name ?? '-' }}</strong>
              @if($booking->booking_code)
                <span class="badge badge--gray tabular-nums" style="font-family:var(--font-mono);">{{ $booking->booking_code }}</span>
              @endif
            </div>
            <p class="tabular-nums" style="font-size:0.84rem;color:var(--ink-secondary);margin-top:4px;">
              {{ $booking->booking_date->format('d M Y') }} · {{ $booking->booking_time }} · Rp{{ number_format($booking->total_price, 0, ',', '.') }}
            </p>
          </div>
          <div style="display:flex;align-items:center;gap:8px;">
            <span class="badge badge--{{ $booking->status_color }}">{{ $booking->status_label }}</span>
            <a href="{{ route('bookings.invoice', $booking->id) }}" class="btn btn--outline btn--sm">Invoice</a>
          </div>
        </div>
        @endforeach
      </div>
      @else
      <div class="empty-state">
        <div class="empty-state__icon"><i data-lucide="calendar-plus" class="icon"></i></div>
        <h3>Belum ada riwayat booking</h3>
        <p>Mulai cari bengkel terdekat dan jadwalkan servis pertama Anda.</p>
        <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">Cari Bengkel</a>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection
