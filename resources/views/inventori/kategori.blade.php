@extends('layouts.app')

@section('title', 'Kategori Barang — WH 009')
@section('breadcrumb_group', 'Inventori')
@section('breadcrumb_title', 'Kategori Barang')

@section('topbar_action')
  <button
    type="button"
    onclick="openModal('modal-tambah-kategori')"
    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors whitespace-nowrap"
  >
    + Tambah Kategori
  </button>
@endsection

@section('content')
<div class="space-y-6">
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-[var(--text-primary)]">Kategori Barang</h1>
      <p class="text-sm text-[var(--text-secondary)] mt-1">Kelompok perangkat EDC, jaringan, SIM Card, tools, dan penunjang.</p>
    </div>
    <div class="inline-flex items-center p-1 rounded-lg bg-[var(--bg-subtle)] self-start">
      <a href="{{ url('/inventori/barang') }}" class="px-3 py-1.5 rounded-md text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]">Daftar Barang</a>
      <a href="{{ url('/inventori/stok') }}" class="px-3 py-1.5 rounded-md text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]">Stok (In/Out/Defect)</a>
      <a href="{{ url('/inventori/kategori') }}" class="px-3 py-1.5 rounded-md text-xs font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs">Kategori</a>
    </div>
  </div>

  {{-- Notifikasi Sukses / Error --}}
  @if(session('success'))
    <div class="px-4 py-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm">
      {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="px-4 py-3 rounded-xl border border-red-200 bg-red-50 text-red-800 text-sm">
      {{ session('error') }}
    </div>
  @endif

  @if($errors->any())
    <div class="px-4 py-3 rounded-xl border border-red-200 bg-red-50 text-red-800 text-sm space-y-1">
      @foreach($errors->all() as $err)
        <p>{{ $err }}</p>
      @endforeach
    </div>
  @endif

  {{-- Grid Kartu Kategori --}}
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @forelse($categories ?? [] as $cat)
      <article class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-5 flex flex-col justify-between gap-5">
        <div>
          <div class="flex items-start justify-between gap-3">
            <p class="text-xs font-mono-tabular font-medium text-[var(--text-muted)]">Kode: {{ $cat->code }}</p>
            <div class="flex items-center gap-2 shrink-0">
              <button
                type="button"
                onclick="openEditCategoryModal(this)"
                data-url="{{ route('categories.update', $cat->id) }}"
                data-code="{{ $cat->code }}"
                data-name="{{ $cat->name }}"
                data-description="{{ $cat->description }}"
                class="text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--accent-primary)]"
              >
                Ubah
              </button>
              <button
                type="button"
                onclick="openDeleteCategoryModal(this)"
                data-url="{{ route('categories.destroy', $cat->id) }}"
                data-name="{{ $cat->name }}"
                class="text-xs font-medium text-[var(--text-muted)] hover:text-red-700"
              >
                Hapus
              </button>
            </div>
          </div>
          <h2 class="text-base font-semibold text-[var(--text-primary)] mt-1">{{ $cat->name }}</h2>
          <p class="text-sm text-[var(--text-secondary)] mt-2">{{ $cat->description ?: 'Belum ada deskripsi.' }}</p>
        </div>

        <div class="pt-4 border-t border-[var(--border-hairline)] flex items-center justify-between text-xs font-mono-tabular">
          <span class="text-[var(--text-secondary)]">{{ $cat->items_count ?? 0 }} Item</span>
          <span class="font-semibold text-[var(--text-primary)]">Sisa: {{ $cat->total_stock ?? 0 }}</span>
        </div>
      </article>
    @empty
      <div class="md:col-span-2 xl:col-span-3 bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-8 text-center">
        <p class="text-sm text-[var(--text-secondary)]">Belum ada data kategori. Klik tombol <strong>+ Tambah Kategori</strong> untuk mulai menambahkan.</p>
      </div>
    @endforelse
  </div>
</div>
@endsection

@push('modals')
{{-- Modal Tambah Kategori --}}
<div id="modal-tambah-kategori" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-md bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Tambah Kategori</h2>
      <button type="button" onclick="closeModal('modal-tambah-kategori')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form method="POST" action="{{ route('categories.store') }}" class="p-6 space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Kode Kategori</label>
        <input name="code" type="text" required maxlength="20" placeholder="Contoh: EDC" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular uppercase focus:outline-none focus:border-[var(--accent-primary)]" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Nama Kategori</label>
        <input name="name" type="text" required maxlength="100" placeholder="Perangkat EDC & POS" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Deskripsi</label>
        <textarea name="description" rows="3" placeholder="Keterangan singkat kelompok barang..." class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]"></textarea>
      </div>
      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-tambah-kategori')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Ubah Kategori --}}
<div id="modal-edit-kategori" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-md bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Ubah Kategori</h2>
      <button type="button" onclick="closeModal('modal-edit-kategori')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form id="form-edit-kategori" method="POST" action="" class="p-6 space-y-4">
      @csrf
      @method('PUT')
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Kode Kategori</label>
        <input id="edit-cat-code" name="code" type="text" required maxlength="20" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular uppercase focus:outline-none focus:border-[var(--accent-primary)]" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Nama Kategori</label>
        <input id="edit-cat-name" name="name" type="text" required maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Deskripsi</label>
        <textarea id="edit-cat-description" name="description" rows="3" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]"></textarea>
      </div>
      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-edit-kategori')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">Perbarui</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Konfirmasi Hapus Kategori --}}
<div id="modal-hapus-kategori" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-sm bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg p-6 space-y-4">
    <h2 class="text-base font-semibold text-[var(--text-primary)]">Hapus Kategori?</h2>
    <p class="text-sm text-[var(--text-secondary)]">
      Anda yakin ingin menghapus kategori <strong id="hapus-cat-name" class="text-[var(--text-primary)]"></strong>? Kategori yang masih memiliki barang tidak dapat dihapus.
    </p>
    <form id="form-hapus-kategori" method="POST" action="" class="flex justify-end gap-3 pt-2">
      @csrf
      @method('DELETE')
      <button type="button" onclick="closeModal('modal-hapus-kategori')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
      <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-red-600 hover:bg-red-700">Ya, Hapus</button>
    </form>
  </div>
</div>
@endpush

@push('scripts')
<script>
  function openEditCategoryModal(btn) {
    document.getElementById('form-edit-kategori').action = btn.dataset.url;
    document.getElementById('edit-cat-code').value = btn.dataset.code || '';
    document.getElementById('edit-cat-name').value = btn.dataset.name || '';
    document.getElementById('edit-cat-description').value = btn.dataset.description || '';
    openModal('modal-edit-kategori');
  }

  function openDeleteCategoryModal(btn) {
    document.getElementById('form-hapus-kategori').action = btn.dataset.url;
    document.getElementById('hapus-cat-name').textContent = btn.dataset.name || '';
    openModal('modal-hapus-kategori');
  }
</script>
@endpush