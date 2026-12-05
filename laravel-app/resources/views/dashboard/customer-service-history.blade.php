@extends('layouts.app')
@section('title', 'Buku Servis Digital')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-customer')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Buku Servis Digital</h1>
        <p class="subtitle">Catatan lengkap riwayat servis, total biaya perawatan, dan pengingat jadwal berikutnya.</p>
      </div>
      <div class="no-print" style="display:flex;gap:8px;flex-wrap:wrap;">
        <button type="button" class="btn btn--outline btn--sm" onclick="window.print()">
          <i data-lucide="printer" class="icon-sm"></i>
          <span>Cetak Buku Servis</span>
        </button>
        <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">
          <i data-lucide="calendar-plus" class="icon-sm"></i>
          <span>Jadwalkan Servis</span>
        </a>
      </div>
    </div>

    <div class="stat-cards">
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Servis Selesai</span>
          <span class="stat-card__icon stat-card__icon--success"><i data-lucide="check-circle-2" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--success">{{ $totalServices }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Total Pengeluaran</span>
          <span class="stat-card__icon stat-card__icon--accent"><i data-lucide="wallet" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value stat-card__value--accent">Rp{{ number_format($totalCost, 0, ',', '.') }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card__top">
          <span class="stat-card__label">Jadwal Servis Berikutnya</span>
          <span class="stat-card__icon stat-card__icon--warning"><i data-lucide="bell-ring" class="icon-sm"></i></span>
        </div>
        <div class="stat-card__value" style="font-size:1.25rem;">
          {{ $nextReminder && $nextReminder->next_service_date ? $nextReminder->next_service_date->format('d M Y') : '-' }}
        </div>
      </div>
    </div>

    @if($vehicles->count())
    <div class="no-print" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:20px;">
      <a href="{{ route('customer.service-history') }}" class="chip-btn {{ !request('vehicle_id') ? 'is-active' : '' }}">Semua Kendaraan</a>
      @foreach($vehicles as $v)
      <a href="{{ route('customer.service-history', ['vehicle_id' => $v->id]) }}" class="chip-btn {{ (string) request('vehicle_id') === (string) $v->id ? 'is-active' : '' }}">
        {{ $v->brand }} {{ $v->type }} ({{ $v->license_plate }})
      </a>
      @endforeach
    </div>
    @endif

    @if($histories->count())
    <div style="display:flex;flex-direction:column;gap:12px;">
      @foreach($histories as $item)
      <article class="card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;">
          <div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px;">
              <strong style="font-size:1.02rem;">{{ $item->service_name }}</strong>
              @if($item->vehicle)
              <span class="badge badge--gray">{{ $item->vehicle->brand }} {{ $item->vehicle->type }} · {{ $item->vehicle->license_plate }}</span>
              @endif
            </div>
            <div class="tabular-nums" style="font-size:0.86rem;color:var(--ink-secondary);">
              {{ $item->workshop->name ?? 'Bengkel Mitra' }} · {{ $item->service_date->format('d M Y') }}
            </div>
            @if($item->description)
            <p style="font-size:0.85rem;color:var(--ink-muted);margin-top:6px;">{{ $item->description }}</p>
            @endif
            @if($item->odometer_km || !empty($item->inspection_report) || $item->mechanic_notes)
              <div style="margin-top:10px;padding:10px 12px;border-radius:8px;background:var(--surface-page);border:1px solid var(--border-crisp);">
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
                  <strong style="font-size:0.8rem;color:var(--ink-primary);">Catatan Inspeksi Mekanik</strong>
                  @if($item->odometer_km)
                    <span class="badge badge--gray tabular-nums">Odometer: {{ number_format($item->odometer_km, 0, ',', '.') }} km</span>
                  @endif
                </div>
                @if(!empty($item->inspection_report))
                  <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:6px;">
                    @foreach(\App\Support\InspectionReport::labels() as $key => $label)
                      @php
                        $st = $item->inspection_report[$key] ?? null;
                        $badgeColor = $st === 'ganti' ? 'red' : ($st === 'pantau' ? 'yellow' : 'green');
                        $stText = \App\Support\InspectionReport::STATUSES[$st] ?? null;
                      @endphp
                      @if($stText)
                        <span class="badge badge--{{ $badgeColor }}">{{ $label }}: {{ $stText }}</span>
                      @endif
                    @endforeach
                  </div>
                @endif
                @if($item->mechanic_notes)
                  <p style="margin:0;font-size:0.82rem;color:var(--ink-secondary);">{{ $item->mechanic_notes }}</p>
                @endif
              </div>
            @endif
          </div>

          <div style="text-align:right;display:flex;flex-direction:column;align-items:flex-end;gap:8px;">
            <strong class="tabular-nums" style="font-size:1.05rem;color:var(--accent);">Rp{{ number_format($item->cost, 0, ',', '.') }}</strong>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
              @if($item->next_service_date)
              <span class="badge badge--yellow tabular-nums">Servis lagi: {{ $item->next_service_date->format('d M Y') }}</span>
              @endif
              @if($item->booking_id)
              <a href="{{ route('bookings.invoice', $item->booking_id) }}" class="btn btn--outline btn--sm no-print">
                <i data-lucide="file-text" class="icon-sm"></i>
                <span>Invoice</span>
              </a>
              @endif
            </div>
          </div>
        </div>
      </article>
      @endforeach
    </div>

    <div class="pagination-wrap">
      {{ $histories->links() }}
    </div>
    @else
    <div class="empty-state">
      <div class="empty-state__icon"><i data-lucide="book-open" class="icon"></i></div>
      <h3>Belum ada riwayat servis selesai</h3>
      <p>Setelah booking servis Anda berstatus Selesai, catatan perawatan akan otomatis tersimpan di buku servis ini.</p>
      <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">Cari Bengkel</a>
    </div>
    @endif
  </div>
</div>
@endsection
