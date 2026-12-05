@extends('layouts.app')
@section('title', 'Kelola Promo')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Kelola Kode Promo</h1>
        <p class="subtitle">Atur kode diskon, batas maksimum potongan, kuota penggunaan, dan status aktif promo.</p>
      </div>
    </div>

    <div tabindex="0" role="region" aria-label="Daftar promo" class="table-wrapper" style="margin-bottom:28px;">
      <table>
        <thead>
          <tr>
            <th>Kode</th>
            <th>Judul</th>
            <th>Nilai Diskon</th>
            <th>Min. Transaksi</th>
            <th>Pemakaian</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($promos as $promo)
            <tr>
              <td><strong class="tabular-nums" style="font-family:var(--font-mono);">{{ $promo->code }}</strong></td>
              <td>
                {{ $promo->title }}
                @if($promo->first_booking_only)
                  <span class="badge badge--gray" style="margin-left:4px;">Pengguna Baru</span>
                @endif
              </td>
              <td class="tabular-nums">
                @if($promo->discount_type === 'percent')
                  {{ $promo->discount_value }}%
                  @if($promo->max_discount)
                    <span class="text-xs text-muted">(maks. Rp{{ number_format($promo->max_discount, 0, ',', '.') }})</span>
                  @endif
                @else
                  Rp{{ number_format($promo->discount_value, 0, ',', '.') }}
                @endif
              </td>
              <td class="tabular-nums">Rp{{ number_format($promo->min_subtotal, 0, ',', '.') }}</td>
              <td class="tabular-nums">{{ $promo->used_count }}{{ $promo->usage_limit ? ' / ' . $promo->usage_limit : '' }}</td>
              <td>
                <span class="badge badge--{{ $promo->is_active ? 'green' : 'gray' }}">{{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}</span>
              </td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                  <form action="{{ route('admin.promos.toggle', $promo->id) }}" method="POST" style="display:inline;">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn--outline btn--sm">{{ $promo->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                  </form>
                  <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kode promo {{ $promo->code }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn--danger-soft btn--sm">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada kode promo tersimpan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card" style="max-width:640px;">
      <h2 style="font-size:1.1rem;margin-bottom:14px;">Buat Kode Promo Baru</h2>
      @if($errors->any())<div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
      <form method="POST" action="{{ route('admin.promos.store') }}" class="auth-form">
        @csrf
        <div class="form-grid-2">
          <div class="form-group">
            <label>Kode Promo *</label>
            <input type="text" name="code" required maxlength="40" value="{{ old('code') }}" placeholder="Contoh: MERDEKA25" style="text-transform:uppercase;">
          </div>
          <div class="form-group">
            <label>Judul Promo *</label>
            <input type="text" name="title" required maxlength="120" value="{{ old('title') }}" placeholder="Diskon Akhir Pekan">
          </div>
        </div>
        <div class="form-grid-2">
          <div class="form-group">
            <label>Tipe Diskon *</label>
            <select name="discount_type" required>
              <option value="percent" {{ old('discount_type') === 'percent' ? 'selected' : '' }}>Persentase (%)</option>
              <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
            </select>
          </div>
          <div class="form-group">
            <label>Nilai Diskon *</label>
            <input type="number" name="discount_value" required min="1" value="{{ old('discount_value') }}" placeholder="20 atau 50000">
          </div>
        </div>
        <div class="form-grid-2">
          <div class="form-group">
            <label>Maks. Potongan (Rp, opsional untuk %)</label>
            <input type="number" name="max_discount" min="1" value="{{ old('max_discount') }}" placeholder="100000">
          </div>
          <div class="form-group">
            <label>Minimal Transaksi (Rp)</label>
            <input type="number" name="min_subtotal" min="0" value="{{ old('min_subtotal', 0) }}" placeholder="0">
          </div>
        </div>
        <div class="form-grid-2">
          <div class="form-group">
            <label>Batas Kuota Pemakaian (opsional)</label>
            <input type="number" name="usage_limit" min="1" value="{{ old('usage_limit') }}" placeholder="Tanpa batas">
          </div>
          <div class="form-group">
            <label>Tanggal Kedaluwarsa (opsional)</label>
            <input type="date" name="expires_at" value="{{ old('expires_at') }}">
          </div>
        </div>
        <label class="checkbox-label" style="margin-bottom:12px;">
          <input type="checkbox" name="first_booking_only" value="1" {{ old('first_booking_only') ? 'checked' : '' }}>
          <span>Hanya berlaku untuk booking pertama pelanggan</span>
        </label>
        <button type="submit" class="btn btn--primary btn--full">Simpan Kode Promo</button>
      </form>
    </div>
  </div>
</div>
@endsection
