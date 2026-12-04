@extends('layouts.app')
@section('title', 'Kelola Booking')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Kelola Booking Pelanggan</h1>
        <p class="subtitle">Konfirmasi jadwal masuk dan perbarui progres pengerjaan kendaraan.</p>
      </div>
    </div>

    @if($bookings->count())
    <div tabindex="0" role="region" aria-label="Daftar booking bengkel" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Pelanggan</th><th>Jadwal</th><th>Layanan</th><th>Total</th><th>Status</th><th>Ubah Status</th></tr>
        </thead>
        <tbody>
          @foreach($bookings as $b)
          <tr>
            <td><strong>{{ $b->user->name ?? '-' }}</strong></td>
            <td class="tabular-nums">{{ $b->booking_date->format('d M Y') }} · {{ $b->booking_time }}</td>
            <td>{{ $b->bookingDetails->pluck('service.name')->implode(', ') ?: '-' }}</td>
            <td class="tabular-nums" style="font-weight:600;">Rp{{ number_format($b->total_price, 0, ',', '.') }}</td>
            <td><span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span></td>
            <td>
              @if(in_array($b->status, ['pending', 'confirmed', 'on_process']))
              <form action="{{ route('workshop.bookings.status', $b->id) }}" method="POST" style="display:inline;">
                @csrf @method('PUT')
                <select name="status" aria-label="Ubah status booking" onchange="this.form.submit()" class="finder-select" style="height:34px;font-size:0.82rem;">
                  <option value="">Pilih aksi...</option>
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
              @else
              <span style="color:var(--ink-muted);font-size:0.82rem;">Tuntas</span>
              @endif
            </td>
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
      <p style="margin-bottom:0;">Pesanan yang masuk akan muncul di tabel ini.</p>
    </div>
    @endif
  </div>
</div>
@endsection
