@extends('layouts.app')
@section('title', 'Kelola Bengkel')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Kelola Mitra Bengkel</h1>
        <p class="subtitle">Verifikasi mitra dan pantau kelengkapan titik peta seluruh bengkel.</p>
      </div>
    </div>

    <form method="GET" action="{{ route('admin.workshops') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px;">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama bengkel atau kota..." class="finder-input" style="max-width:280px;height:38px;">
      <select name="verified" class="finder-select" style="height:38px;" aria-label="Filter verifikasi">
        <option value="">Semua Status</option>
        <option value="1" {{ request('verified') === '1' ? 'selected' : '' }}>Terverifikasi</option>
        <option value="0" {{ request('verified') === '0' ? 'selected' : '' }}>Belum Terverifikasi</option>
      </select>
      <button type="submit" class="btn btn--charcoal btn--sm">Filter</button>
      @if(request()->filled('q') || request()->filled('verified'))
        <a href="{{ route('admin.workshops') }}" class="btn btn--outline btn--sm">Reset</a>
      @endif
    </form>

    <div tabindex="0" role="region" aria-label="Daftar bengkel terdaftar" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Nama Bengkel</th><th>Pemilik</th><th>Kota</th><th>Koordinat Peta</th><th>Verifikasi</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach($workshops as $w)
          <tr>
            <td><strong>{{ $w->name }}</strong></td>
            <td>{{ $w->user->name ?? '-' }}</td>
            <td>{{ $w->city->name ?? '-' }}</td>
            <td>
              @if($w->latitude && $w->longitude)
              <span class="badge badge--blue tabular-nums">{{ number_format($w->latitude, 4) }}, {{ number_format($w->longitude, 4) }}</span>
              @else
              <span class="badge badge--gray">Belum Diatur</span>
              @endif
            </td>
            <td><span class="badge badge--{{ $w->is_verified ? 'green' : 'yellow' }}">{{ $w->is_verified ? 'Terverifikasi' : 'Belum' }}</span></td>
            <td>
              <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                <form action="{{ route('admin.workshops.verify', $w->id) }}" method="POST" style="display:inline;">
                  @csrf @method('PUT')
                  <button type="submit" class="btn {{ $w->is_verified ? 'btn--danger-soft' : 'btn--success' }} btn--sm">
                    {{ $w->is_verified ? 'Cabut Verifikasi' : 'Verifikasi' }}
                  </button>
                </form>
                <form action="{{ route('admin.workshops.syncPhoto', $w->id) }}" method="POST" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn btn--outline btn--sm" title="Ambil foto resmi via Google Places API">Sync Foto Google</button>
                </form>
                <a href="{{ $w->google_maps_search_url }}" target="_blank" rel="noopener" class="btn btn--outline btn--sm">Maps</a>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="pagination-wrap">
      {{ $workshops->links() }}
    </div>
  </div>
</div>
@endsection
