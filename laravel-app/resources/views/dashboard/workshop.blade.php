@extends('layouts.app')
@section('title', 'Dashboard Bengkel')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Dashboard Bengkel</h1>
        <p class="subtitle">{{ $workshop->name }}</p>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('workshop.edit') }}" class="btn btn--outline btn--sm">
          <i data-lucide="map-pin" class="icon-sm"></i>
          <span>Atur Lokasi &amp; Jam</span>
        </a>
        <a href="{{ route('workshops.show', $workshop->slug) }}" class="btn btn--charcoal btn--sm">
          <i data-lucide="external-link" class="icon-sm"></i>
          <span>Lihat Halaman Publik</span>
        </a>
      </div>
    </div>

    {{-- Statistik --}}
    <div class="stat-cards">
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Booking</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="calendar-check" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--accent">{{ $stats['total_bookings'] }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Menunggu Konfirmasi</span>
          <span class="stat-card__icon stat-card__icon--warning"><i data-lucide="clock" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--warning">{{ $stats['pending'] }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Selesai</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="check-circle-2" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--success">{{ $stats['completed'] }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Layanan</span>
          <span class="stat-card__icon"><i data-lucide="wrench" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value">{{ $stats['total_services'] }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Pendapatan Lunas</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="wallet" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--success tabular-nums" style="font-size:1.35rem;">Rp{{ number_format($stats['paid_revenue'] ?? 0, 0, ',', '.') }}</div>
      </div>
    </div>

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

    <div class="cards-grid-charts">
      <div class="card">
        <h3>Tren Booking (7 Hari Terakhir)</h3>
        <canvas id="bookingChart" height="190"></canvas>
      </div>
      <div class="card">
        <h3>Distribusi Status</h3>
        <canvas id="statusChart" height="190"></canvas>
      </div>
    </div>

    <div class="card" style="margin-bottom:24px;">
      <h3>Pendapatan Lunas (6 Bulan Terakhir)</h3>
      <canvas id="workshopRevenueChart" height="110"></canvas>
    </div>

    <div class="stat-cards" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
      <div class="stat-card">
        <div class="stat-card__top"><span class="stat-card__label">Booking Hari Ini</span></div>
        <div class="stat-card__value">{{ $todayBookings }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top"><span class="stat-card__label">Pelanggan Hari Ini</span></div>
        <div class="stat-card__value">{{ $newCustomers }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top"><span class="stat-card__label">Rating Ulasan Terbaru</span></div>
        <div class="stat-card__value stat-card__value--warning">{{ $latestReview ? $latestReview->rating . '/5' : '-' }}</div>
      </div>
    </div>

    @if($topServices->count())
    <div style="margin-bottom:28px;">
      <h2 class="section-heading"><i data-lucide="trending-up" class="icon" style="color:var(--accent);"></i> Layanan Paling Banyak Dipesan</h2>
      <div style="display:flex;flex-direction:column;gap:8px;">
        @foreach($topServices as $s)
        <div class="card" style="display:flex;justify-content:space-between;align-items:center;padding:14px 18px;">
          <span style="font-weight:600;">{{ $s->service->name ?? '-' }}</span>
          <span class="tabular-nums" style="font-weight:700;color:var(--accent);">{{ $s->total }}x dipesan</span>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <h2 class="section-heading" style="margin-bottom:0;"><i data-lucide="clipboard-list" class="icon" style="color:var(--accent);"></i> Booking Terbaru</h2>
      <a href="{{ route('workshop.bookings') }}" class="link-action" style="font-size:0.86rem;">Kelola semua</a>
    </div>

    @if($bookings->count())
    <div style="display:flex;flex-direction:column;gap:10px;">
      @foreach($bookings as $b)
      <div class="card" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:14px 18px;">
        <div>
          <strong>{{ $b->user->name ?? '-' }}</strong>
          <p class="tabular-nums" style="font-size:0.84rem;color:var(--ink-secondary);">{{ $b->booking_date->format('d M Y') }} · {{ $b->booking_time }}</p>
        </div>
        <span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span>
      </div>
      @endforeach
    </div>
    @else
    <div class="empty-state">
      <div class="empty-state__icon"><i data-lucide="clipboard-list" class="icon"></i></div>
      <h3>Belum ada booking masuk</h3>
      <p style="margin-bottom:0;">Pesanan servis dari pelanggan akan tampil di sini.</p>
    </div>
    @endif
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  new Chart(document.getElementById('bookingChart'), {
    type: 'line',
    data: {
      labels: @json($bookingLabels),
      datasets: [{
        label: 'Booking',
        data: @json($bookingData),
        borderColor: '#D94E1F',
        backgroundColor: 'rgba(217, 78, 31, 0.10)',
        fill: true,
        tension: 0.35,
        pointRadius: 4,
        pointBackgroundColor: '#D94E1F'
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
  });

  new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
      labels: ['Menunggu', 'Dikonfirmasi', 'Dikerjakan', 'Selesai', 'Dibatalkan'],
      datasets: [{
        data: [{{ $statusData['pending'] }}, {{ $statusData['confirmed'] }}, {{ $statusData['on_process'] }}, {{ $statusData['completed'] }}, {{ $statusData['cancelled'] }}],
        backgroundColor: ['#D97706', '#1E40AF', '#D94E1F', '#15803D', '#B91C1C']
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } }
    }
  });

  var revEl = document.getElementById('workshopRevenueChart');
  if (revEl) {
    new Chart(revEl, {
      type: 'bar',
      data: {
        labels: @json($revenueLabels ?? []),
        datasets: [{
          label: 'Pendapatan Lunas (Rp)',
          data: @json($revenueData ?? []),
          backgroundColor: '#1E2128',
          hoverBackgroundColor: '#D94E1F',
          borderRadius: 8
        }]
      },
      options: {
        responsive: true,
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
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return 'Rp' + Number(value).toLocaleString('id-ID');
              }
            }
          }
        }
      }
    });
  }
});
</script>
@endsection
