@extends('layouts.app')
@section('title', 'Audit Log Admin')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Audit Log Admin</h1>
        <p class="subtitle">Riwayat lengkap aksi sensitif admin: verifikasi bengkel, kategori, kota, dan pengumuman.</p>
      </div>
      <div class="dash-head__actions">
        <a href="{{ route('admin.auditLogs.export', $filters) }}" class="btn btn--primary btn--sm">
          <i data-lucide="download" class="icon-sm"></i>
          <span>Export CSV</span>
        </a>
      </div>
    </div>

    <div class="stat-cards stat-cards--4" style="margin-bottom:20px;">
      <div class="stat-card stat-card--featured">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Catatan</span>
          <span class="stat-card__icon"><i data-lucide="shield-check" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value tabular-nums">{{ number_format($summary['total']) }}</div>
        <div class="stat-card__meta">Seluruh aksi tercatat</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Hari Ini</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="calendar" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--accent tabular-nums">{{ number_format($summary['today']) }}</div>
        <div class="stat-card__meta">Aksi admin hari ini</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">7 Hari Terakhir</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="activity" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--success tabular-nums">{{ number_format($summary['week']) }}</div>
        <div class="stat-card__meta">Aktivitas minggu ini</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Penghapusan</span>
          <span class="stat-card__icon stat-card__icon--warning"><i data-lucide="trash-2" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--warning tabular-nums">{{ number_format($summary['deletions']) }}</div>
        <div class="stat-card__meta">Aksi bertipe hapus</div>
      </div>
    </div>

    @if($errors->any())
      <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
    @endif

    <form method="GET" action="{{ route('admin.auditLogs') }}" class="card" style="margin-bottom:20px;">
      <div class="form-grid-2" style="grid-template-columns:repeat(auto-fit,minmax(170px,1fr));align-items:end;">
        <div class="form-group">
          <label for="fAction">Jenis Aksi</label>
          <select id="fAction" name="action">
            <option value="">Semua aksi</option>
            @foreach($actionGroups as $group)
              <option value="{{ $group }}" {{ ($filters['action'] ?? '') === $group ? 'selected' : '' }}>{{ ucfirst($group) }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="fAdmin">Admin</label>
          <select id="fAdmin" name="admin_id">
            <option value="">Semua admin</option>
            @foreach($admins as $adm)
              <option value="{{ $adm->id }}" {{ (string) ($filters['admin_id'] ?? '') === (string) $adm->id ? 'selected' : '' }}>{{ $adm->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="fFrom">Dari Tanggal</label>
          <input id="fFrom" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
        </div>
        <div class="form-group">
          <label for="fTo">Sampai Tanggal</label>
          <input id="fTo" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
        </div>
        <div class="form-group">
          <label for="fQ">Cari Deskripsi / IP</label>
          <input id="fQ" type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="mis. Bengkel Sinar">
        </div>
        <div style="display:flex;gap:8px;">
          <button type="submit" class="btn btn--primary btn--sm">Terapkan</button>
          <a href="{{ route('admin.auditLogs') }}" class="btn btn--outline btn--sm">Reset</a>
        </div>
      </div>
    </form>

    <div tabindex="0" role="region" aria-label="Daftar audit log admin" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Waktu</th><th>Admin</th><th>Aksi</th><th>Deskripsi</th><th>IP Address</th></tr>
        </thead>
        <tbody>
          @forelse($logs as $log)
            <tr>
              <td class="tabular-nums">{{ $log->created_at->format('d M Y H:i') }}</td>
              <td><strong>{{ $log->admin->name ?? 'System' }}</strong></td>
              <td><span class="badge badge--{{ \App\Models\AdminAuditLog::actionBadgeColor($log->action) }}" style="font-family:var(--font-mono);">{{ $log->action }}</span></td>
              <td>{{ $log->description }}</td>
              <td class="tabular-nums" style="font-size:0.82rem;">{{ $log->ip_address ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align:center;color:var(--ink-muted);padding:24px;">Tidak ada catatan audit yang cocok dengan filter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="pagination-wrap">
      {{ $logs->links() }}
    </div>
  </div>
</div>
@endsection
