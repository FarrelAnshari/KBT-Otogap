@extends('layouts.app')
@section('title', 'Bandingkan Bengkel')

@section('content')
<section class="page-head">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span>/</span>
      <a href="{{ route('workshops.index') }}">Cari Bengkel</a>
      <span>/</span>
      <span>Bandingkan Bengkel</span>
    </nav>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:8px;">
      <div>
        <h1>Perbandingan Bengkel</h1>
        <p class="subtitle">Bandingkan hingga 3 bengkel secara berdampingan untuk memilih estimasi biaya, rating, dan layanan terbaik.</p>
      </div>
      <a href="{{ route('workshops.index') }}" class="btn btn--outline btn--sm">
        <i data-lucide="arrow-left" class="icon-sm"></i>
        <span>Pilih Bengkel Lain</span>
      </a>
    </div>
  </div>
</section>

<section class="section" style="padding-top:24px;">
  <div class="container">
    @if($workshops->count() > 0)
      <div class="compare-table-wrap">
        <table class="compare-table">
          <thead>
            <tr>
              <th style="width:190px;">Kriteria</th>
              @foreach($workshops as $w)
                @php
                  $remainingIds = $workshops->pluck('id')->reject(fn ($id) => $id === $w->id)->implode(',');
                @endphp
                <th>
                  <div class="compare-col-head">
                    <img src="{{ $w->image_url }}" alt="{{ $w->name }}" class="compare-col-head__img" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1625047509248-ec889cbff17f?q=80&w=800&auto=format&fit=crop';">
                    <div class="compare-col-head__meta">
                      <a href="{{ route('workshops.show', $w->slug) }}" class="compare-col-head__title">{{ $w->name }}</a>
                      <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:6px;">
                        @if($w->is_verified)
                          <span class="pill pill--verified"><i data-lucide="badge-check" class="icon-sm"></i> Terverifikasi</span>
                        @endif
                        <span class="pill {{ $w->isOpenNow() ? 'pill--open' : 'pill--closed' }}">
                          {{ $w->isOpenNow() ? 'Buka' : 'Tutup' }}
                        </span>
                      </div>
                    </div>
                    <a href="{{ $remainingIds ? route('workshops.compare', ['ids' => $remainingIds]) : route('workshops.compare') }}" class="compare-remove-link" title="Hapus dari perbandingan">
                      <i data-lucide="x" class="icon-sm"></i>
                    </a>
                  </div>
                </th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            <tr>
              <th>Rating &amp; Ulasan</th>
              @foreach($workshops as $w)
                <td class="tabular-nums">
                  <strong style="font-size:1.05rem;color:var(--text);">
                    <i data-lucide="star" class="icon-sm" style="color:#F59E0B;vertical-align:-2px;"></i>
                    {{ number_format($w->avg_rating, 1) }}
                  </strong>
                  <span class="text-muted">({{ $w->reviews_count }} ulasan)</span>
                </td>
              @endforeach
            </tr>
            <tr>
              <th>Estimasi Harga</th>
              @foreach($workshops as $w)
                @php
                  $minP = $w->services->min('price') ?? $w->min_price;
                  $maxP = $w->services->max('price');
                @endphp
                <td class="tabular-nums">
                  @if($minP)
                    <strong>Rp{{ number_format($minP, 0, ',', '.') }}</strong>
                    @if($maxP && $maxP > $minP)
                      <span class="text-muted"> – Rp{{ number_format($maxP, 0, ',', '.') }}</span>
                    @endif
                  @else
                    <span class="text-muted">Belum ada tarif</span>
                  @endif
                </td>
              @endforeach
            </tr>
            <tr>
              <th>Lokasi</th>
              @foreach($workshops as $w)
                <td>
                  <div style="font-weight:600;color:var(--text);">{{ $w->city->name ?? $w->location ?? '-' }}</div>
                  <div style="font-size:0.84rem;color:var(--text-secondary);margin-top:2px;">{{ $w->address }}</div>
                </td>
              @endforeach
            </tr>
            <tr>
              <th>Jam Operasional</th>
              @foreach($workshops as $w)
                <td class="tabular-nums">{{ $w->open_hours ?: '08:00 - 17:00' }}</td>
              @endforeach
            </tr>
            <tr>
              <th>Cakupan Kendaraan</th>
              @foreach($workshops as $w)
                @php
                  $types = $w->services->pluck('vehicle_type')->unique()->filter()->values();
                @endphp
                <td>
                  @if($types->contains('semua') || ($types->contains('mobil') && $types->contains('motor')))
                    <span class="badge badge--neutral">Mobil &amp; Motor</span>
                  @elseif($types->contains('mobil'))
                    <span class="badge badge--neutral">Mobil</span>
                  @elseif($types->contains('motor'))
                    <span class="badge badge--neutral">Motor</span>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
              @endforeach
            </tr>
            <tr>
              <th>Kategori Layanan ({{ $workshops->max(fn($x) => $x->services->count()) }} maks)</th>
              @foreach($workshops as $w)
                <td>
                  @php
                    $catNames = $w->services->pluck('serviceCategory.name')->filter()->unique()->take(5);
                  @endphp
                  @if($catNames->isNotEmpty())
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                      @foreach($catNames as $cn)
                        <span class="badge badge--neutral">{{ $cn }}</span>
                      @endforeach
                    </div>
                  @else
                    <span class="text-muted">{{ $w->services->count() }} layanan</span>
                  @endif
                </td>
              @endforeach
            </tr>
            <tr>
              <th>Aksi Cepat</th>
              @foreach($workshops as $w)
                <td>
                  <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <a href="{{ route('workshops.show', $w->slug) }}" class="btn btn--outline btn--sm">Detail</a>
                    <a href="{{ auth()->check() ? route('bookings.create', ['workshop_id' => $w->id]) : route('login') }}" class="btn btn--primary btn--sm">Booking</a>
                  </div>
                </td>
              @endforeach
            </tr>
          </tbody>
        </table>
      </div>
    @else
      <div class="panel empty-state">
        <div class="empty-state__icon"><i data-lucide="git-compare" class="icon-lg"></i></div>
        <h3>Belum Ada Bengkel yang Dipilih</h3>
        <p>Klik tombol "Bandingkan" pada kartu bengkel di halaman pencarian untuk membandingkan hingga 3 bengkel sekaligus.</p>
        <a href="{{ route('workshops.index') }}" class="btn btn--primary btn--sm">Cari Bengkel Sekarang</a>
      </div>
    @endif
  </div>
</section>
@endsection
