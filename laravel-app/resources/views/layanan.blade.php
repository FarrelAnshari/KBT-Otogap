@extends('layouts.app')
@section('title', 'Kategori Layanan')

@php
$categoryIcon = function ($name) {
    $lower = strtolower($name ?? '');
    if (str_contains($lower, 'mobil')) return 'car';
    if (str_contains($lower, 'motor')) return 'bike';
    if (str_contains($lower, 'ban')) return 'disc';
    if (str_contains($lower, 'body') || str_contains($lower, 'cat')) return 'paintbrush';
    if (str_contains($lower, 'aki') || str_contains($lower, 'listrik')) return 'battery-charging';
    if (str_contains($lower, 'spare') || str_contains($lower, 'part')) return 'package';
    if (str_contains($lower, 'ac')) return 'wind';
    return 'wrench';
};
@endphp

@section('content')
<section class="page-header">
  <div class="container">
    <div class="page-header__kicker">
      <i data-lucide="wrench" class="icon-sm"></i>
      <span>Katalog Layanan</span>
    </div>
    <h1>Layanan Perawatan Kendaraan</h1>
    <p>Pilih kategori servis untuk langsung melihat bengkel mitra yang menyediakan layanan terkait beserta kisaran biayanya.</p>
  </div>
</section>

<section class="container section">
  <div class="category-grid" style="grid-template-columns:repeat(auto-fill,minmax(240px,1fr));">
    @forelse($categories as $category)
    <a href="{{ route('workshops.index', ['category' => $category->id]) }}" class="category-card">
      <div class="category-card__icon">
        <i data-lucide="{{ $categoryIcon($category->name) }}" class="icon-lg"></i>
      </div>
      <div class="category-card__name">{{ $category->name }}</div>
      <p class="category-card__desc">{{ $category->description ?: 'Layanan perawatan dan perbaikan kendaraan oleh teknisi berpengalaman.' }}</p>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:10px;border-top:1px solid var(--surface-subtle);">
        <span class="category-card__count tabular-nums" style="margin-top:0;">{{ $category->services_count ?? 0 }} layanan</span>
        <span class="link-action" style="font-size:0.84rem;">
          <span>Cari bengkel</span>
          <i data-lucide="arrow-right" class="icon-sm"></i>
        </span>
      </div>
    </a>
    @empty
    <div class="empty-state" style="grid-column:1/-1;">
      <div class="empty-state__icon"><i data-lucide="wrench" class="icon"></i></div>
      <h3>Belum ada kategori layanan</h3>
      <p>Kategori layanan akan tampil setelah ditambahkan oleh admin.</p>
    </div>
    @endforelse
  </div>
</section>
@endsection
