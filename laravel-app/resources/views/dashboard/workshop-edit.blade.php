@extends('layouts.app')
@section('title', 'Edit Bengkel')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <h1>Edit Bengkel</h1>
    <p class="subtitle">Perbarui informasi bengkel Anda.</p>
    @if(session('success'))<div class="alert alert--success"><p>{{ session('success') }}</p></div>@endif
    <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px;max-width:600px;">
      @if($errors->any())<div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
      <form method="POST" action="{{ route('workshop.update') }}" class="auth-form">
        @csrf @method('PUT')
        <div class="form-group"><label>Nama Bengkel</label><input type="text" name="name" value="{{ $workshop->name }}" required></div>
        <div class="form-group"><label>Deskripsi</label><textarea name="description">{{ $workshop->description }}</textarea></div>
        <div class="form-group"><label>Alamat</label><input type="text" name="address" value="{{ $workshop->address }}" required></div>
        <div class="form-group"><label>Telepon</label><input type="text" name="phone" value="{{ $workshop->phone }}"></div>
        
        <div style="margin-top:24px;padding-top:24px;border-top:2px solid var(--line);">
          <h3 style="margin-bottom:16px;font-size:1.1rem;">🕒 Jam Operasional</h3>
          <p style="font-size:0.85rem;color:var(--muted);margin-bottom:16px;">Atur jam buka dan tutup bengkel Anda. Format: HH:MM - HH:MM atau ketik "Tutup" untuk hari libur.</p>
          
          @php
          $days = ['monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu'];
          $openingHours = $workshop->opening_hours ?? [];
          @endphp
          
          @foreach($days as $key => $label)
          <div class="form-group">
            <label>{{ $label }}</label>
            <input type="text" 
                   name="opening_hours[{{ $key }}]" 
                   value="{{ $openingHours[$key] ?? '08:00 - 17:00' }}" 
                   placeholder="08:00 - 17:00 atau Tutup"
                   style="font-family:monospace;">
          </div>
          @endforeach
        </div>
        
        <button type="submit" class="btn btn--primary btn--full" style="margin-top:24px;">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>
@endsection
