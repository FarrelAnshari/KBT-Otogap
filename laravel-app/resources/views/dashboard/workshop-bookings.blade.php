@extends('layouts.app')
@section('title', 'Kelola Booking')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Kelola Booking Pelanggan</h1>
        <p class="subtitle">Konfirmasi jadwal masuk, perbarui progres pengerjaan, dan tandai pembayaran lunas.</p>
      </div>
      <a href="{{ route('workshop.bookings.export') }}" class="btn btn--outline btn--sm">
        <i data-lucide="download" class="icon-sm"></i>
        <span>Export CSV</span>
      </a>
    </div>

    <form method="GET" action="{{ route('workshop.bookings') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px;">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode booking atau pelanggan..." class="finder-input" style="max-width:280px;height:38px;">
      <select name="status" class="finder-select" style="height:38px;" aria-label="Filter status booking">
        <option value="">Semua Status</option>
        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
        <option value="on_process" {{ request('status') === 'on_process' ? 'selected' : '' }}>Dikerjakan</option>
        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
      </select>
      <button type="submit" class="btn btn--charcoal btn--sm">Filter</button>
      @if(request()->filled('q') || request()->filled('status'))
        <a href="{{ route('workshop.bookings') }}" class="btn btn--outline btn--sm">Reset</a>
      @endif
    </form>

    @if($bookings->count())
    <div tabindex="0" role="region" aria-label="Daftar booking bengkel" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Kode &amp; Pelanggan</th><th>Jadwal</th><th>Layanan</th><th>Total &amp; Pembayaran</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach($bookings as $b)
          @php
            $tx = $b->transaction;
            $isPaid = $tx && $tx->status === 'paid';
          @endphp
          <tr>
            <td>
              <strong>{{ $b->user->name ?? '-' }}</strong>
              @if($b->booking_code)
              <div class="tabular-nums" style="font-family:var(--font-mono);font-size:0.78rem;color:var(--ink-muted);margin-top:2px;">{{ $b->booking_code }}</div>
              @endif
            </td>
            <td class="tabular-nums">{{ $b->booking_date->format('d M Y') }} · {{ $b->booking_time }}</td>
            <td>{{ $b->bookingDetails->pluck('service.name')->implode(', ') ?: '-' }}</td>
            <td>
              <div class="tabular-nums" style="font-weight:700;">Rp{{ number_format($b->total_price, 0, ',', '.') }}</div>
              <div style="font-size:0.78rem;color:var(--ink-secondary);margin-top:2px;">
                {{ $tx?->paymentMethod?->name ?? 'Cash' }} ·
                <span style="font-weight:700;color:{{ $isPaid ? 'var(--success)' : 'var(--warning)' }};">{{ $isPaid ? 'Lunas' : 'Belum Bayar' }}</span>
                @if($tx?->payment_proof_url)
                  · <a href="{{ $tx->payment_proof_url }}" target="_blank" rel="noopener" style="color:var(--accent);font-weight:600;text-decoration:underline;">Lihat Bukti Bayar</a>
                @endif
              </div>
            </td>
            <td><span class="badge badge--{{ $b->status_color }}">{{ $b->status_label }}</span></td>
            <td>
              <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                @if(in_array($b->status, ['pending', 'confirmed', 'on_process']))
                <form action="{{ route('workshop.bookings.status', $b->id) }}" method="POST" style="display:inline;">
                  @csrf @method('PUT')
                  <select name="status" aria-label="Ubah status booking" onchange="this.form.submit()" class="finder-select" style="height:34px;font-size:0.82rem;">
                    <option value="">Ubah status...</option>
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

                @if(!$isPaid && $b->status !== 'cancelled')
                <form action="{{ route('workshop.bookings.payment', $b->id) }}" method="POST" style="display:inline;">
                  @csrf @method('PUT')
                  <button type="submit" class="btn btn--success btn--sm">Tandai Lunas</button>
                </form>
                @endif

                <a href="{{ route('bookings.invoice', $b->id) }}" class="btn btn--outline btn--sm">Invoice</a>

                @if(in_array($b->status, ['on_process', 'completed']))
                  @php
                    $hist = $b->serviceHistory;
                    $curReport = $hist?->inspection_report ?? [];
                  @endphp
                  <details style="width:100%;margin-top:4px;">
                    <summary class="btn btn--outline btn--sm" style="list-style:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                      <i data-lucide="clipboard-check" class="icon-sm"></i>
                      <span>{{ $hist?->inspection_report ? 'Edit Inspeksi' : 'Isi Inspeksi' }}</span>
                    </summary>
                    <form action="{{ route('workshop.bookings.inspection', $b->id) }}" method="POST" class="auth-form" style="margin-top:8px;padding:12px;border:1px solid var(--border-crisp);border-radius:var(--radius-sm);background:var(--surface-page);min-width:260px;">
                      @csrf @method('PUT')
                      <div class="form-group" style="margin-bottom:8px;">
                        <label style="font-size:0.78rem;">Odometer (km)</label>
                        <input type="number" name="odometer_km" min="0" value="{{ $hist?->odometer_km }}" placeholder="Contoh: 24500">
                      </div>
                      @foreach(\App\Support\InspectionReport::labels() as $key => $label)
                        <div class="form-group" style="margin-bottom:6px;">
                          <label style="font-size:0.76rem;">{{ $label }}</label>
                          <select name="inspection[{{ $key }}]" style="padding:6px 8px;font-size:0.8rem;">
                            @foreach(\App\Support\InspectionReport::STATUSES as $stKey => $stLabel)
                              <option value="{{ $stKey }}" {{ ($curReport[$key] ?? 'baik') === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                            @endforeach
                          </select>
                        </div>
                      @endforeach
                      <div class="form-group" style="margin-bottom:8px;">
                        <label style="font-size:0.78rem;">Catatan Mekanik</label>
                        <textarea name="mechanic_notes" rows="2" placeholder="Saran penggantian komponen berikutnya...">{{ $hist?->mechanic_notes }}</textarea>
                      </div>
                      <button type="submit" class="btn btn--primary btn--sm btn--full">Simpan Inspeksi</button>
                    </form>
                  </details>
                @endif
              </div>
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
