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
              <form action="{{ route('admin.workshops.verify', $w->id) }}" method="POST" style="display:inline;">
                @csrf @method('PUT')
                <button type="submit" class="btn {{ $w->is_verified ? 'btn--danger-soft' : 'btn--success' }} btn--sm">
                  {{ $w->is_verified ? 'Cabut Verifikasi' : 'Verifikasi' }}
                </button>
              </form>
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
