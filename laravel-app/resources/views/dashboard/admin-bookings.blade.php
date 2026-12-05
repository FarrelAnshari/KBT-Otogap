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
