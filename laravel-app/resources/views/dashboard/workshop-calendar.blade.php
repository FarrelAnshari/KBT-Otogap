@extends('layouts.app')
@section('title', 'Kalender Antrean Bengkel')

@section('head')
<link rel="stylesheet" href="{{ asset('css/workshop-calendar.css') }}">
@endsection

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Kalender Jadwal Antrean</h1>
        <p class="subtitle">{{ $workshop->name }} · Periode <strong>{{ $weekRangeLabel }}</strong></p>
      </div>
      <div class="dash-head__actions">
        <a href="{{ route('workshop.calendar', ['week' => $prevWeek]) }}" class="btn btn--outline btn--sm">
          <i data-lucide="chevron-left" class="icon-sm"></i>
          <span>Minggu Lalu</span>
        </a>
        <a href="{{ route('workshop.calendar') }}" class="btn btn--outline btn--sm">Minggu Ini</a>
        <a href="{{ route('workshop.calendar', ['week' => $nextWeek]) }}" class="btn btn--outline btn--sm">
          <span>Minggu Depan</span>
          <i data-lucide="chevron-right" class="icon-sm"></i>
        </a>
        <a href="{{ route('workshop.edit') }}" class="btn btn--primary btn--sm">
          <i data-lucide="sliders-horizontal" class="icon-sm"></i>
          <span>Atur Slot &amp; Libur</span>
        </a>
      </div>
    </div>

    <div class="stat-cards stat-cards--4" style="margin-bottom:20px;">
      <div class="stat-card stat-card--featured">
        <div class="stat-card__top">
          <span class="stat-card__label">Booking Minggu Ini</span>
          <span class="stat-card__icon"><i data-lucide="calendar-days" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value tabular-nums">{{ $summary['week_total'] }}</div>
        <div class="stat-card__meta">Antrean aktif non-batal</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Menunggu Konfirmasi</span>
          <span class="stat-card__icon stat-card__icon--warning"><i data-lucide="clock" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--warning tabular-nums">{{ $summary['week_pending'] }}</div>
        <div class="stat-card__meta">Perlu respons mekanik</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Dikonfirmasi &amp; Proses</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="wrench" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--accent tabular-nums">{{ $summary['week_in_progress'] }}</div>
        <div class="stat-card__meta">Terjadwal atau sedang dikerjakan</div>
      </div>

      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Kapasitas per Jam</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="gauge" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--success tabular-nums">{{ $summary['slot_capacity'] }} unit</div>
        <div class="stat-card__meta">Maks. kendaraan bersamaan</div>
      </div>
    </div>

    <div class="cal-legend">
      <span class="cal-legend__item"><span class="cal-swatch cal-swatch--empty"></span> Kosong</span>
      <span class="cal-legend__item"><span class="cal-swatch cal-swatch--open"></span> Tersedia</span>
      <span class="cal-legend__item"><span class="cal-swatch cal-swatch--busy"></span> Mulai Padat</span>
      <span class="cal-legend__item"><span class="cal-swatch cal-swatch--full"></span> Penuh</span>
      <span class="cal-legend__item"><span class="cal-swatch cal-swatch--closed"></span> Tutup / Libur</span>
    </div>

    <div class="cal-grid-wrap" role="region" aria-label="Jadwal mingguan bengkel">
      <table class="cal-table">
        <thead>
          <tr>
            <th class="cal-time-col">Jam</th>
            @foreach($days as $day)
              <th class="cal-day-head {{ $day['is_today'] ? 'is-today' : '' }} {{ $day['is_closed'] ? 'is-closed' : '' }}">
                <div class="cal-day-head__title">
                  <span>{{ $day['label'] }}</span>
                  @if($day['is_today'])
                    <span class="badge badge--orange" style="font-size:0.68rem;">Hari Ini</span>
                  @elseif($day['is_closed'])
                    <span class="badge badge--gray" style="font-size:0.68rem;">Tutup</span>
                  @endif
                </div>
                <div class="cal-day-head__sub tabular-nums">
                  <span>{{ $day['hours_label'] }}</span>
                  @if(!$day['is_closed'])
                    <span>{{ $day['total_bookings'] }}/{{ $day['total_capacity'] }}</span>
                  @endif
                </div>
              </th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($timeRows as $timeRow)
            <tr>
              <td class="cal-time-col">{{ $timeRow }}</td>
              @foreach($days as $day)
                @php
                  $slot = $day['slots'][$timeRow] ?? null;
                  $cellState = $slot ? $slot['state'] : ($day['is_closed'] ? 'closed' : 'closed');
                @endphp
                <td class="cal-cell cal-cell--{{ $cellState }}">
                  @if($slot)
                    <div class="cal-cell__head">
                      <span class="cal-cap-pill {{ $slot['state'] === 'full' ? 'cal-cap-pill--full' : '' }}">
                        {{ $slot['booked_count'] }}/{{ $slot['capacity'] }}
                      </span>
                    </div>
                    @foreach($slot['bookings'] as $b)
                      <a href="{{ route('workshop.bookings') }}" class="cal-booking-chip" title="{{ $b->user->name ?? '-' }} — {{ $b->status_label }}">
                        <span class="cal-booking-chip__name">{{ $b->user->name ?? 'Pelanggan' }}</span>
                        <span class="cal-booking-chip__meta">
                          <span class="tabular-nums">{{ $b->vehicle?->license_plate ?: ($b->booking_code ?: '-') }}</span>
                          <span class="badge badge--{{ $b->status_color }}" style="font-size:0.65rem;padding:1px 5px;">{{ $b->status_label }}</span>
                        </span>
                      </a>
                    @endforeach
                  @elseif($day['is_closed'])
                    <span style="font-size:0.74rem;color:var(--ink-muted);">Tutup</span>
                  @else
                    <span style="font-size:0.74rem;color:var(--ink-muted);">Di luar jam</span>
                  @endif
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
