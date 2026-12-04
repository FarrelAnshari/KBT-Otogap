@extends('layouts.app')
@section('title', 'Dashboard Bengkel')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <h1>Dashboard Bengkel</h1>
    <p class="subtitle">{{ $workshop->name }}</p>

    {{-- Statistik --}}
    <div class="stat-cards">
      <div class="stat-card">
        <div class="stat-card__label">Total Booking</div>
        <div class="stat-card__value stat-card__value--blue">{{ $stats['total_bookings'] }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">Pending</div>
        <div class="stat-card__value stat-card__value--gold">{{ $stats['pending'] }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">Selesai</div>
        <div class="stat-card__value stat-card__value--green">{{ $stats['completed'] }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">Layanan</div>
        <div class="stat-card__value">{{ $stats['total_services'] }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">Review</div>
        <div class="stat-card__value stat-card__value--blue">{{ $workshop->reviews_count ?? 0 }}</div>
      </div>
    </div>

    {{-- Grafik --}}
    @php
    // Real booking data for last 7 days
    $bookingData = [];
    $statusData = [
        'pending' => 0,
        'confirmed' => 0,
        'on_process' => 0,
        'completed' => 0,
        'cancelled' => 0
    ];
    
    for ($i = 6; $i >= 0; $i--) {
        $date = now()->subDays($i);
        $count = \App\Models\Booking::where('workshop_id', $workshop->id)
            ->whereDate('booking_date', $date)
            ->count();
        $bookingData[] = $count;
    }
    
    // Real status data
    $allBookings = \App\Models\Booking::where('workshop_id', $workshop->id)->get();
    foreach ($allBookings as $booking) {
        if (isset($statusData[$booking->status])) {
            $statusData[$booking->status]++;
        }
    }
    @endphp
    
    <div class="cards-grid" style="grid-template-columns: 2fr 1fr; margin-bottom: 24px;">
      <div class="card">
        <h3>📊 Grafik Booking (7 Hari Terakhir)</h3>
        <canvas id="bookingChart" height="200"></canvas>
      </div>
      <div class="card">
        <h3>📊 Status Booking</h3>
        <canvas id="statusChart" height="200"></canvas>
      </div>
    </div>

    {{-- Booking Hari Ini --}}
    @php
    $todayBookings = \App\Models\Booking::where('workshop_id', $workshop->id)->whereDate('booking_date', today())->with('user')->count();
    $newCustomers = \App\Models\Booking::where('workshop_id', $workshop->id)->whereDate('created_at', today())->distinct('user_id')->count('user_id');
    $latestReview = \App\Models\Review::where('workshop_id', $workshop->id)->with('user')->latest()->first();
    @endphp

    <div class="stat-cards" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">
      <div class="stat-card">
        <div class="stat-card__label">Booking Hari Ini</div>
        <div class="stat-card__value stat-card__value--blue">{{ $todayBookings }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">Customer Baru</div>
        <div class="stat-card__value stat-card__value--gold">{{ $newCustomers }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">Review Terbaru</div>
        <div class="stat-card__value" style="color:var(--green);">{{ $latestReview ? '⭐ ' . $latestReview->rating : '-' }}</div>
      </div>
    </div>

    {{-- Layanan Terlaris --}}
    @php
    $topServices = \App\Models\BookingDetail::whereHas('booking', fn($q) => $q->where('workshop_id', $workshop->id))
        ->with('service')
        ->selectRaw('service_id, count(*) as total')
        ->groupBy('service_id')
        ->orderByDesc('total')
        ->take(5)
        ->get();
    @endphp
    @if($topServices->count())
    <div style="margin-bottom:32px;">
      <h3 style="margin-bottom:12px;">🔥 Layanan Terlaris</h3>
      <div class="cards-grid" style="grid-template-columns: 1fr;">
        @foreach($topServices as $s)
        <div class="card" style="display:flex;justify-content:space-between;align-items:center;">
          <span>{{ $s->service->name ?? '-' }}</span>
          <span style="font-weight:700;color:var(--blue-600);">{{ $s->total }}x dipesan</span>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- Booking Terbaru --}}
    <h3 style="margin-bottom:12px;">📋 Booking Terbaru</h3>
    @if($bookings->count())
    <div class="cards-grid" style="grid-template-columns: 1fr;">
      @foreach($bookings as $b)
      <div class="card" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
        <div>
          <strong>{{ $b->user->name }}</strong>
          <p style="font-size:0.82rem;color:var(--muted);">📅 {{ $b->booking_date->format('d M Y') }} · {{ $b->booking_time }}</p>
        </div>
        <span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span>
      </div>
      @endforeach
    </div>
    @else
    <div class="empty-state">
      <div class="empty-state__icon">📋</div>
      <h3>Belum ada booking</h3>
      <p>Belum ada booking untuk bengkel ini.</p>
    </div>
    @endif
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Booking Chart - Real Data
  new Chart(document.getElementById('bookingChart'), {
    type: 'line',
    data: {
      labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
      datasets: [{
        label: 'Booking',
        data: [{{ implode(',', $bookingData) }}],
        borderColor: '#2f4de0',
        backgroundColor: 'rgba(47,77,224,0.1)',
        fill: true,
        tension: 0.4,
        pointRadius: 4,
        pointBackgroundColor: '#2f4de0'
      }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
  });

  // Status Chart - Real Data
  new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
      labels: ['Pending', 'Confirmed', 'On Process', 'Completed', 'Cancelled'],
      datasets: [{
        data: [{{ $statusData['pending'] }},{{ $statusData['confirmed'] }},{{ $statusData['on_process'] }},{{ $statusData['completed'] }},{{ $statusData['cancelled'] }}],
        backgroundColor: ['#f59e0b','#3b82f6','#f97316','#22c55e','#ef4444']
      }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
  });
});
</script>
@endsection
