@extends('layouts.app')
@section('title', 'Ulasan Pelanggan')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-workshop')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Ulasan Pelanggan</h1>
        <p class="subtitle">Baca masukan dari pelanggan dan berikan balasan resmi dari bengkel Anda.</p>
      </div>
    </div>

    @if($reviews->count())
      <div style="display:flex;flex-direction:column;gap:14px;">
        @foreach($reviews as $rev)
          <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:8px;">
              <div>
                <strong>{{ $rev->user->name ?? 'Pelanggan' }}</strong>
                <span class="text-xs text-muted" style="margin-left:8px;">{{ $rev->created_at->format('d M Y') }}</span>
                @if($rev->booking?->booking_code)
                  <span class="badge badge--gray tabular-nums" style="margin-left:6px;">{{ $rev->booking->booking_code }}</span>
                @endif
              </div>
              <div style="display:inline-flex;align-items:center;gap:4px;font-weight:700;color:#D97706;" class="tabular-nums">
                <i data-lucide="star" class="icon-sm"></i>
                <span>{{ $rev->rating }}/5</span>
              </div>
            </div>

            <p style="margin:0 0 12px;color:var(--text-secondary);line-height:1.55;">{{ $rev->comment }}</p>

            @if($rev->workshop_reply)
              <div style="padding:12px 14px;border-radius:10px;background:var(--surface-muted);border-left:3px solid var(--accent);margin-bottom:12px;">
                <div style="font-size:0.8rem;font-weight:700;color:var(--text);margin-bottom:4px;">
                  Balasan Anda
                  @if($rev->replied_at)
                    <span class="text-xs text-muted" style="font-weight:400;margin-left:6px;">· {{ $rev->replied_at->diffForHumans() }}</span>
                  @endif
                </div>
                <p style="margin:0;font-size:0.88rem;color:var(--text-secondary);">{{ $rev->workshop_reply }}</p>
              </div>
            @endif

            <form action="{{ route('workshop.reviews.reply', $rev->id) }}" method="POST" style="display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap;">
              @csrf
              <input type="text" name="workshop_reply" value="{{ old('workshop_reply', $rev->workshop_reply) }}" required maxlength="800" placeholder="Tulis balasan untuk ulasan ini..." style="flex:1;min-width:240px;">
              <button type="submit" class="btn btn--primary btn--sm">{{ $rev->workshop_reply ? 'Perbarui Balasan' : 'Kirim Balasan' }}</button>
            </form>
          </div>
        @endforeach
      </div>

      <div class="pagination-wrap">
        {{ $reviews->links() }}
      </div>
    @else
      <div class="panel empty-state">
        <div class="empty-state__icon"><i data-lucide="message-square" class="icon-lg"></i></div>
        <h3>Belum Ada Ulasan</h3>
        <p>Ulasan pelanggan yang telah menyelesaikan servis akan tampil di halaman ini.</p>
      </div>
    @endif
  </div>
</div>
@endsection
