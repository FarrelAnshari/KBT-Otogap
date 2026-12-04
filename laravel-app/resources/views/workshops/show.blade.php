@extends('layouts.app')
@section('title', $workshop->name)

@php
$lat = $workshop->latitude ?? null;
$lng = $workshop->longitude ?? null;
$hasCoordinates = $lat && $lng;
$isOpen = false;
if ($workshop->opening_hours) {
    $day = strtolower(now()->localeDayOfWeek);
    $hours = $workshop->opening_hours[$day] ?? null;
    if ($hours && $hours !== 'Tutup') {
        $parts = explode(' - ', $hours);
        if (count($parts) === 2) {
            $open = \Carbon\Carbon::parse($parts[0]);
            $close = \Carbon\Carbon::parse($parts[1]);
            $isOpen = now()->between($open, $close);
        }
    }
}
@endphp

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection

@section('content')
<section class="container section" style="padding-top:32px;">
  {{-- Photo Gallery --}}
  <div style="margin-bottom:32px;">
    <div style="display:grid;grid-template-columns:1fr 280px;gap:16px;">
      <div style="border-radius:var(--radius-lg);overflow:hidden;height:380px;background:var(--line);position:relative;">
        <img id="mainGalleryImg" src="{{ $workshop->image_url }}" alt="{{ $workshop->name }}" style="width:100%;height:100%;object-fit:cover;transition:opacity .3s;">
      </div>
      <div style="display:grid;grid-template-rows:repeat(3,1fr);gap:8px;">
        @php
        $galleryImages = [
            $workshop->image_url,
            'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?q=80&w=300&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1599256871439-eb40a5325464?q=80&w=300&auto=format&fit=crop',
        ];
        @endphp
        @foreach($galleryImages as $gi)
        <div style="border-radius:var(--radius-sm);overflow:hidden;cursor:pointer;" onclick="document.getElementById('mainGalleryImg').src='{{ $gi }}'">
          <img src="{{ $gi }}" alt="Gallery" style="width:100%;height:100%;object-fit:cover;" loading="lazy">
        </div>
        @endforeach
      </div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1.4fr 1fr;gap:32px;align-items:start;">
    <div>
      {{-- Header --}}
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;flex-wrap:wrap;">
        <h1 style="font-size:1.8rem;">{{ $workshop->name }}</h1>
        @if($workshop->is_verified)
        <span class="badge-verified" style="font-size:0.8rem;">✓ Terverifikasi</span>
        @endif
        <span style="font-size:0.8rem;font-weight:700;padding:4px 12px;border-radius:6px;{{ $isOpen ? 'background:#dcfce7;color:#166534;' : 'background:#fee2e2;color:#991b1b;' }}">
          {{ $isOpen ? '🟢 Buka Sekarang' : '🔴 Tutup' }}
        </span>
        @if($hasCoordinates)
        <span class="badge" style="background:#e8ecff;color:var(--blue-600);">📍 Koordinat: {{ number_format($lat, 4) }}, {{ number_format($lng, 4) }}</span>
        @else
        <span class="badge" style="background:#fff3cd;color:#856404;">⚠️ Koordinat belum diatur</span>
        @endif
      </div>

      {{-- Rating --}}
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
        <div style="display:flex;align-items:center;gap:2px;font-size:1.1rem;">
          @for($i = 1; $i <= 5; $i++)
            <span style="color:{{ $i <= $workshop->avg_rating ? 'var(--gold)' : '#ddd' }};">★</span>
          @endfor
        </div>
        <span style="font-weight:700;font-size:1.1rem;">{{ $workshop->avg_rating }}</span>
        <span style="color:var(--muted);font-size:0.9rem;">({{ $workshop->reviews_count }} ulasan)</span>
      </div>

      <p style="color:var(--muted);line-height:1.7;margin-bottom:24px;">{{ $workshop->description }}</p>

      {{-- Info --}}
      <div style="margin-bottom:24px;">
        <h3 style="margin-bottom:12px;">📍 Informasi Bengkel</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:0.9rem;">
          <div style="padding:12px;background:var(--bg-soft);border-radius:var(--radius-sm);">
            <strong style="color:var(--navy-800);">📍 Alamat</strong>
            <p style="margin-top:4px;">{{ $workshop->address }}, {{ $workshop->location }}</p>
          </div>
          @if($workshop->phone)
          <div style="padding:12px;background:var(--bg-soft);border-radius:var(--radius-sm);">
            <strong style="color:var(--navy-800);">📞 Telepon</strong>
            <p style="margin-top:4px;">{{ $workshop->phone }}</p>
          </div>
          @endif
          <div style="padding:12px;background:var(--bg-soft);border-radius:var(--radius-sm);">
            <strong style="color:var(--navy-800);">🅿️ Parkir</strong>
            <p style="margin-top:4px;">Tersedia</p>
          </div>
          <div style="padding:12px;background:var(--bg-soft);border-radius:var(--radius-sm);">
            <strong style="color:var(--navy-800);">⏱️ Estimasi</strong>
            <p style="margin-top:4px;">~{{ rand(15,45) }} menit</p>
          </div>
        </div>
      </div>

      {{-- Jam Operasional --}}
      @if($workshop->opening_hours)
      <div style="margin-bottom:24px;">
        <h3 style="margin-bottom:12px;">🕒 Jam Operasional</h3>
        <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius-sm);overflow:hidden;">
          @foreach($workshop->opening_hours as $day => $hours)
          <div style="display:flex;justify-content:space-between;padding:10px 16px;{{ !$loop->last ? 'border-bottom:1px solid var(--line);' : '' }}">
            <span style="font-weight:500;">{{ ucfirst($day) }}</span>
            <span style="color:{{ $hours === 'Tutup' ? 'var(--muted)' : 'var(--navy-800)' }};font-weight:{{ $hours === 'Tutup' ? '400' : '600' }};">{{ $hours }}</span>
          </div>
          @endforeach
        </div>
      </div>
      @endif

      {{-- Leaflet Map --}}
      <div style="margin-bottom:24px;">
        <h3 style="margin-bottom:12px;">🗺️ Lokasi di Peta</h3>
        @if($hasCoordinates)
        <div id="workshopMap" style="height:300px;border-radius:var(--radius);overflow:hidden;border:1px solid var(--line);box-shadow:var(--shadow);"></div>
        <a href="https://www.google.com/maps/search/?api=1&query={{ $lat }},{{ $lng }}" target="_blank" class="btn btn--outline btn--sm" style="margin-top:10px;">📍 Buka di Google Maps</a>
        @else
        <div style="height:300px;border-radius:var(--radius);overflow:hidden;border:1px solid var(--line);background:#f8f9fa;display:flex;align-items:center;justify-content:center;color:var(--muted);">
          <div style="text-align:center;">
            <p style="font-size:2rem;margin-bottom:8px;">📍</p>
            <p>Koordinat lokasi belum diatur</p>
            <p style="font-size:0.85rem;">Silakan hubungi admin untuk menambahkan koordinat</p>
          </div>
        </div>
        @endif
      </div>

      {{-- Layanan --}}
      <div style="margin-bottom:24px;">
        <h3 style="margin-bottom:12px;">🔧 Daftar Layanan & Harga</h3>
        @if($workshop->services->count())
        <div style="display:flex;flex-direction:column;gap:8px;">
          @foreach($workshop->services as $service)
          <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 18px;background:#fff;border:1px solid var(--line);border-radius:var(--radius-sm);transition:var(--transition);" onmouseover="this.style.borderColor='var(--blue-600)'" onmouseout="this.style.borderColor='var(--line)'">
            <div>
              <strong>{{ $service->name }}</strong>
              <span style="color:var(--muted);font-size:0.82rem;margin-left:8px;">{{ $service->serviceCategory->name ?? '' }}</span>
              <span style="font-size:0.78rem;color:var(--muted);margin-left:8px;">⏱️ ~{{ rand(15,60) }}m</span>
            </div>
            <span style="font-weight:700;color:var(--blue-600);">{{ $service->price_formatted }}</span>
          </div>
          @endforeach
        </div>
        @else
        <p style="color:var(--muted);">Belum ada layanan tersedia.</p>
        @endif
      </div>

      {{-- Reviews --}}
      <div>
        <h3 style="margin-bottom:16px;">⭐ Ulasan ({{ $workshop->reviews_count }})</h3>
        
        @auth
        @php
        $bookingId = request()->query('booking_id');
        $hasCompletedBooking = $workshop->bookings()->where('user_id', auth()->id())->where('status', 'completed')->exists();
        $showReviewForm = $isFavorited || $hasCompletedBooking || $bookingId;
        @endphp
        
        @if($showReviewForm)
        <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius-sm);padding:20px;margin-bottom:20px;" id="review-section">
          <h4 style="margin-bottom:12px;font-size:1rem;">Tulis Ulasan</h4>
          <form method="POST" action="{{ route('reviews.store') }}" class="review-form">
            @csrf
            <input type="hidden" name="workshop_id" value="{{ $workshop->id }}">
            @if($bookingId)
            <input type="hidden" name="booking_id" value="{{ $bookingId }}">
            @elseif($hasCompletedBooking)
            <input type="hidden" name="booking_id" value="{{ $workshop->bookings()->where('user_id', auth()->id())->where('status', 'completed')->first()->id }}">
            @endif
            <div style="margin-bottom:12px;">
              <label style="display:block;margin-bottom:6px;font-weight:600;font-size:0.9rem;">Rating</label>
              <div class="star-rating" style="display:flex;gap:4px;cursor:pointer;">
                @for($i = 1; $i <= 5; $i++)
                <span class="star" data-rating="{{ $i }}" style="font-size:1.8rem;color:#ddd;cursor:pointer;transition:color .2s;">★</span>
                @endfor
                <input type="hidden" name="rating" id="ratingInput" value="0" required>
              </div>
            </div>
            <div class="form-group">
              <label>Komentar <span style="color:#ef4444;">*</span></label>
              <textarea name="comment" rows="3" placeholder="Bagaimana pengalaman Anda di {{ $workshop->name }}?" required></textarea>
              <p style="font-size:0.82rem;color:var(--muted);margin-top:4px;">Komentar wajib diisi untuk membantu pengguna lain.</p>
            </div>
            <button type="submit" class="btn btn--primary btn--sm">Kirim Ulasan</button>
          </form>
        </div>
        @endif
        @endauth
        
        @if($workshop->reviews->count())
        <div style="display:flex;flex-direction:column;gap:12px;">
          @foreach($workshop->reviews as $review)
          <div style="padding:18px;background:#fff;border:1px solid var(--line);border-radius:var(--radius-sm);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
              <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:36px;height:36px;border-radius:50%;background:var(--blue-100);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--blue-600);font-size:0.85rem;">{{ strtoupper(substr($review->user->name, 0, 1)) }}</div>
                <div>
                  <strong style="font-size:0.9rem;">{{ $review->user->name }}</strong>
                  <span style="color:var(--gold);margin-left:6px;">{{ str_repeat('★', $review->rating) }}</span>
                </div>
              </div>
              <span style="color:var(--muted);font-size:0.8rem;">{{ $review->created_at->diffForHumans() }}</span>
            </div>
            @if($review->comment)
            <p style="color:var(--muted);font-size:0.9rem;line-height:1.5;">{{ $review->comment }}</p>
            @endif
          </div>
          @endforeach
        </div>
        @else
        <div style="text-align:center;padding:40px;background:#fff;border:1px solid var(--line);border-radius:var(--radius);">
          <p style="font-size:2rem;margin-bottom:8px;">⭐</p>
          <h3 style="font-size:1rem;color:var(--muted);">Belum ada ulasan</h3>
          <p style="color:var(--muted);font-size:0.88rem;">Jadilah yang pertama memberikan review!</p>
        </div>
        @endif
      </div>
    </div>

    {{-- Sidebar --}}
    <div style="position:sticky;top:90px;">
      <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:24px;margin-bottom:16px;">
        <h3 style="margin-bottom:12px;">Booking di Bengkel Ini</h3>
        @if($workshop->min_price)
        <p style="color:var(--muted);font-size:0.9rem;margin-bottom:16px;">Harga mulai dari <strong style="color:var(--navy-800);">Rp{{ number_format($workshop->min_price, 0, ',', '.') }}</strong></p>
        @endif
        @auth
        <a href="{{ route('bookings.create', ['workshop_id' => $workshop->id]) }}" class="btn btn--primary btn--full" style="margin-bottom:10px;">🔧 Booking Sekarang</a>
        <button onclick="toggleFav()" id="favBtn" class="btn btn--outline btn--full">
          {{ $isFavorited ? '❤️ Hapus dari Favorit' : '🤍 Tambah ke Favorit' }}
        </button>
        @else
        <a href="{{ route('login') }}" class="btn btn--primary btn--full">Masuk untuk Booking</a>
        @endauth
      </div>

      @if($workshop->phone)
      <a href="https://wa.me/62{{ ltrim($workshop->phone, '0') }}?text=Halo%20{{ urlencode($workshop->name) }}%2C%20saya%20ingin%20bertanya%20tentang%20layanan" target="_blank" class="btn btn--full" style="background:#25D366;color:#fff;margin-bottom:16px;">💬 Chat WhatsApp</a>
      @endif

      <div style="background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:16px;">
        <p style="font-weight:600;margin-bottom:10px;font-size:0.9rem;">Bagikan Bengkel</p>
        <div style="display:flex;gap:8px;">
          <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/bengkel/' . $workshop->slug)) }}" target="_blank" class="btn btn--outline btn--sm" style="flex:1;">📘</a>
          <a href="https://api.whatsapp.com/send?text={{ urlencode($workshop->name . ' - ' . url('/bengkel/' . $workshop->slug)) }}" target="_blank" class="btn btn--outline btn--sm" style="flex:1;">💬</a>
          <button onclick="copyLink()" class="btn btn--outline btn--sm" style="flex:1;">🔗</button>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
