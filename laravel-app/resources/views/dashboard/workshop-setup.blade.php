@extends('layouts.app')
@section('title', 'Setup Bengkel')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <h1>Setup Bengkel Anda</h1>
    <p class="subtitle">Lengkapi informasi bengkel untuk mulai menerima booking.</p>

    <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:32px;max-width:600px;">
      @if($errors->any())
      <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
      @endif
      <form method="POST" action="{{ route('workshop.setup') }}" class="auth-form">
        @csrf
        <div class="form-group"><label>Nama Bengkel</label><input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: AHASS Sengkaling"></div>
        <div class="form-group"><label>Deskripsi</label><textarea name="description" placeholder="Deskripsi singkat bengkel Anda">{{ old('description') }}</textarea></div>
        <div class="form-group"><label>Alamat Lengkap</label><input type="text" name="address" value="{{ old('address') }}" required placeholder="Jl. Contoh No. 1"></div>
        <div class="form-group"><label>Kota</label>
          <select name="city_id" required>
            <option value="">-- Pilih Kota --</option>
            @foreach(\App\Models\City::all() as $city)
            <option value="{{ $city->id }}">{{ $city->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group"><label>Telepon</label><input type="text" name="phone" placeholder="08xxx"></div>
        <button type="submit" class="btn btn--primary btn--full">Buat Bengkel</button>
      </form>
    </div>
  </div>
</div>
@endsection