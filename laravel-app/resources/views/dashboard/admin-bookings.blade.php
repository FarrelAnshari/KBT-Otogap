@extends('layouts.app')
@section('title', 'Semua Booking')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <h1>Semua Booking</h1>
    <p class="subtitle">Riwayat booking seluruh pengguna.</p>
    @if($bookings->count())
    <div class="data-table">
      <table>
        <thead><tr><th>Pelanggan</th><th>Bengkel</th><th>Tanggal</th><th>Status</th><th>Total</th></tr></thead>
        <tbody>
          @foreach($bookings as $b)
          <tr>
            <td>{{ $b->user->name ?? '-' }}</td>
            <td>{{ $b->workshop->name ?? '-' }}</td>
            <td>{{ $b->booking_date->format('d M Y') }}</td>
            <td><span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span></td>
            <td>Rp{{ number_format($b->total_price, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $bookings->links() }}
    @else
    <div class="empty-state"><div class="empty-state__icon">📋</div><h3>Belum ada booking</h3></div>
    @endif
  </div>
</div>
@endsection