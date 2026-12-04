@extends('layouts.app')
@section('title', 'Booking Saya')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    <h1>Booking Saya</h1>
    <p class="subtitle">Semua riwayat booking Anda.</p>

    @if($bookings->count())
    <div class="data-table">
      <table>
        <thead>
          <tr><th>Bengkel</th><th>Tanggal</th><th>Jam</th><th>Status</th><th>Total</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach($bookings as $b)
          <tr>
            <td><strong>{{ $b->workshop->name ?? '-' }}</strong></td>
            <td>{{ $b->booking_date->format('d M Y') }}</td>
            <td>{{ $b->booking_time }}</td>
            <td><span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span></td>
            <td>Rp{{ number_format($b->total_price, 0, ',', '.') }}</td>
            <td>
              @if($b->status === 'completed')
              <a href="{{ route('workshops.show', $b->workshop->slug) }}?booking_id={{ $b->id }}" class="btn btn--success btn--sm" title="Beri Ulasan">
                ⭐ Beri Ulasan
              </a>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $bookings->links() }}
    @else
    <div class="empty-state">
      <div class="empty-state__icon">📋</div>
      <h3>Belum ada booking</h3>
      <p>Mulai cari bengkel dan buat booking.</p>
      <a href="{{ route('workshops.index') }}" class="btn btn--primary">Cari Bengkel</a>
    </div>
    @endif
  </div>
</div>
@endsection