@extends('layouts.app')
@section('title', 'Dashboard Bengkel')

@section('content')
@php
$bookingData = [];
$bookingLabels = [];
$statusData = ['pending' => 0, 'confirmed' => 0, 'on_process' => 0, 'completed' => 0, 'cancelled' => 0];

for ($i = 6; $i >= 0; $i--) {
    $date = now()->subDays($i);
    $bookingLabels[] = $date->format('d M');
    $bookingData[] = \App\Models\Booking::where('workshop_id', $workshop->id)->whereDate('booking_date', $date)->count();
}

$allBookings = \App\Models\Booking::where('workshop_id', $workshop->id)->get();
foreach ($allBookings as $booking) {
    if (isset($statusData[$booking->status])) {
        $statusData[$booking->status]++;
    }
}

$todayBookings = \App\Models\Booking::where('workshop_id', $workshop->id)->whereDate('booking_date', today())->count();
$newCustomers = \App\Models\Booking::where('workshop_id', $workshop->id)->whereDate('created_at', today())->distinct('user_id')->count('user_id');
$latestReview = \App\Models\Review::where('workshop_id', $workshop->id)->latest()->first();

$topServices = \App\Models\BookingDetail::whereHas('booking', fn($q) => $q->where('workshop_id', $workshop->id))
    ->with('service')
    ->selectRaw('service_id, count(*) as total')
    ->groupBy('service_id')
    ->orderByDesc('total')
    ->take(5)
    ->get();
@endphp