@if($hasCoordinates)
// Leaflet Map
var map = L.map('workshopMap').setView([{{ $lat }}, {{ $lng }}], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '© OpenStreetMap'
}).addTo(map);
L.marker([{{ $lat }}, {{ $lng }}]).addTo(map)
  .bindPopup('<strong>{{ $workshop->name }}</strong><br>{{ $workshop->address }}<br>📞 {{ $workshop->phone ?? "N/A" }}').openPopup();
@endif

function toggleFav() {
  fetch('{{ route('customer.favorites.toggle') }}', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    body: JSON.stringify({ workshop_id: {{ $workshop->id }} })
  })
  .then(function(r) { return r.json(); })
  .then(function(data) {
    var btn = document.getElementById('favBtn');
    btn.innerHTML = data.status === 'added' ? '❤️ Hapus dari Favorit' : '🤍 Tambah ke Favorit';
    // Toast
    var toast = document.createElement('div');
    toast.className = 'toast toast--success';
    toast.innerHTML = '✅ ' + data.message;
    document.body.appendChild(toast);
    setTimeout(function() { toast.style.opacity = '0'; toast.style.transform = 'translateX(100px)'; toast.style.transition = 'all .3s ease'; }, 2500);
    setTimeout(function() { toast.remove(); }, 3000);
  });
}

