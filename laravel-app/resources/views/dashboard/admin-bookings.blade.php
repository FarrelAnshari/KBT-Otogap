@extends('layouts.app')
@section('title', 'Semua Booking')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Semua Booking</h1>
        <p class="subtitle">Riwayat transaksi booking seluruh pelanggan dan mitra bengkel.</p>
      </div>
      <a href="{{ route('admin.bookings.export') }}" class="btn btn--outline btn--sm">
        <i data-lucide="download" class="icon-sm"></i>
        <span>Export CSV</span>
      </a>
    </div>

    <form method="GET" action="{{ route('admin.bookings') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px;">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode, pelanggan, atau bengkel..." class="finder-input" style="max-width:300px;height:38px;">
      <select name="status" class="finder-select" style="height:38px;" aria-label="Filter status booking">
        <option value="">Semua Status</option>
        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
        <option value="on_process" {{ request('status') === 'on_process' ? 'selected' : '' }}>Dikerjakan</option>
        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
      </select>
      <button type="submit" class="btn btn--charcoal btn--sm">Filter</button>
      @if(request()->filled('q') || request()->filled('status'))
        <a href="{{ route('admin.bookings') }}" class="btn btn--outline btn--sm">Reset</a>
      @endif
    </form>

    @if($bookings->count())
    <div tabindex="0" role="region" aria-label="Daftar semua booking" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Pelanggan</th><th>Bengkel</th><th>Tanggal</th><th>Status</th><th>Total</th></tr>
        </thead>
        <tbody>
          @foreach($bookings as $b)
          <tr>
            <td><strong>{{ $b->user->name ?? '-' }}</strong></td>
            <td>{{ $b->workshop->name ?? '-' }}</td>
            <td class="tabular-nums">{{ $b->booking_date->format('d M Y') }}</td>
            <td><span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span></td>
            <td class="tabular-nums" style="font-weight:600;">Rp{{ number_format($b->total_price, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="pagination-wrap">
      {{ $bookings->links() }}
    </div>
    @else
    <div class="empty-state">
      <div class="empty-state__icon"><i data-lucide="clipboard-list" class="icon"></i></div>
      <h3>Belum ada booking</h3>
      <p style="margin-bottom:0;">Data transaksi booking akan tampil di sini.</p>
    </div>
    @endif
  </div>
</div>
@endsection
