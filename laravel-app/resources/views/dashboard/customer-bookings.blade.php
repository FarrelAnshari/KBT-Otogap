@extends('layouts.app')
@section('title', 'Booking Saya')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Booking Saya</h1>
        <p class="subtitle">Pantau status pengerjaan, bukti tagihan, dan riwayat servis kendaraan Anda.</p>
      </div>
      <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">
        <i data-lucide="plus" class="icon-sm"></i>
        <span>Booking Baru</span>
      </a>
    </div>

    @if($bookings->count())
    <div style="display:flex;flex-direction:column;gap:14px;">
      @foreach($bookings as $b)
      @php
        $steps = ['pending' => 0, 'confirmed' => 1, 'on_process' => 2, 'completed' => 3];
        $curIdx = $steps[$b->status] ?? -1;
        $tx = $b->transaction;
        $isPaid = $tx && $tx->status === 'paid';
      @endphp
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;">
          <div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px;">
              <strong style="font-size:1.05rem;">{{ $b->workshop->name ?? '-' }}</strong>
              @if($b->booking_code)
              <span class="badge badge--gray tabular-nums" style="font-family:var(--font-mono);">{{ $b->booking_code }}</span>
              @endif
            </div>
            <div class="tabular-nums" style="font-size:0.86rem;color:var(--ink-secondary);">
              {{ $b->booking_date->format('d M Y') }} · {{ $b->booking_time }} ·
              <strong style="color:var(--ink-primary);">Rp{{ number_format($b->total_price, 0, ',', '.') }}</strong>
              @if($b->vehicle)
                · {{ $b->vehicle->brand }} {{ $b->vehicle->type }} ({{ $b->vehicle->license_plate }})
              @endif
            </div>
            <div style="font-size:0.82rem;color:var(--ink-muted);margin-top:4px;">
              Pembayaran: {{ $tx?->paymentMethod?->name ?? 'Bayar di Bengkel' }}
              <span class="badge badge--{{ $isPaid ? 'green' : 'yellow' }}" style="margin-left:6px;padding:2px 8px;">{{ $isPaid ? 'Lunas' : 'Belum Bayar' }}</span>
            </div>
          </div>

          <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span>
            <a href="{{ route('bookings.invoice', $b->id) }}" class="btn btn--outline btn--sm">
              <i data-lucide="file-text" class="icon-sm"></i>
              <span>Invoice</span>
            </a>
            @if($b->status === 'pending')
            <form action="{{ route('customer.bookings.cancel', $b->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
              @csrf @method('PUT')
              <button type="submit" class="btn btn--danger-soft btn--sm">Batalkan</button>
            </form>
            @endif
            @if($b->status === 'completed' && $b->workshop)
            <a href="{{ route('workshops.show', $b->workshop->slug) }}?booking_id={{ $b->id }}" class="btn btn--primary btn--sm">
              <i data-lucide="star" class="icon-sm"></i>
              <span>Beri Ulasan</span>
            </a>
            @endif
          </div>
        </div>

        @if($b->status !== 'cancelled')
        <div class="status-tracker">
          @foreach(['Menunggu', 'Dikonfirmasi', 'Dikerjakan', 'Selesai'] as $i => $label)
          <div class="status-step {{ $i < $curIdx ? 'is-done' : ($i === $curIdx ? 'is-current' : '') }}">
            <span class="status-step__dot">{{ $i + 1 }}</span>
            <span>{{ $label }}</span>
          </div>
          @endforeach
        </div>
        @endif
      </div>
      @endforeach
    </div>

    <div class="pagination-wrap">
      {{ $bookings->links() }}
    </div>
    @else
    <div class="empty-state">
      <div class="empty-state__icon"><i data-lucide="clipboard-list" class="icon"></i></div>
      <h3>Belum ada booking</h3>
      <p>Mulai cari bengkel terdekat dan jadwalkan perawatan kendaraan Anda.</p>
      <a href="{{ route('workshops.index') }}" class="btn btn--primary">Cari Bengkel</a>
    </div>
    @endif
  </div>
</div>
@endsection
