@extends('layouts.app')
@section('title', 'Kelola Booking')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <h1>Kelola Booking</h1>
    <p class="subtitle">Konfirmasi dan ubah status booking pelanggan.</p>
    @if(session('success'))<div class="alert alert--success"><p>{{ session('success') }}</p></div>@endif

    @if($bookings->count())
    <div class="data-table">
      <table>
        <thead><tr><th>Pelanggan</th><th>Tanggal</th><th>Jam</th><th>Layanan</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($bookings as $b)
          <tr>
            <td><strong>{{ $b->user->name }}</strong></td>
            <td>{{ $b->booking_date->format('d M Y') }}</td>
            <td>{{ $b->booking_time }}</td>
            <td>{{ $b->bookingDetails->pluck('service.name')->implode(', ') ?: '-' }}</td>
            <td>Rp{{ number_format($b->total_price, 0, ',', '.') }}</td>
            <td><span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span></td>
            <td>
              @if(in_array($b->status, ['pending', 'confirmed', 'on_process']))
              <form action="{{ route('workshop.bookings.status', $b->id) }}" method="POST" style="display:inline;">
                @csrf @method('PUT')
                <select name="status" onchange="this.form.submit()" style="padding:4px 8px;border:1px solid var(--line);border-radius:6px;font-size:0.8rem;">
                  <option value="">Ubah</option>
                  @if($b->status === 'pending')
                  <option value="confirmed">Konfirmasi</option>
                  @endif
                  @if(in_array($b->status, ['pending', 'confirmed']))
                  <option value="on_process">Mulai Kerjakan</option>
                  @endif
                  <option value="completed">Selesai</option>
                  <option value="cancelled">Batalkan</option>
                </select>
              </form>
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
    </div>
    @endif
  </div>
</div>
@endsection