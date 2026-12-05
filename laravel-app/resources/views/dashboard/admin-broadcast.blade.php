@extends('layouts.app')
@section('title', 'Pengumuman & Audit Log')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Pengumuman Massal &amp; Audit Log</h1>
        <p class="subtitle">Kirim notifikasi resmi ke seluruh pengguna/mitra bengkel dan pantau riwayat aksi sensitif admin.</p>
      </div>
    </div>

    <div class="card" style="max-width:720px;margin-bottom:28px;">
      <h2 style="font-size:1.1rem;margin-bottom:14px;">Kirim Pengumuman In-App</h2>
      @if($errors->any())
        <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
      @endif
      <form method="POST" action="{{ route('admin.broadcast.send') }}" class="auth-form">
        @csrf
        <div class="form-grid-2">
          <div class="form-group">
            <label for="bTarget">Target Penerima *</label>
            <select id="bTarget" name="audience" required>
              <option value="all">Semua Pengguna Aktif (Customer &amp; Bengkel)</option>
              <option value="customer">Khusus Pelanggan (Customer)</option>
              <option value="bengkel">Khusus Mitra Bengkel</option>
            </select>
          </div>
          <div class="form-group">
            <label for="bLink">Tautan Opsional</label>
            <input id="bLink" type="text" name="link" value="{{ old('link', '/promo') }}" placeholder="/promo atau /bengkel">
          </div>
        </div>
        <div class="form-group">
          <label for="bTitle">Judul Pengumuman *</label>
          <input id="bTitle" type="text" name="title" required maxlength="160" value="{{ old('title') }}" placeholder="Contoh: Promo Akhir Tahun Diskon 20%">
        </div>
        <div class="form-group">
          <label for="bMsg">Isi Pesan *</label>
          <textarea id="bMsg" name="message" rows="3" required maxlength="600" placeholder="Tulis informasi promo, pemeliharaan sistem, atau pengumuman mitra...">{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="btn btn--primary btn--full">Kirim Pengumuman Sekarang</button>
      </form>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;">
      <h2 class="section-heading" style="margin-bottom:0;"><i data-lucide="shield-alert" class="icon" style="color:var(--accent);"></i> Riwayat Audit Aktivitas Admin</h2>
      <a href="{{ route('admin.auditLogs') }}" class="link-action" style="font-size:0.86rem;">Lihat semua &amp; filter</a>
    </div>
    <div tabindex="0" role="region" aria-label="Audit log aktivitas admin" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Waktu</th><th>Admin</th><th>Aksi</th><th>Deskripsi</th><th>IP Address</th></tr>
        </thead>
        <tbody>
          @forelse($logs as $log)
            <tr>
              <td class="tabular-nums">{{ $log->created_at->format('d M Y H:i') }}</td>
              <td><strong>{{ $log->admin->name ?? 'System' }}</strong></td>
              <td><span class="badge badge--gray" style="font-family:var(--font-mono);">{{ $log->action }}</span></td>
              <td>{{ $log->description }}</td>
              <td class="tabular-nums" style="font-size:0.82rem;">{{ $log->ip_address ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align:center;color:var(--ink-muted);padding:24px;">Belum ada catatan audit admin.</td>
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
