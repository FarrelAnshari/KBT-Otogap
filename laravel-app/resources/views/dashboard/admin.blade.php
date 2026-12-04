@extends('layouts.app')
@section('title', 'Dashboard Admin - Analytics')

@section('content')
@php
// Helper function to get browser name
function getBrowserName($userAgent) {
    if (strpos($userAgent, 'Chrome') !== false) return 'Chrome';
    if (strpos($userAgent, 'Safari') !== false) return 'Safari';
    if (strpos($userAgent, 'Firefox') !== false) return 'Firefox';
    if (strpos($userAgent, 'Edge') !== false) return 'Edge';
    if (strpos($userAgent, 'Opera') !== false || strpos($userAgent, 'OPR') !== false) return 'Opera';
    return 'Other';
}
@endphp

<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <h1>Website Analytics Dashboard</h1>
    <p class="subtitle">Monitoring dan statistik website OtoGap.</p>

    {{-- Analytics Stats Cards --}}
    <div class="stat-cards">
      <div class="stat-card">
        <div class="stat-card__label">👀 Total Website Visits</div>
        <div class="stat-card__value stat-card__value--blue">{{ number_format($stats['total_visits']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">👥 Total Registered Users</div>
        <div class="stat-card__value">{{ number_format($stats['total_users']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">🏍 Total Vehicles</div>
        <div class="stat-card__value stat-card__value--green">{{ number_format($stats['total_vehicles']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">📅 Total Bookings</div>
        <div class="stat-card__value stat-card__value--gold">{{ number_format($stats['total_bookings']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">🏪 Total Workshops</div>
        <div class="stat-card__value">{{ number_format($stats['total_workshops']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__label">❤️ Total Favorites</div>
        <div class="stat-card__value stat-card__value--red">{{ number_format($stats['total_favorites']) }}</div>
      </div>
    </div>

    {{-- Charts --}}
    <div class="cards-grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 24px;">
      <div class="card">
        <h3>📊 Website Visits (Last 7 Days)</h3>
        <canvas id="visitsChart" height="200"></canvas>
      </div>

      <div class="card">
        <h3>📊 Most Visited Pages</h3>
        <canvas id="pagesChart" height="200"></canvas>
      </div>
    </div>

    <div class="cards-grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 24px;">
      <div class="card">
        <h3>📊 User Types</h3>
        <canvas id="userTypesChart" height="200"></canvas>
      </div>

      <div class="card">
        <h3>📊 Booking Status</h3>
        <canvas id="statusChart" height="200"></canvas>
      </div>
    </div>

    {{-- Recent Activity Table --}}
    <h3 style="margin-bottom:12px;">📋 Recent Website Activity</h3>
    <div class="data-table">
      <table>
        <thead>
          <tr>
            <th>Time</th>
            <th>User</th>
            <th>Page</th>
            <th>IP Address</th>
            <th>Browser</th>
          </tr>
        </thead>
        <tbody>
          @foreach($recentActivity as $activity)
          <tr>
            <td>{{ $activity->visited_at->format('d M Y H:i') }}</td>
            <td>
              @if($activity->user)
                {{ $activity->user->nama }}
                <span class="badge badge--blue" style="font-size:0.75rem;padding:2px 6px;border-radius:4px;margin-left:4px;">
                  {{ ucfirst($activity->user->role) }}
                </span>
              @else
                <span style="color:var(--muted);">Guest</span>
              @endif
            </td>
            <td>{{ $activity->page }}</td>
            <td>{{ $activity->ip_address ?? '-' }}</td>
            <td style="font-size:0.85rem;color:var(--muted);">{{ getBrowserName($activity->user_agent) }}</td>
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
  // Chart 1: Website Visits Last 7 Days (Line Chart)
  new Chart(document.getElementById('visitsChart'), {
    type: 'line',
    data: {
      labels: {!! json_encode($visitLabels) !!},
      datasets: [{
        label: 'Website Visits',
        data: {!! json_encode($visitData) !!},
        borderColor: '#2f4de0',
        backgroundColor: 'rgba(47,77,224,0.1)',
        fill: true,
        tension: 0.4,
        pointRadius: 5,
        pointBackgroundColor: '#2f4de0',
        pointBorderColor: '#fff',
        pointBorderWidth: 2
      }]
    },
    options: { 
      responsive: true, 
      plugins: { legend: { display: false } }, 
      scales: { y: { beginAtZero: true } } 
    }
  });

  // Chart 2: Most Visited Pages (Bar Chart)
  new Chart(document.getElementById('pagesChart'), {
    type: 'bar',
    data: {
      labels: {!! json_encode($topPages->pluck('page')) !!},
      datasets: [{
        label: 'Visits',
        data: {!! json_encode($topPages->pluck('count')) !!},
        backgroundColor: [
          'rgba(47,77,224,0.8)',
          'rgba(16,185,129,0.8)',
          'rgba(245,158,11,0.8)',
          'rgba(239,68,68,0.8)',
          'rgba(139,92,246,0.8)'
        ],
        borderRadius: 8
      }]
    },
    options: { 
      responsive: true, 
      plugins: { legend: { display: false } }, 
      scales: { y: { beginAtZero: true } } 
    }
  });

  // Chart 3: User Types (Pie Chart)
  new Chart(document.getElementById('userTypesChart'), {
    type: 'pie',
    data: {
      labels: ['Guest', 'Customer', 'Admin'],
      datasets: [{
        data: [
          {{ $userTypes['guest'] }},
          {{ $userTypes['customer'] }},
          {{ $userTypes['admin'] }}
        ],
        backgroundColor: ['#6b7280', '#2f4de0', '#f59e0b']
      }]
    },
    options: { 
      responsive: true, 
      plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } 
    }
  });

  // Booking Status Chart (Doughnut)
  new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
      labels: ['Pending', 'Confirmed', 'On Process', 'Completed', 'Cancelled'],
      datasets: [{
        data: [
          {{ \App\Models\Booking::where('status', 'pending')->count() }},
          {{ \App\Models\Booking::where('status', 'confirmed')->count() }},
          {{ \App\Models\Booking::where('status', 'on_process')->count() }},
          {{ \App\Models\Booking::where('status', 'completed')->count() }},
          {{ \App\Models\Booking::where('status', 'cancelled')->count() }}
        ],
        backgroundColor: ['#f59e0b','#3b82f6','#f97316','#22c55e','#ef4444']
      }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
  });
});
</script>

@endsection
