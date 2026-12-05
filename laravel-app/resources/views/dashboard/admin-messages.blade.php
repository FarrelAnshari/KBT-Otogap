@extends('layouts.app')
@section('title', 'Pesan Masuk & Newsletter')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Pesan Masuk &amp; Pelanggan Buletin</h1>
        <p class="subtitle">Tindak lanjuti pertanyaan dari halaman Hubungi Kami dan kelola daftar subscriber info promo.</p>
      </div>
      <a href="{{ route('admin.subscribers.export') }}" class="btn btn--outline btn--sm">
        <i data-lucide="download" class="icon-sm"></i>
        <span>Export Subscriber CSV</span>
      </a>
    </div>

    <h2 class="section-heading"><i data-lucide="inbox" class="icon" style="color:var(--accent);"></i> Pesan Kontak ({{ $messages->total() }})</h2>
    @if($messages->count())
      <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:28px;">
        @foreach($messages as $msg)
          <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:8px;">
              <div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                  <strong style="font-size:1rem;">{{ $msg->subject }}</strong>
                  <span class="badge badge--{{ $msg->is_resolved ? 'green' : 'yellow' }}">{{ $msg->is_resolved ? 'Selesai' : 'Baru' }}</span>
                </div>
                <div style="font-size:0.84rem;color:var(--ink-secondary);margin-top:4px;">
                  Dari: <strong>{{ $msg->name }}</strong> ({{ $msg->email }})@if($msg->phone) · {{ $msg->phone }}@endif · {{ $msg->created_at->format('d M Y H:i') }}
                </div>
              </div>
              <form action="{{ route('admin.messages.resolve', $msg->id) }}" method="POST">
                @csrf @method('PUT')
                <button type="submit" class="btn btn--sm {{ $msg->is_resolved ? 'btn--outline' : 'btn--success' }}">
                  {{ $msg->is_resolved ? 'Tandai Belum Selesai' : 'Tandai Selesai' }}
                </button>
              </form>
            </div>
            <p style="margin:0;color:var(--ink-secondary);font-size:0.9rem;line-height:1.55;">{{ $msg->message }}</p>
          </div>
        @endforeach
      </div>
      <div class="pagination-wrap" style="margin-bottom:28px;">
        {{ $messages->links() }}
      </div>
    @else
      <div class="panel empty-state" style="margin-bottom:28px;">
        <div class="empty-state__icon"><i data-lucide="inbox" class="icon"></i></div>
        <h3>Belum Ada Pesan Masuk</h3>
        <p style="margin-bottom:0;">Pesan yang dikirim pengunjung melalui halaman Hubungi Kami akan tampil di sini.</p>
      </div>
    @endif

    <h2 class="section-heading"><i data-lucide="mail-check" class="icon" style="color:var(--accent);"></i> Subscriber Newsletter ({{ $subscribers->count() }})</h2>
    <div tabindex="0" role="region" aria-label="Daftar subscriber newsletter" class="table-wrapper">
      <table>
        <thead>
          <tr><th>Email</th><th>Tanggal Berlangganan</th></tr>
        </thead>
        <tbody>
          @forelse($subscribers as $sub)
            <tr>
              <td><strong>{{ $sub->email }}</strong></td>
              <td class="tabular-nums">{{ ($sub->subscribed_at ?? $sub->created_at)?->format('d M Y H:i') ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="2" style="text-align:center;color:var(--ink-muted);padding:20px;">Belum ada email terdaftar di buletin.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
