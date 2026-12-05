@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
@php
$getBrowserName = function ($userAgent) {
    $ua = (string) $userAgent;
    if (strpos($ua, 'Chrome') !== false) return 'Chrome';
    if (strpos($ua, 'Safari') !== false) return 'Safari';
    if (strpos($ua, 'Firefox') !== false) return 'Firefox';
    if (strpos($ua, 'Edge') !== false) return 'Edge';
    if (strpos($ua, 'Opera') !== false || strpos($ua, 'OPR') !== false) return 'Opera';
    return 'Other';
};
@endphp

<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Analytics &amp; Monitoring</h1>
        <p class="subtitle">Ringkasan trafik, pengguna, mitra bengkel, dan transaksi OtoGap.</p>
      </div>
    </div>

    <div class="stat-cards">
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Kunjungan Website</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="eye" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--accent">{{ number_format($stats['total_visits']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Pengguna Terdaftar</span>
          <span class="stat-card__icon"><i data-lucide="users" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value">{{ number_format($stats['total_users']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Kendaraan</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="car" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--success">{{ number_format($stats['total_vehicles']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Booking</span>
          <span class="stat-card__icon stat-card__icon--warning"><i data-lucide="calendar-check" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--warning">{{ number_format($stats['total_bookings']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Pendapatan Lunas</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="wallet" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--success tabular-nums" style="font-size:1.35rem;">Rp{{ number_format($stats['paid_revenue'] ?? 0, 0, ',', '.') }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Bengkel</span>
          <span class="stat-card__icon"><i data-lucide="store" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value">{{ number_format($stats['total_workshops']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Favorit</span>
          <span class="stat-card__icon"><i data-lucide="heart" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value">{{ number_format($stats['total_favorites']) }}</div>
      </div>
    </div>

    <div class="cards-grid-2">
      <div class="card">
        <h3>Kunjungan Website (7 Hari Terakhir)</h3>
        <canvas id="visitsChart" height="190"></canvas>
      </div>
      <div class="card">
        <h3>Halaman Paling Banyak Dikunjungi</h3>
        <canvas id="pagesChart" height="190"></canvas>
      </div>
    </div>

    <div class="cards-grid-2">
      <div class="card">
        <h3>Tipe Pengunjung</h3>
        <canvas id="userTypesChart" height="190"></canvas>
      </div>
      <div class="card">
        <h3>Distribusi Status Booking</h3>
        <canvas id="statusChart" height="190"></canvas>
      </div>
    </div>

    <div class="card" style="margin-bottom:24px;">
      <h3>Total Pendapatan Lunas Platform (6 Bulan Terakhir)</h3>
      <canvas id="adminRevenueChart" height="105"></canvas>
    </div>

    <h2 class="section-heading"><i data-lucide="activity" class="icon" style="color:var(--accent);"></i> Aktivitas Kunjungan Terbaru</h2>
    <div tabindex="0" role="region" aria-label="Aktivitas website terbaru" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Waktu</th><th>Pengguna</th><th>Halaman</th><th>Alamat IP</th><th>Browser</th></tr>
        </thead>
        <tbody>
          @foreach($recentActivity as $activity)
          <tr>
            <td class="tabular-nums">{{ $activity->visited_at->format('d M Y H:i') }}</td>
            <td>
              @if($activity->user)
                <strong>{{ $activity->user->name }}</strong>
                <span class="badge badge--gray" style="margin-left:4px;">{{ ucfirst($activity->user->role) }}</span>
              @else
                <span style="color:var(--ink-muted);">Guest</span>
              @endif
            </td>
            <td style="font-family:var(--font-mono);font-size:0.84rem;">{{ $activity->page }}</td>
            <td class="tabular-nums" style="font-size:0.84rem;">{{ $activity->ip_address ?? '-' }}</td>
            <td style="color:var(--ink-secondary);">{{ $getBrowserName($activity->user_agent) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  new Chart(document.getElementById('visitsChart'), {
    type: 'line',
    data: {
      labels: {!! json_encode($visitLabels) !!},
      datasets: [{
        label: 'Kunjungan',
        data: {!! json_encode($visitData) !!},
        borderColor: '#D94E1F',
        backgroundColor: 'rgba(217, 78, 31, 0.10)',
        fill: true,
        tension: 0.35,
        pointRadius: 4,
        pointBackgroundColor: '#D94E1F',
        pointBorderColor: '#FFFFFF',
        pointBorderWidth: 2
      }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });

  new Chart(document.getElementById('pagesChart'), {
    type: 'bar',
    data: {
      labels: {!! json_encode($topPages->pluck('page')) !!},
      datasets: [{
        label: 'Kunjungan',
        data: {!! json_encode($topPages->pluck('count')) !!},
        backgroundColor: ['#D94E1F', '#1E2128', '#525866', '#D97706', '#15803D'],
        borderRadius: 6
      }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });

  new Chart(document.getElementById('userTypesChart'), {
    type: 'pie',
    data: {
      labels: ['Guest', 'Customer', 'Admin'],
      datasets: [{
        data: [{{ $userTypes['guest'] }}, {{ $userTypes['customer'] }}, {{ $userTypes['admin'] }}],
        backgroundColor: ['#717786', '#D94E1F', '#1E2128']
      }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
  });

  new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
      labels: ['Menunggu', 'Dikonfirmasi', 'Dikerjakan', 'Selesai', 'Dibatalkan'],
      datasets: [{
        data: [
          {{ \App\Models\Booking::where('status', 'pending')->count() }},
          {{ \App\Models\Booking::where('status', 'confirmed')->count() }},
          {{ \App\Models\Booking::where('status', 'on_process')->count() }},
          {{ \App\Models\Booking::where('status', 'completed')->count() }},
          {{ \App\Models\Booking::where('status', 'cancelled')->count() }}
        ],
        backgroundColor: ['#D97706', '#1E40AF', '#D94E1F', '#15803D', '#B91C1C']
      }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
  });

  var adminRevEl = document.getElementById('adminRevenueChart');
  if (adminRevEl) {
    new Chart(adminRevEl, {
      type: 'bar',
      data: {
        labels: @json($revenueLabels ?? []),
        datasets: [{
          label: 'Pendapatan Lunas (Rp)',
          data: @json($revenueData ?? []),
          backgroundColor: '#D94E1F',
          hoverBackgroundColor: '#1E2128',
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
