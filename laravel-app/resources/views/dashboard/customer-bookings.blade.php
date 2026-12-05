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
            <button type="button" class="btn btn--outline btn--sm" onclick="openRescheduleDialog({{ $b->id }}, {{ \Illuminate\Support\Js::from($b->booking_code ?? ('#' . $b->id)) }}, {{ \Illuminate\Support\Js::from($b->booking_date->format('Y-m-d')) }}, {{ \Illuminate\Support\Js::from(substr($b->booking_time, 0, 5)) }})">
              <i data-lucide="calendar-clock" class="icon-sm"></i>
              <span>Ubah Jadwal</span>
            </button>
            <form action="{{ route('customer.bookings.cancel', $b->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
              @csrf @method('PUT')
              <button type="submit" class="btn btn--danger-soft btn--sm">Batalkan</button>
            </form>
            @endif
            @if($b->status === 'completed' && $b->workshop)
            <a href="{{ route('bookings.create', ['workshop_id' => $b->workshop_id, 'vehicle_id' => $b->vehicle_id]) }}" class="btn btn--outline btn--sm">
              <i data-lucide="rotate-ccw" class="icon-sm"></i>
              <span>Pesan Ulang</span>
            </a>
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

<dialog id="rescheduleDialog" class="app-dialog" aria-labelledby="rescheduleDialogTitle">
  <div class="app-dialog__panel" style="max-width:440px;">
    <div class="app-dialog__head">
      <h3 id="rescheduleDialogTitle" style="margin:0;font-size:1.1rem;">Ubah Jadwal Booking <span id="rescheduleCode"></span></h3>
      <button type="button" class="app-drawer__close" onclick="closeRescheduleDialog()" aria-label="Tutup dialog">
        <i data-lucide="x" class="icon"></i>
      </button>
    </div>
    <form id="rescheduleForm" method="POST" class="auth-form" style="padding:18px 20px;">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label for="rescheduleDate">Tanggal Baru *</label>
        <input type="date" id="rescheduleDate" name="booking_date" min="{{ date('Y-m-d') }}" required>
      </div>
      <div class="form-group">
        <label for="rescheduleTime">Jam Kedatangan *</label>
        <select id="rescheduleTime" name="booking_time" required>
          @foreach(['08:00','09:00','10:00','11:00','13:00','14:00','15:00','16:00'] as $slot)
            <option value="{{ $slot }}">{{ $slot }}</option>
          @endforeach
        </select>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
        <button type="button" class="btn btn--outline btn--sm" onclick="closeRescheduleDialog()">Batal</button>
        <button type="submit" class="btn btn--primary btn--sm">Simpan Jadwal Baru</button>
      </div>
    </form>
  </div>
</dialog>
@endsection

@section('scripts')
<script>
function openRescheduleDialog(id, code, dateVal, timeVal) {
  var dlg = document.getElementById('rescheduleDialog');
  var form = document.getElementById('rescheduleForm');
  var codeSpan = document.getElementById('rescheduleCode');
  var dateInput = document.getElementById('rescheduleDate');
  var timeSelect = document.getElementById('rescheduleTime');
  if (!dlg || !form) return;

  form.action = "{{ url('/customer/bookings') }}/" + id + "/reschedule";
  if (codeSpan) codeSpan.textContent = code || '';
  if (dateInput && dateVal) dateInput.value = dateVal;
  if (timeSelect && timeVal) timeSelect.value = timeVal;

  if (typeof dlg.showModal === 'function') {
    dlg.showModal();
  } else {
    dlg.setAttribute('open', 'open');
  }
}

function closeRescheduleDialog() {
  var dlg = document.getElementById('rescheduleDialog');
  if (!dlg) return;
  if (typeof dlg.close === 'function' && dlg.open) {
    dlg.close();
  } else {
    dlg.removeAttribute('open');
  }
}
</script>
@endsection
