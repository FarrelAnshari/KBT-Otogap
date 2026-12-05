@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="dashboard">
  @if(auth()->user()->role === 'admin')
    @include('layouts.sidebar-admin')
  @elseif(auth()->user()->role === 'bengkel')
    @include('layouts.sidebar-workshop')
  @else
    @include('layouts.sidebar-customer')
  @endif
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Profil Saya</h1>
        <p class="subtitle">Kelola data akun dan keamanan password Anda.</p>
      </div>
    </div>

    @if($errors->any())
    <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
    @endif

    <div class="cards-grid-2" style="max-width:920px;">
      <div class="card">
        <h2 style="font-size:1.1rem;margin-bottom:16px;">Informasi Akun</h2>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="auth-form">
          @csrf @method('PUT')
          <div class="profile-avatar-box">
            <div class="profile-avatar-preview">
              <img
                id="profileAvatarImg"
                src="{{ $user->hasCustomAvatar() ? $user->avatar_url : '' }}"
                alt="{{ $user->name }}"
                class="profile-avatar-img"
                @if(!$user->hasCustomAvatar()) hidden @endif
              >
              <span
                id="profileAvatarInitial"
                class="profile-avatar-fallback"
                @if($user->hasCustomAvatar()) hidden @endif
              >{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            </div>
            <div class="profile-avatar-controls">
              <label for="avatarInput">Foto Profil</label>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <input id="avatarInput" type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
                @if($user->hasCustomAvatar())
                  <button type="submit" form="deleteAvatarForm" class="btn btn--outline btn--sm" onclick="return confirm('Hapus foto profil saat ini?')">Hapus Foto</button>
                @endif
              </div>
              <p class="profile-avatar-hint">JPG, PNG, atau WebP · Maks. 2 MB</p>
            </div>
          </div>

          <div class="form-group"><label for="profileName">Nama Lengkap</label><input id="profileName" type="text" name="name" value="{{ old('name', $user->name) }}" required></div>
          <div class="form-group"><label for="profileEmail">Email</label><input id="profileEmail" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
          <div class="form-group"><label for="profilePhone">Nomor Telepon</label><input id="profilePhone" type="text" name="phone" value="{{ old('phone', $user->phone) }}"></div>
          <div class="form-group"><label for="profileAddress">Alamat</label><textarea id="profileAddress" name="address">{{ old('address', $user->address) }}</textarea></div>
          <button type="submit" class="btn btn--primary btn--full">Simpan Perubahan</button>
        </form>
        @if($user->hasCustomAvatar())
          <form id="deleteAvatarForm" method="POST" action="{{ route('profile.avatar.destroy') }}" style="display:none;">
            @csrf
            @method('DELETE')
          </form>
        @endif
      </div>

      <div class="card">
        <h2 style="font-size:1.1rem;margin-bottom:16px;">Ganti Password</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="auth-form">
          @csrf @method('PUT')
          <div class="form-group"><label>Password Lama</label><input type="password" name="current_password" required></div>
          <div class="form-group"><label>Password Baru</label><input type="password" name="password" required></div>
          <div class="form-group"><label>Konfirmasi Password Baru</label><input type="password" name="password_confirmation" required></div>
          <button type="submit" class="btn btn--charcoal btn--full">Perbarui Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
(function() {
  var input = document.getElementById('avatarInput');
  var img = document.getElementById('profileAvatarImg');
  var fallback = document.getElementById('profileAvatarInitial');
  if (!input || !img || !fallback) return;

  input.addEventListener('change', function() {
    var file = input.files && input.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
      if (window.showOtogapToast) {
        window.showOtogapToast('Ukuran foto profil maksimal 2 MB.', 'error');
      }
      input.value = '';
      return;
    }

    var objectUrl = URL.createObjectURL(file);
    img.src = objectUrl;
    img.hidden = false;
    fallback.hidden = true;
  });
})();
</script>
@endsection
