@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="dashboard">
  @if(auth()->user()->isAdmin())
    @include('layouts.sidebar-admin')
  @elseif(auth()->user()->isBengkel())
    @include('layouts.sidebar-workshop')
  @else
    @include('layouts.sidebar-customer')
  @endif

  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Pusat Notifikasi</h1>
        <p class="subtitle">Pembaruan booking, status servis, dan konfirmasi pembayaran terbaru.</p>
      </div>
      @if($unreadCount > 0)
        <form action="{{ route('notifications.readAll') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn--outline btn--sm">
            <i data-lucide="check-check" class="icon-sm"></i>
            <span>Tandai Semua Dibaca ({{ $unreadCount }})</span>
          </button>
        </form>
      @endif
    </div>

    @if($notifications->count())
      <div class="panel" style="padding:0;overflow:hidden;">
        @foreach($notifications as $notif)
          @php
            $iconMap = [
              'booking' => 'calendar-plus',
              'status' => 'wrench',
              'payment' => 'credit-card',
              'warning' => 'alert-circle',
            ];
            $iconName = $iconMap[$notif->type] ?? 'bell';
          @endphp
          <div class="notif-row {{ $notif->read_at ? '' : 'is-unread' }}" style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:18px 20px;border-bottom:1px solid var(--border-crisp);background:{{ $notif->read_at ? 'var(--surface-card)' : 'var(--accent-soft)' }};">
            <div style="display:flex;align-items:flex-start;gap:14px;min-width:0;">
              <div class="stat-card__icon {{ $notif->type === 'payment' ? 'stat-card__icon--success' : ($notif->type === 'warning' ? 'stat-card__icon--warning' : 'stat-card__icon--accent') }}" style="flex-shrink:0;">
                <i data-lucide="{{ $iconName }}" class="icon-sm"></i>
              </div>
              <div style="min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                  <strong style="font-size:0.95rem;color:var(--ink-primary);">{{ $notif->title }}</strong>
                  @if(!$notif->read_at)
                    <span class="badge badge--orange">Baru</span>
                  @endif
                </div>
                <p style="margin:4px 0 6px;color:var(--ink-secondary);font-size:0.88rem;line-height:1.5;">{{ $notif->message }}</p>
                <span style="font-size:0.78rem;color:var(--ink-muted);">{{ $notif->created_at->diffForHumans() }}</span>
              </div>
            </div>
            <div style="flex-shrink:0;">
              <form action="{{ route('notifications.read', $notif->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn--sm {{ $notif->read_at ? 'btn--outline' : 'btn--primary' }}">
                  <span>{{ $notif->link ? 'Buka' : 'Tandai Dibaca' }}</span>
                </button>
              </form>
            </div>
          </div>
        @endforeach
      </div>

      <div style="margin-top:16px;">
        {{ $notifications->links('components.pagination') }}
      </div>
    @else
      <div class="panel empty-state">
        <div class="empty-state__icon"><i data-lucide="bell-off" class="icon-lg"></i></div>
        <h3>Belum Ada Notifikasi</h3>
        <p>Semua pembaruan booking dan pembayaran Anda akan muncul di halaman ini.</p>
      </div>
    @endif
  </div>
</div>
@endsection
