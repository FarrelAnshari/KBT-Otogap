@extends('layouts.app')
@section('title', 'Hubungi Kami')

@section('content')
<section class="page-header">
  <div class="container">
    <div class="page-header__kicker">
      <i data-lucide="mail" class="icon-sm"></i>
      <span>Layanan Pelanggan &amp; Kemitraan</span>
    </div>
    <h1>Hubungi Tim OtoGap</h1>
    <p>Punya pertanyaan seputar booking, kemitraan bengkel, atau kendala akun? Kirim pesan melalui formulir di bawah ini.</p>
  </div>
</section>

<section class="container section">
  <div class="grid-2" style="gap:28px;align-items:start;">
    <div class="card" style="padding:26px;">
      <h2 style="font-size:1.2rem;margin-bottom:14px;">Kirim Pesan</h2>
      @if($errors->any())
        <div class="alert alert--error" role="alert">
          @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('contact.store') }}" class="auth-form">
        @csrf
        <div class="form-grid-2">
          <div class="form-group">
            <label for="contactName">Nama Lengkap *</label>
            <input type="text" id="contactName" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required placeholder="Nama Anda">
          </div>
          <div class="form-group">
            <label for="contactEmail">Email *</label>
            <input type="email" id="contactEmail" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required placeholder="email@anda.com">
          </div>
        </div>
        <div class="form-grid-2">
          <div class="form-group">
            <label for="contactPhone">No. Telepon / WhatsApp</label>
            <input type="text" id="contactPhone" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="08xxxxxxxxxx">
          </div>
          <div class="form-group">
            <label for="contactSubject">Subjek *</label>
            <input type="text" id="contactSubject" name="subject" value="{{ old('subject') }}" required placeholder="Contoh: Kemitraan Bengkel Baru">
          </div>
        </div>
        <div class="form-group">
          <label for="contactMessage">Pesan *</label>
          <textarea id="contactMessage" name="message" rows="5" required maxlength="2000" placeholder="Jelaskan pertanyaan atau masukan Anda...">{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="btn btn--primary btn--full btn--lg">Kirim Pesan</button>
      </form>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px;">
      <div class="card" style="padding:22px;">
        <h3 style="font-size:1.05rem;margin-bottom:8px;">Jam Operasional Dukungan</h3>
        <p style="color:var(--ink-secondary);font-size:0.9rem;line-height:1.6;">Senin – Sabtu pukul 08:00 – 17:00 WIB. Pesan di luar jam kerja akan dibalas pada hari kerja berikutnya.</p>
      </div>
      <div class="card" style="padding:22px;">
        <h3 style="font-size:1.05rem;margin-bottom:8px;">Butuh Respon Cepat via WhatsApp?</h3>
        <p style="color:var(--ink-secondary);font-size:0.9rem;margin-bottom:14px;">Tim support kami siap membantu pengecekan jadwal booking atau verifikasi bengkel.</p>
        <a href="https://wa.me/6281234567890?text=Halo%20OtoGap%2C%20saya%20butuh%20bantuan" target="_blank" rel="noopener" class="btn btn--charcoal btn--sm">
          <i data-lucide="message-circle" class="icon-sm"></i>
          <span>Chat WhatsApp Support</span>
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