<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Dashboard Bengkel</h1>
        <p class="subtitle">{{ $workshop->name }}@if($workshop->city) · {{ $workshop->city->name }}@endif</p>
      </div>
      <div class="dash-head__actions">
        <a href="{{ route('workshop.edit') }}" class="btn btn--outline btn--sm">
          <i data-lucide="map-pin" class="icon-sm"></i>
          <span>Atur Lokasi &amp; Jam</span>
        </a>
        <a href="{{ route('workshop.bookings.export') }}" class="btn btn--outline btn--sm">
          <i data-lucide="download" class="icon-sm"></i>
          <span>Export CSV</span>
        </a>
        <a href="{{ route('workshops.show', $workshop->slug) }}" class="btn btn--primary btn--sm">
          <i data-lucide="external-link" class="icon-sm"></i>
          <span>Halaman Publik</span>
        </a>
      </div>
    </div>

    {{-- Row 1: Primary KPIs (4 cols) --}}
    <div class="stat-cards stat-cards--4">
      <div class="stat-card stat-card--featured">
        <div class="stat-card__top">
          <span class="stat-card__label">Pendapatan Lunas</span>
          <span class="stat-card__icon"><i data-lucide="wallet" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value tabular-nums">Rp{{ number_format($stats['paid_revenue'] ?? 0, 0, ',', '.') }}</div>
        <div class="stat-card__meta">Total pembayaran berstatus lunas</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Booking</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="calendar-check" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--accent">{{ $stats['total_bookings'] }}</div>
        <div class="stat-card__meta">Akumulasi seluruh reservasi</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Menunggu Konfirmasi</span>
          <span class="stat-card__icon stat-card__icon--warning"><i data-lucide="clock" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--warning">{{ $stats['pending'] }}</div>
        <div class="stat-card__meta">Perlu respons jadwal segera</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Servis Selesai</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="check-circle-2" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--success">{{ $stats['completed'] }}</div>
        <div class="stat-card__meta">Tercatat ke buku servis pelanggan</div>
      </div>
    </div>

    {{-- Row 2: Operational KPIs (4 cols) --}}
    <div class="stat-cards stat-cards--4" style="margin-bottom:24px;">
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Layanan Aktif</span>
          <span class="stat-card__icon"><i data-lucide="wrench" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value">{{ $stats['total_services'] }}</div>
        <div class="stat-card__meta">Paket tersedia di profil</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Jadwal Hari Ini</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="calendar" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value">{{ $todayBookings }}</div>
        <div class="stat-card__meta">Antrean kendaraan hari ini</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Pelanggan Hari Ini</span>
          <span class="stat-card__icon"><i data-lucide="users" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value">{{ $newCustomers }}</div>
        <div class="stat-card__meta">Pemesan unik yang masuk hari ini</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Ulasan Terbaru</span>
          <span class="stat-card__icon stat-card__icon--warning"><i data-lucide="star" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--warning">{{ $latestReview ? $latestReview->rating . '/5' : '-' }}</div>
        <div class="stat-card__meta">Penilaian terakhir pelanggan</div>
      </div>
    </div>

    {{-- Analytics Charts --}}
    <div class="cards-grid-charts">
      <div class="chart-card">
        <div class="chart-card__head">
          <h3>Tren Booking Masuk</h3>
          <span class="chart-card__tag">7 Hari Terakhir</span>
        </div>
        <div class="chart-box">
          <canvas id="bookingChart"></canvas>
        </div>
      </div>

      <div class="chart-card">
        <div class="chart-card__head">
          <h3>Distribusi Status</h3>
          <span class="chart-card__tag">Keseluruhan</span>
        </div>
        <div class="chart-box">
          <canvas id="statusChart"></canvas>
        </div>
      </div>
    </div>

    <div class="chart-card" style="margin-bottom:24px;">
      <div class="chart-card__head">
        <h3>Pendapatan Lunas (6 Bulan Terakhir)</h3>
        <span class="chart-card__tag">Bulanan · IDR</span>
      </div>
      <div class="chart-box">
        <canvas id="workshopRevenueChart"></canvas>
      </div>
    </div>

    {{-- Bottom Lists Side by Side --}}
    <div class="cards-grid-2">
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
          <h3 style="margin:0;display:flex;align-items:center;gap:8px;"><i data-lucide="trending-up" class="icon-sm" style="color:var(--accent);"></i> Layanan Terpopuler</h3>
          <a href="{{ route('workshop.services') }}" class="link-action" style="font-size:0.84rem;">Kelola layanan</a>
        </div>
        @if($topServices->count())
          <div style="display:flex;flex-direction:column;gap:8px;">
            @foreach($topServices as $s)
              <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-radius:8px;background:var(--surface-page);border:1px solid var(--border-crisp);">
                <span style="font-weight:600;font-size:0.9rem;">{{ $s->service->name ?? '-' }}</span>
                <span class="badge badge--orange tabular-nums">{{ $s->total }}x dipesan</span>
              </div>
            @endforeach
          </div>
        @else
          <p style="color:var(--ink-muted);font-size:0.9rem;">Belum ada data pemesanan layanan.</p>
        @endif
      </div>

      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
          <h3 style="margin:0;display:flex;align-items:center;gap:8px;"><i data-lucide="clipboard-list" class="icon-sm" style="color:var(--accent);"></i> Booking Terbaru</h3>
          <a href="{{ route('workshop.bookings') }}" class="link-action" style="font-size:0.84rem;">Lihat semua</a>
        </div>
        @if($bookings->count())
          <div style="display:flex;flex-direction:column;gap:8px;">
            @foreach($bookings->take(5) as $b)
              <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;background:var(--surface-page);border:1px solid var(--border-crisp);">
                <div style="min-width:0;">
                  <strong style="font-size:0.9rem;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $b->user->name ?? '-' }}</strong>
                  <span class="tabular-nums" style="font-size:0.8rem;color:var(--ink-secondary);">{{ $b->booking_date->format('d M Y') }} · {{ $b->booking_time }}</span>
                </div>
                <span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span>
              </div>
            @endforeach
          </div>
        @else
          <p style="color:var(--ink-muted);font-size:0.9rem;">Belum ada booking masuk untuk bengkel ini.</p>
        @endif
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function() {
  var workshopCharts = [];

  function getPalette() {
    var dark = document.documentElement.dataset.theme === 'dark';
    return {
      text: dark ? '#B4BAC6' : '#525866',
      grid: dark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(24, 26, 31, 0.08)',
      accent: dark ? '#F06233' : '#D94E1F',
      accentSoft: dark ? 'rgba(240, 98, 51, 0.18)' : 'rgba(217, 78, 31, 0.12)',
      charcoal: dark ? '#64748B' : '#1E2128',
      surface: dark ? '#1A1D24' : '#FFFFFF'
    };
  }

  function buildWorkshopCharts() {
    workshopCharts.forEach(function(c) {
      if (c && typeof c.destroy === 'function') c.destroy();
    });
    workshopCharts = [];

    var pal = getPalette();

    var bookingEl = document.getElementById('bookingChart');
    if (bookingEl) {
      workshopCharts.push(new Chart(bookingEl, {
        type: 'line',
        data: {
          labels: @json($bookingLabels),
          datasets: [{
            label: 'Booking',
            data: @json($bookingData),
            borderColor: pal.accent,
            backgroundColor: pal.accentSoft,
            fill: true,
            tension: 0.35,
            pointRadius: 4,
            pointBackgroundColor: pal.accent,
            pointBorderColor: pal.surface,
            pointBorderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            x: { grid: { display: false }, ticks: { color: pal.text } },
            y: {
              beginAtZero: true,
              grid: { color: pal.grid },
              ticks: { color: pal.text, precision: 0, stepSize: 1 }
            }
          }
        }
      }));
    }

    var statusEl = document.getElementById('statusChart');
    if (statusEl) {
      workshopCharts.push(new Chart(statusEl, {
        type: 'doughnut',
        data: {
          labels: ['Menunggu', 'Dikonfirmasi', 'Dikerjakan', 'Selesai', 'Dibatalkan'],
          datasets: [{
            data: [{{ $statusData['pending'] }}, {{ $statusData['confirmed'] }}, {{ $statusData['on_process'] }}, {{ $statusData['completed'] }}, {{ $statusData['cancelled'] }}],
            backgroundColor: ['#F59E0B', '#3B82F6', pal.accent, '#10B981', '#EF4444'],
            borderColor: pal.surface,
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '64%',
          plugins: { legend: { position: 'bottom', labels: { color: pal.text, padding: 12, boxWidth: 12 } } }
        }
      }));
    }

    var revEl = document.getElementById('workshopRevenueChart');
    if (revEl) {
      workshopCharts.push(new Chart(revEl, {
        type: 'bar',
        data: {
          labels: @json($revenueLabels ?? []),
          datasets: [{
            label: 'Pendapatan Lunas',
            data: @json($revenueData ?? []),
            backgroundColor: pal.accent,
            hoverBackgroundColor: pal.charcoal,
            borderRadius: 8,
            maxBarThickness: 42
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: function(ctx) {
                  return 'Rp' + Number(ctx.parsed.y || 0).toLocaleString('id-ID');
                }
              }
            }
          },
          scales: {
            x: { grid: { display: false }, ticks: { color: pal.text } },
            y: {
              beginAtZero: true,
              grid: { color: pal.grid },
              ticks: {
                color: pal.text,
                callback: function(value) {
                  return 'Rp' + Number(value).toLocaleString('id-ID');
                }
              }
            }
          }
        }
      }));
    }
  }

  document.addEventListener('DOMContentLoaded', buildWorkshopCharts);
  window.addEventListener('otogap:theme-changed', buildWorkshopCharts);
})();
</script>
@endsection