function copyLink() {
  navigator.clipboard.writeText('{{ url("/bengkel/" . $workshop->slug) }}');
  var toast = document.createElement('div');
  toast.className = 'toast toast--success';
  toast.innerHTML = '✅ Link berhasil disalin!';
  document.body.appendChild(toast);
  setTimeout(function() { toast.style.opacity = '0'; toast.style.transform = 'translateX(100px)'; toast.style.transition = 'all .3s ease'; }, 2000);
  setTimeout(function() { toast.remove(); }, 2500);
}

// Auto-scroll to review section if booking_id in URL
@if(request()->query('booking_id'))
window.addEventListener('load', function() {
  setTimeout(function() {
    var reviewSection = document.getElementById('review-section');
    if (reviewSection) {
      reviewSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
      reviewSection.style.boxShadow = '0 0 0 3px var(--blue-600)';
      setTimeout(function() {
        reviewSection.style.boxShadow = '';
      }, 3000);
    }
  }, 500);
});
@endif

// Star Rating
document.querySelectorAll('.star').forEach(function(star) {
  star.addEventListener('click', function() {
    var rating = this.dataset.rating;
    document.getElementById('ratingInput').value = rating;
    document.querySelectorAll('.star').forEach(function(s) {
      s.style.color = s.dataset.rating <= rating ? '#f59e0b' : '#ddd';
    });
  });
  
  star.addEventListener('mouseover', function() {
    var rating = this.dataset.rating;
    document.querySelectorAll('.star').forEach(function(s) {
      s.style.color = s.dataset.rating <= rating ? '#f59e0b' : '#ddd';
    });
  });
});

document.querySelector('.star-rating').addEventListener('mouseleave', function() {
  var selected = document.getElementById('ratingInput').value;
  document.querySelectorAll('.star').forEach(function(s) {
    s.style.color = s.dataset.rating <= selected ? '#f59e0b' : '#ddd';
  });
});
</script>
@endsection
