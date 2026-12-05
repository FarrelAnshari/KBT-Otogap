@php
  $size = $size ?? 'md';
  $light = $light ?? false;
  $uid = 'ogMark_' . ($light ? 'w' : 'd') . '_' . $size;
@endphp
<span class="brand-logo brand-logo--{{ $size }} {{ $light ? 'brand-logo--light' : '' }}">
  <svg class="brand-logo__mark" viewBox="0 0 40 40" fill="none" aria-hidden="true">
    <defs>
      <linearGradient id="{{ $uid }}" x1="4" y1="4" x2="36" y2="36" gradientUnits="userSpaceOnUse">
        <stop offset="0%" stop-color="#F06233"/>
        <stop offset="100%" stop-color="#C84317"/>
      </linearGradient>
    </defs>
    <rect x="2" y="2" width="36" height="36" rx="10" fill="url(#{{ $uid }})"/>
    <path d="M27.8 14.5A9.5 9.5 0 1 0 27.8 25.5" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round"/>
    <path d="M20 20H29.5" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round"/>
    <circle cx="20" cy="20" r="2.6" fill="#FFFFFF"/>
  </svg>
  <span class="brand-logo__text">Oto<span>Gap</span></span>
</span>
