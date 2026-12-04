@extends('layouts.app')
@section('title', 'Booking Saya')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Booking Saya</h1>
        <p class="subtitle">Pantau status pengerjaan dan riwayat servis kendaraan Anda.</p>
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
      @endphp
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;">
          <div>
            <strong style="font-size:1.05rem;">{{ $b->workshop->name ?? '-' }}</strong>
            <div class="tabular-nums" style="font-size:0.86rem;color:var(--ink-secondary);margin-top:4px;">
              {{ $b->booking_date->format('d M Y') }} · {{ $b->booking_time }} · <strong style="color:var(--ink-primary);">Rp{{ number_format($b->total_price, 0, ',', '.') }}</strong>
            </div>
          </div>
          <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span>
            @if($b->status === 'completed' && $b->workshop)
            <a href="{{ route('workshops.show', $b->workshop->slug) }}?booking_id={{ $b->id }}" class="btn btn--outline btn--sm">
              <i data-lucide="star" class="icon-sm" style="color:var(--star);"></i>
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
