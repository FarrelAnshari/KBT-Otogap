@extends('layouts.app')
@section('title', 'Kelola Kategori')

@section('content')
<div class="dashboard">
  @include('layouts.sidebar-admin')
  <div class="main-content">
    <div class="dash-head">
      <div>
        <h1>Kelola Kategori Layanan</h1>
        <p class="subtitle">Daftar kategori perawatan kendaraan yang tampil di katalog pencarian dan kalkulator estimasi.</p>
      </div>
    </div>

    @if($errors->any())
      <div class="alert alert--error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
    @endif

    <div tabindex="0" role="region" aria-label="Daftar kategori layanan" class="table-wrapper" style="max-width:860px;margin-bottom:28px;">
      <table>
        <thead>
          <tr>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Layanan Terkait</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $c)
          <tr>
            <td><strong>{{ $c->name }}</strong></td>
            <td style="color:var(--ink-secondary);font-size:0.86rem;">{{ $c->description ?: '—' }}</td>
            <td>
              <span class="badge {{ ($c->services_count ?? 0) > 0 ? 'badge--orange' : 'badge--gray' }} tabular-nums">
                {{ $c->services_count ?? 0 }} layanan
              </span>
            </td>
            <td>
              <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <button
                  type="button"
                  class="btn btn--outline btn--sm"
                  onclick='openEditCategoryModal(@json($c->id), @json($c->name), @json($c->description ?? ""))'
                >Edit</button>
                @if(($c->services_count ?? 0) > 0)
                  <button type="button" class="btn btn--outline btn--sm" disabled title="Tidak dapat dihapus karena masih digunakan layanan bengkel" style="opacity:0.5;cursor:not-allowed;">Hapus</button>
                @else
                  <form action="{{ route('admin.categories.destroy', $c->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn--danger-soft btn--sm">Hapus</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="4" style="text-align:center;color:var(--ink-muted);padding:24px;">Belum ada kategori layanan.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card" style="max-width:480px;">
      <h2 style="font-size:1.08rem;margin-bottom:14px;">Tambah Kategori</h2>
      <form method="POST" action="{{ route('admin.categories.store') }}" class="auth-form">
        @csrf
        <div class="form-group">
          <label for="catNameInput">Nama Kategori *</label>
          <input id="catNameInput" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Servis AC">
        </div>
        <div class="form-group">
          <label for="catDescInput">Deskripsi (Opsional)</label>
          <textarea id="catDescInput" name="description" rows="2" placeholder="Penjelasan singkat cakupan layanan kategori ini...">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn btn--primary btn--full">Tambah Kategori</button>
      </form>
    </div>
  </div>
</div>

<dialog id="editCategoryDialog" style="border:1px solid var(--border-crisp);border-radius:14px;padding:0;max-width:460px;width:92%;background:var(--surface-card);color:var(--ink-primary);box-shadow:var(--shadow-lg);">
  <div style="padding:18px 20px;border-bottom:1px solid var(--border-crisp);display:flex;justify-content:space-between;align-items:center;">
    <strong style="font-size:1.02rem;">Edit Kategori Layanan</strong>
    <button type="button" class="btn btn--ghost btn--sm" onclick="document.getElementById('editCategoryDialog').close()">Tutup</button>
  </div>
  <form id="editCategoryForm" method="POST" class="auth-form" style="padding:18px 20px;">
    @csrf
    @method('PUT')
    <div class="form-group">
      <label for="editCatName">Nama Kategori *</label>
      <input id="editCatName" type="text" name="name" required>
    </div>
    <div class="form-group">
      <label for="editCatDesc">Deskripsi (Opsional)</label>
      <textarea id="editCatDesc" name="description" rows="3"></textarea>
    </div>
    <div style="display:flex;gap:8px;justify-content:flex-end;">
      <button type="button" class="btn btn--outline" onclick="document.getElementById('editCategoryDialog').close()">Batal</button>
      <button type="submit" class="btn btn--primary">Simpan Kategori</button>
    </div>
  </form>
</dialog>
@endsection

@section('scripts')
<script>
function openEditCategoryModal(id, name, description) {
  var dialog = document.getElementById('editCategoryDialog');
  var form = document.getElementById('editCategoryForm');
  var nameInput = document.getElementById('editCatName');
  var descInput = document.getElementById('editCatDesc');
  if (!dialog || !form) return;

  form.action = "{{ url('/admin/categories') }}/" + id;
  if (nameInput) nameInput.value = name || '';
  if (descInput) descInput.value = description || '';
  if (typeof dialog.showModal === 'function') dialog.showModal();
}
</script>
@endsection
