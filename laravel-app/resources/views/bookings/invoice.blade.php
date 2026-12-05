@extends('layouts.app')
@section('title', 'Invoice ' . ($booking->booking_code ?? '#' . $booking->id))

@php
$tx = $booking->transaction;
$isPaid = $tx && $tx->status === 'paid';
$backUrl = match(auth()->user()->role) {
    'admin' => route('admin.bookings'),
    'bengkel' => route('workshop.bookings'),
    default => route('customer.bookings'),
};
@endphp

@section('content')
<section class="container section" style="padding-top:28px;">
  <div class="no-print" style="max-width:780px;margin:0 auto 18px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
    <a href="{{ $backUrl }}" class="btn btn--outline btn--sm">
      <i data-lucide="arrow-left" class="icon-sm"></i>
      <span>Kembali ke Daftar Booking</span>
    </a>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      @if($booking->workshop && $booking->workshop->latitude && $booking->workshop->longitude)
      <a href="https://www.google.com/maps/dir/?api=1&destination={{ $booking->workshop->latitude }},{{ $booking->workshop->longitude }}" target="_blank" rel="noopener" class="btn btn--outline btn--sm">
        <i data-lucide="navigation-2" class="icon-sm"></i>
        <span>Rute Google Maps</span>
      </a>
      @endif
      @if($booking->workshop && $booking->workshop->phone)
      @php
        $waDigits = preg_replace('/[^0-9]/', '', (string) $booking->workshop->phone);
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }
        $invCode = $booking->booking_code ?? ('OTG-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT));
        $waText = rawurlencode("Halo {$booking->workshop->name}, saya ingin konfirmasi booking OtoGap kode {$invCode} untuk tanggal {$booking->booking_date->format('d M Y')} pukul {$booking->booking_time}.");
      @endphp
      <a href="https://wa.me/{{ $waDigits }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn--outline btn--sm">
        <i data-lucide="message-circle" class="icon-sm"></i>
        <span>Konfirmasi WA</span>
      </a>
      @endif
      <a href="{{ route('bookings.calendar', $booking->id) }}" class="btn btn--outline btn--sm">
        <i data-lucide="calendar-plus" class="icon-sm"></i>
        <span>Simpan ke Kalender (.ics)</span>
      </a>
      <button type="button" class="btn btn--primary btn--sm" onclick="window.print()">
        <i data-lucide="printer" class="icon-sm"></i>
        <span>Cetak / Simpan PDF</span>
      </button>
    </div>
  </div>

  <article class="invoice-sheet">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;padding-bottom:20px;border-bottom:1px solid var(--border-crisp);margin-bottom:22px;">
      <div>
        <div style="margin-bottom:10px;">
          @include('components.brand-logo', ['size' => 'md'])
        </div>
        <div style="font-size:0.84rem;color:var(--ink-secondary);">Bukti Pemesanan &amp; Tagihan Digital</div>
      </div>
      <div style="text-align:right;">
        <div class="tabular-nums" style="font-family:var(--font-mono);font-weight:700;font-size:1.05rem;color:var(--ink-primary);">
          {{ $booking->booking_code ?? ('OTG-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT)) }}
        </div>
        <div style="display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap;margin-top:8px;">
          <span class="badge badge--{{ $booking->status_color }}">{{ $booking->status_label }}</span>
          <span class="badge badge--{{ $isPaid ? 'green' : 'yellow' }}">{{ $isPaid ? 'Lunas' : 'Belum Bayar' }}</span>
        </div>
      </div>
    </div>

    <div class="info-grid" style="margin-bottom:24px;">
      <div class="info-tile">
        <div class="info-tile__label">Bengkel Tujuan</div>
        <div class="info-tile__val" style="margin-bottom:4px;">{{ $booking->workshop->name ?? '-' }}</div>
        <div style="font-size:0.84rem;color:var(--ink-secondary);">
          {{ $booking->workshop->address ?? '' }}@if($booking->workshop?->location), {{ $booking->workshop->location }}@endif
          @if($booking->workshop?->phone)<br>Telp: {{ $booking->workshop->phone }}@endif
        </div>
      </div>

      <div class="info-tile">
        <div class="info-tile__label">Pelanggan &amp; Kendaraan</div>
        <div class="info-tile__val" style="margin-bottom:4px;">{{ $booking->user->name ?? '-' }}</div>
        <div style="font-size:0.84rem;color:var(--ink-secondary);">
          @if($booking->vehicle)
            {{ $booking->vehicle->brand }} {{ $booking->vehicle->type }} ({{ $booking->vehicle->year }}) · {{ $booking->vehicle->license_plate }}
          @else
            Kendaraan belum ditautkan
          @endif
          <br>
          <span class="tabular-nums">Jadwal: {{ $booking->booking_date->format('d M Y') }} pukul {{ $booking->booking_time }}</span>
        </div>
      </div>
    </div>

    <h2 style="font-size:1.02rem;margin-bottom:10px;">Rincian Layanan</h2>
    <div tabindex="0" role="region" aria-label="Rincian layanan invoice" class="table-wrapper" style="margin-bottom:20px;">
      <table style="min-width:100%;">
        <thead>
          <tr><th>Layanan</th><th style="text-align:right;">Biaya</th></tr>
        </thead>
        <tbody>
          @forelse($booking->bookingDetails as $detail)
          <tr>
            <td><strong>{{ $detail->service->name ?? 'Layanan Servis' }}</strong></td>
            <td class="tabular-nums" style="text-align:right;font-weight:600;">Rp{{ number_format($detail->price, 0, ',', '.') }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="2" style="color:var(--ink-muted);">Tidak ada rincian layanan.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;padding-top:16px;border-top:1px solid var(--border-crisp);">
      <div style="font-size:0.86rem;color:var(--ink-secondary);max-width:340px;">
        <div><strong>Metode Pembayaran:</strong> {{ $tx?->paymentMethod?->name ?? 'Bayar di Bengkel' }}</div>
        @if($tx?->paid_at)
        <div class="tabular-nums" style="margin-top:4px;"><strong>Dibayar pada:</strong> {{ $tx->paid_at->format('d M Y H:i') }}</div>
        @endif
        @if($booking->notes)
        <div style="margin-top:6px;"><strong>Catatan:</strong> {{ $booking->notes }}</div>
        @endif
      </div>

      <div style="min-width:240px;margin-left:auto;display:flex;flex-direction:column;gap:6px;">
        <div style="display:flex;justify-content:space-between;font-size:0.88rem;color:var(--ink-secondary);">
          <span>Subtotal</span>
          <span class="tabular-nums">Rp{{ number_format($booking->subtotal, 0, ',', '.') }}</span>
        </div>
        @if($booking->discount_amount > 0)
        <div style="display:flex;justify-content:space-between;font-size:0.88rem;color:var(--success);font-weight:600;">
          <span>Diskon ({{ $booking->promo_code }})</span>
          <span class="tabular-nums">-Rp{{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
        </div>
        @endif
        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:8px;border-top:1px solid var(--border-crisp);">
          <span style="font-weight:700;">Total Tagihan</span>
          <strong class="tabular-nums" style="font-size:1.25rem;color:var(--accent);">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</strong>
        </div>
      </div>
    </div>

    @if($tx?->payment_proof_url)
      <div class="no-print" style="margin-top:20px;padding-top:18px;border-top:1px solid var(--border-crisp);display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;">
        <div>
          <strong style="font-size:0.94rem;">Bukti Pembayaran Terunggah</strong>
          <p class="tabular-nums" style="font-size:0.82rem;color:var(--ink-secondary);margin-top:2px;">
            Diunggah pada {{ $tx->proof_uploaded_at?->format('d M Y H:i') ?? '-' }}
          </p>
        </div>
        <a href="{{ $tx->payment_proof_url }}" target="_blank" rel="noopener" class="btn btn--outline btn--sm">
          <i data-lucide="image" class="icon-sm"></i>
          <span>Lihat Bukti Pembayaran</span>
        </a>
      </div>
    @endif

    @if(!$isPaid && $booking->status !== 'cancelled' && (int) $booking->user_id === (int) auth()->id())
      <div class="no-print" style="margin-top:20px;padding:16px;border-radius:var(--radius-sm);background:var(--surface-page);border:1px solid var(--border-crisp);">
        <strong style="font-size:0.94rem;display:block;margin-bottom:6px;">{{ $tx?->payment_proof_url ? 'Perbarui Bukti Pembayaran (Transfer / QRIS)' : 'Unggah Bukti Pembayaran (Transfer / QRIS)' }}</strong>
        <form action="{{ route('bookings.paymentProof', $booking->id) }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
          @csrf
          <input type="file" name="payment_proof" accept="image/*" required style="flex:1;min-width:200px;">
          <button type="submit" class="btn btn--primary btn--sm">Unggah Bukti</button>
        </form>
      </div>
    @endif
  </article>

  @php
    $bookingMessages = \Illuminate\Support\Facades\Schema::hasTable('booking_messages')
        ? $booking->messages()->with('user')->get()
        : collect();
  @endphp

  <div id="booking-messages" class="card no-print" style="max-width:780px;margin:20px auto 0;padding:24px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:8px;">
        <i data-lucide="messages-square" class="icon-sm" style="color:var(--accent);"></i>
        <h2 style="font-size:1.05rem;margin:0;">Diskusi &amp; Tanya Mekanik</h2>
      </div>
      <span class="badge badge--gray tabular-nums">{{ $bookingMessages->count() }} pesan</span>
    </div>

    @if($errors->has('body'))
      <div class="alert alert--error" style="margin-bottom:12px;">
        <p>{{ $errors->first('body') }}</p>
      </div>
    @endif

    @if($bookingMessages->count())
      <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px;">
        @foreach($bookingMessages as $msg)
          <div style="padding:12px 14px;border-radius:10px;background:var(--surface-page);border:1px solid var(--border-crisp);">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px;">
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <strong style="font-size:0.9rem;">{{ $msg->user?->name ?? 'Pengguna' }}</strong>
                <span class="badge badge--{{ $msg->role_badge_color }}" style="font-size:0.7rem;">{{ $msg->role_label }}</span>
              </div>
              <span class="tabular-nums" style="font-size:0.78rem;color:var(--ink-muted);">{{ $msg->created_at?->format('d M Y H:i') }}</span>
            </div>
            <p style="margin:0;font-size:0.9rem;color:var(--ink-primary);white-space:pre-line;">{{ $msg->body }}</p>
          </div>
        @endforeach
      </div>
    @else
      <p style="font-size:0.86rem;color:var(--ink-muted);margin-bottom:16px;">Belum ada pesan diskusi. Gunakan formulir di bawah untuk menanyakan estimasi sparepart, keluhan tambahan, atau progres pengerjaan.</p>
    @endif

    <form method="POST" action="{{ route('bookings.messages.store', $booking->id) }}" class="auth-form">
      @csrf
      <div class="form-group">
        <label for="bookingMessageBody">Kirim Pesan</label>
        <textarea id="bookingMessageBody" name="body" rows="2" maxlength="1000" required placeholder="Tulis pertanyaan atau update pengerjaan servis...">{{ old('body') }}</textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;">
        <button type="submit" class="btn btn--primary btn--sm">
          <i data-lucide="send" class="icon-sm"></i>
          <span>Kirim Pesan</span>
        </button>
      </div>
    </form>
  </div>
</section>
@endsection
