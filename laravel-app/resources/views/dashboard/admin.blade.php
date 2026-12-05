@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('head')
<link rel="stylesheet" href="{{ asset('css/dashboard-live.css') }}">
@endsection

@section('content')
<div class="dashboard" data-live-metrics-url="{{ route('dashboard.liveMetrics') }}" data-live-role="admin">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Analytics &amp; Monitoring</h1>
        <p class="subtitle">Ringkasan pendapatan, transaksi booking, pertumbuhan bengkel, dan trafik OtoGap.</p>
      </div>
      <div class="dash-head__actions">
        <span class="live-sync-pill" id="liveSyncPill" title="Pembaruan otomatis angka & aktivitas dashboard">
          <span class="live-sync-pill__dot" aria-hidden="true"></span>
          <span id="liveSyncTime" class="tabular-nums">Live · {{ now()->format('H:i:s') }}</span>
          <button type="button" class="live-sync-btn" id="liveSyncRefreshBtn" aria-label="Perbarui metrik sekarang" title="Perbarui sekarang">
            <i data-lucide="refresh-cw" style="width:13px;height:13px;"></i>
          </button>
        </span>
        <a href="{{ route('admin.workshops') }}" class="btn btn--outline btn--sm">
          <i data-lucide="store" class="icon-sm"></i>
          <span>Kelola Bengkel</span>
        </a>
        <a href="{{ route('admin.bookings.export') }}" class="btn btn--primary btn--sm">
          <i data-lucide="download" class="icon-sm"></i>
          <span>Export CSV</span>
        </a>
      </div>
    </div>

    {{-- Row 1: Primary Platform KPIs (4 cols) --}}
    <div class="stat-cards stat-cards--4">
      <div class="stat-card stat-card--featured">
        <div class="stat-card__top">
          <span class="stat-card__label">Pendapatan Lunas</span>
          <span class="stat-card__icon"><i data-lucide="wallet" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value tabular-nums" data-kpi="paid_revenue">Rp{{ number_format($stats['paid_revenue'] ?? 0, 0, ',', '.') }}</div>
        <div class="stat-card__meta">Total transaksi terverifikasi lunas</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Booking</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="calendar-check" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--accent" data-kpi="total_bookings">{{ number_format($stats['total_bookings']) }}</div>
        <div class="stat-card__meta">Pesanan servis seluruh bengkel</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Pengguna Terdaftar</span>
          <span class="stat-card__icon"><i data-lucide="users" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value" data-kpi="total_users">{{ number_format($stats['total_users']) }}</div>
        <div class="stat-card__meta">Customer, mitra &amp; admin aktif</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Mitra Bengkel</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="store" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--success" data-kpi="total_workshops">{{ number_format($stats['total_workshops']) }}</div>
        <div class="stat-card__meta">Bengkel terdaftar di peta</div>
      </div>
    </div>

    {{-- Row 2: Secondary Engagement KPIs (3 cols, zero orphans) --}}
    <div class="stat-cards stat-cards--3" style="margin-bottom:24px;">
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Kunjungan Website</span>
          <span class="stat-card__icon stat-card__icon--warning"><i data-lucide="eye" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value" data-kpi="total_visits">{{ number_format($stats['total_visits']) }}</div>
        <div class="stat-card__meta">Sesi halaman terpantau sistem</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Kendaraan Pelanggan</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="car" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value" data-kpi="total_vehicles">{{ number_format($stats['total_vehicles']) }}</div>
        <div class="stat-card__meta">Unit terdaftar di garasi pengguna</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Bengkel Difavoritkan</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="heart" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value" data-kpi="total_favorites">{{ number_format($stats['total_favorites']) }}</div>
        <div class="stat-card__meta">Simpanan bookmark pelanggan</div>
      </div>
    </div>

    {{-- Revenue Primary Chart --}}
    <div class="chart-card" style="margin-bottom:18px;">
      <div class="chart-card__head">
        <h3>Total Pendapatan Lunas Platform (6 Bulan Terakhir)</h3>
        <span class="chart-card__tag">Bulanan · IDR</span>
      </div>
      <div class="chart-box chart-box--tall">
        <canvas id="adminRevenueChart"></canvas>
      </div>
    </div>

    {{-- Traffic & Pages Charts --}}
    <div class="cards-grid-2">
      <div class="chart-card">
        <div class="chart-card__head">
          <h3>Kunjungan Website</h3>
          <span class="chart-card__tag">7 Hari Terakhir</span>
        </div>
        <div class="chart-box">
          <canvas id="visitsChart"></canvas>
        </div>
      </div>

      <div class="chart-card">
        <div class="chart-card__head">
          <h3>Halaman Terpopuler</h3>
          <span class="chart-card__tag">Top 5</span>
        </div>
        <div class="chart-box">
          <canvas id="pagesChart"></canvas>
        </div>
      </div>
    </div>

    {{-- Audience & Booking Status Doughnuts --}}
    <div class="cards-grid-2">
      <div class="chart-card">
        <div class="chart-card__head">
          <h3>Segmen Pengunjung</h3>
          <span class="chart-card__tag">Sesi</span>
        </div>
        <div class="chart-box chart-box--sm">
          <canvas id="userTypesChart"></canvas>
        </div>
      </div>

      <div class="chart-card">
        <div class="chart-card__head">
          <h3>Distribusi Status Booking</h3>
          <span class="chart-card__tag">Keseluruhan</span>
        </div>
        <div class="chart-box chart-box--sm">
          <canvas id="statusChart"></canvas>
        </div>
      </div>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin:8px 0 12px;">
      <h2 class="section-heading" style="margin-bottom:0;"><i data-lucide="activity" class="icon" style="color:var(--accent);"></i> Aktivitas Kunjungan Terbaru</h2>
    </div>
    <div tabindex="0" role="region" aria-label="Aktivitas website terbaru" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Waktu</th><th>Pengguna</th><th>Halaman</th><th>Alamat IP</th><th>Browser</th></tr>
        </thead>
        <tbody id="adminRecentActivityBody">
          @forelse($recentActivity as $activity)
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
            <td style="color:var(--ink-secondary);">{{ \App\Services\DashboardMetricsService::detectBrowser($activity->user_agent) }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="5" style="text-align:center;color:var(--ink-muted);padding:24px;">Belum ada catatan aktivitas kunjungan.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function() {
  var adminChartInstances = [];
  var adminStatusChartInstance = null;
  var latestBookingStatusCounts = @json($bookingStatusCounts ?? []);

  function getChartPalette() {
    var dark = document.documentElement.dataset.theme === 'dark';
    return {
      dark: dark,
      text: dark ? '#B4BAC6' : '#525866',
      grid: dark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(24, 26, 31, 0.08)',
      accent: dark ? '#F06233' : '#D94E1F',
      accentSoft: dark ? 'rgba(240, 98, 51, 0.18)' : 'rgba(217, 78, 31, 0.12)',
      charcoal: dark ? '#64748B' : '#1E2128',
      barColors: dark
        ? ['#F06233', '#60A5FA', '#34D399', '#FBBF24', '#94A3B8']
        : ['#D94E1F', '#1E2128', '#525866', '#D97706', '#15803D'],
      doughnutSurface: dark ? '#1A1D24' : '#FFFFFF'
    };
  }

  function buildAdminCharts() {
    adminChartInstances.forEach(function(inst) {
      if (inst && typeof inst.destroy === 'function') inst.destroy();
    });
    adminChartInstances = [];

    var pal = getChartPalette();

    var revEl = document.getElementById('adminRevenueChart');
    if (revEl) {
      adminChartInstances.push(new Chart(revEl, {
        type: 'bar',
        data: {
          labels: @json($revenueLabels ?? []),
          datasets: [{
            label: 'Pendapatan Lunas',
            data: @json($revenueData ?? []),
            backgroundColor: pal.accent,
            hoverBackgroundColor: pal.charcoal,
            borderRadius: 8,
            maxBarThickness: 44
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

    var visitsEl = document.getElementById('visitsChart');
    if (visitsEl) {
      adminChartInstances.push(new Chart(visitsEl, {
        type: 'line',
        data: {
          labels: {!! json_encode($visitLabels) !!},
          datasets: [{
            label: 'Kunjungan',
            data: {!! json_encode($visitData) !!},
            borderColor: pal.accent,
            backgroundColor: pal.accentSoft,
            fill: true,
            tension: 0.35,
            pointRadius: 4,
            pointBackgroundColor: pal.accent,
            pointBorderColor: pal.doughnutSurface,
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

    var pagesEl = document.getElementById('pagesChart');
    if (pagesEl) {
      adminChartInstances.push(new Chart(pagesEl, {
        type: 'bar',
        data: {
          labels: {!! json_encode($topPages->pluck('page')) !!},
          datasets: [{
            label: 'Kunjungan',
            data: {!! json_encode($topPages->pluck('count')) !!},
            backgroundColor: pal.barColors,
            borderRadius: 6,
            maxBarThickness: 28
          }]
        },
        options: {
          indexAxis: 'y',
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            x: {
              beginAtZero: true,
              grid: { color: pal.grid },
              ticks: { color: pal.text, precision: 0, stepSize: 1 }
            },
            y: { grid: { display: false }, ticks: { color: pal.text } }
          }
        }
      }));
    }

    var userTypesEl = document.getElementById('userTypesChart');
    if (userTypesEl) {
      adminChartInstances.push(new Chart(userTypesEl, {
        type: 'doughnut',
        data: {
          labels: ['Guest', 'Customer', 'Admin'],
          datasets: [{
            data: [{{ $userTypes['guest'] }}, {{ $userTypes['customer'] }}, {{ $userTypes['admin'] }}],
            backgroundColor: ['#717786', pal.accent, pal.charcoal],
            borderColor: pal.doughnutSurface,
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '64%',
          plugins: {
            legend: { position: 'bottom', labels: { color: pal.text, padding: 14, boxWidth: 12 } }
          }
        }
      }));
    }

    var statusEl = document.getElementById('statusChart');
    if (statusEl) {
      adminStatusChartInstance = new Chart(statusEl, {
        type: 'doughnut',
        data: {
          labels: ['Menunggu', 'Dikonfirmasi', 'Dikerjakan', 'Selesai', 'Dibatalkan'],
          datasets: [{
            data: [
              latestBookingStatusCounts.pending || 0,
              latestBookingStatusCounts.confirmed || 0,
              latestBookingStatusCounts.on_process || 0,
              latestBookingStatusCounts.completed || 0,
              latestBookingStatusCounts.cancelled || 0
            ],
            backgroundColor: ['#F59E0B', '#3B82F6', pal.accent, '#10B981', '#EF4444'],
            borderColor: pal.doughnutSurface,
            borderWidth: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '64%',
          plugins: {
            legend: { position: 'bottom', labels: { color: pal.text, padding: 14, boxWidth: 12 } }
          }
        }
      });
      adminChartInstances.push(adminStatusChartInstance);
    }
  }

  window.otogapUpdateAdminStatusChart = function(counts) {
    if (!counts) return;
    latestBookingStatusCounts = counts;
    if (!adminStatusChartInstance) return;
    adminStatusChartInstance.data.datasets[0].data = [
      counts.pending || 0,
      counts.confirmed || 0,
      counts.on_process || 0,
      counts.completed || 0,
      counts.cancelled || 0
    ];
    adminStatusChartInstance.update('none');
  };

  document.addEventListener('DOMContentLoaded', buildAdminCharts);
  window.addEventListener('otogap:theme-changed', buildAdminCharts);
})();
</script>
@endsection

@section('scripts')
<script src="{{ asset('js/dashboard-live.js') }}" defer></script>
@endsection
