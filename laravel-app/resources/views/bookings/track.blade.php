@extends('layouts.app')
@section('title', 'Lacak Status Booking')

@section('content')
<section class="page-header">
  <div class="container">
    <div class="page-header__kicker">
      <i data-lucide="search" class="icon-sm"></i>
      <span>Pelacakan Cepat</span>
    </div>
    <h1>Lacak Status Booking Servis</h1>
    <p>Masukkan kode booking dan email pemesan untuk melihat progres pengerjaan kendaraan Anda tanpa harus masuk akun.</p>
  </div>
</section>

<section class="container section">
  <div class="card" style="max-width:720px;margin:0 auto 24px;padding:24px;">
    <form method="GET" action="{{ route('bookings.track') }}" class="auth-form">
      <div class="form-grid-2">
        <div class="form-group">
          <label for="trackCode">Kode Booking *</label>
          <input type="text" id="trackCode" name="code" value="{{ $code }}" required placeholder="Contoh: OTG-20260701-AB12" style="text-transform:uppercase;font-family:var(--font-mono);">
        </div>
        <div class="form-group">
          <label for="trackEmail">Email Pemesan *</label>
          <input type="email" id="trackEmail" name="email" value="{{ $email }}" required placeholder="email@anda.com">
        </div>
      </div>
      <button type="submit" class="btn btn--primary btn--full">Lacak Status Sekarang</button>
    </form>
  </div>

  @if($searched)
    @if($booking)
      @php
        $steps = ['pending' => 0, 'confirmed' => 1, 'on_process' => 2, 'completed' => 3];
        $curIdx = $steps[$booking->status] ?? -1;
        $tx = $booking->transaction;
        $isPaid = $tx && $tx->status === 'paid';
      @endphp
      <article class="card" style="max-width:720px;margin:0 auto;padding:26px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;padding-bottom:16px;border-bottom:1px solid var(--border-crisp);">
          <div>
            <span class="badge badge--gray tabular-nums" style="font-family:var(--font-mono);">{{ $booking->booking_code }}</span>
            <h2 style="font-size:1.25rem;margin-top:8px;">{{ $booking->workshop->name ?? 'Bengkel OtoGap' }}</h2>
            <p class="tabular-nums" style="font-size:0.88rem;color:var(--ink-secondary);margin-top:4px;">
              {{ $booking->booking_date->format('d M Y') }} · {{ $booking->booking_time }}
              @if($booking->workshop?->city)
                · {{ $booking->workshop->city->name }}
              @endif
            </p>
          </div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <span class="badge badge--{{ $booking->status_color }}">{{ $booking->status_label }}</span>
            <span class="badge badge--{{ $isPaid ? 'green' : 'yellow' }}">{{ $isPaid ? 'Lunas' : 'Belum Bayar' }}</span>
          </div>
        </div>

        @if($booking->status !== 'cancelled')
          <div class="status-tracker" style="margin:20px 0;">
            @foreach(['Menunggu', 'Dikonfirmasi', 'Dikerjakan', 'Selesai'] as $i => $label)
              <div class="status-step {{ $i < $curIdx ? 'is-done' : ($i === $curIdx ? 'is-current' : '') }}">
                <span class="status-step__dot">{{ $i + 1 }}</span>
                <span>{{ $label }}</span>
              </div>
            @endforeach
          </div>
        @else
          <div class="alert alert--error" style="margin:18px 0;">Pesanan booking ini telah dibatalkan.</div>
        @endif

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;padding-top:12px;border-top:1px solid var(--border-crisp);font-size:0.88rem;">
          <div>
            <span style="color:var(--ink-muted);display:block;">Kendaraan</span>
            <strong>{{ $booking->vehicle ? ($booking->vehicle->brand . ' ' . $booking->vehicle->type . ' (' . $booking->vehicle->year . ')') : 'Kendaraan Pemesan' }}</strong>
          </div>
          <div>
            <span style="color:var(--ink-muted);display:block;">Layanan</span>
            <strong>{{ $booking->bookingDetails->pluck('service.name')->filter()->implode(', ') ?: '-' }}</strong>
          </div>
          <div>
            <span style="color:var(--ink-muted);display:block;">Estimasi Biaya</span>
            <strong class="tabular-nums" style="color:var(--accent);">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</strong>
          </div>
        </div>
      </article>
    @else
      <div class="empty-state" style="max-width:720px;margin:0 auto;">
        <div class="empty-state__icon"><i data-lucide="search-x" class="icon"></i></div>
        <h3>Booking Tidak Ditemukan</h3>
        <p style="margin-bottom:0;">Pastikan kode booking (`OTG-...`) dan alamat email sesuai dengan saat Anda melakukan pemesanan.</p>
      </div>
    @endif
  @endif
</section>
@endsection
