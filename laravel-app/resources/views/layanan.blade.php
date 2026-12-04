@extends('layouts.app')
@section('title', 'Layanan')

@section('content')
<section class="hero hero--compact">
  <div class="hero__bg" aria-hidden="true"></div>
  <div class="container">
    <p class="eyebrow eyebrow--light">Daftar Layanan</p>
    <h1>Layanan Kami</h1>
    <p class="hero__sub">Temukan layanan perawatan kendaraan yang sesuai dengan kebutuhan Anda.</p>
  </div>
</section>

<section class="container section">
  <div class="category-grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
    @forelse($categories as $category)
    <a href="{{ route('workshops.index', ['category' => $category->id]) }}" class="category-card" style="text-align:center;padding:32px 20px;">
      <div class="category-card__icon" style="font-size:2rem;">{{ $category->icon ?? '🔧' }}</div>
      <span style="font-size:1.05rem;">{{ $category->name }}</span>
      <p style="color:var(--muted);font-size:0.85rem;margin-top:8px;">{{ $category->description }}</p>
      <p style="color:var(--blue-600);font-size:0.82rem;margin-top:6px;">{{ $category->services_count }} layanan tersedia</p>
    </a>
    @empty
    <div class="empty-state" style="grid-column:1/-1;">
      <div class="empty-state__icon">🔧</div>
      <h3>Belum ada kategori layanan</h3>
      <p>Kategori layanan akan segera tersedia.</p>
    </div>
    @endforelse
  </div>
</section>
@endsection