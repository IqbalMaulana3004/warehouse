@extends('layouts.app')

@section('title', 'Daftar Semua Barang — WH 009')
@section('breadcrumb_group', 'Inventori')
@section('breadcrumb_title', 'Daftar Semua Barang')

@section('topbar_action')
  <button
    type="button"
    onclick="openModal('modal-tambah-barang')"
    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors whitespace-nowrap"
  >
    + Tambah Barang
  </button>
@endsection

@section('content')
<div class="space-y-6">
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-[var(--text-primary)]">
        Daftar Semua Barang (Master Stock)
      </h1>
      <p class="text-sm text-[var(--text-secondary)] mt-1">
        Total = Stock + Inbound - Outbound - Defect - Transfer
      </p>
    </div>

    <div class="inline-flex items-center p-1 rounded-lg bg-[var(--bg-subtle)] self-start">
      <a href="{{ url('/inventori/barang') }}" class="px-3 py-1.5 rounded-md text-xs font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs">Daftar Barang</a>
      <a href="{{ url('/inventori/stok') }}" class="px-3 py-1.5 rounded-md text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]">Stok (In/Out/Defect)</a>
      <a href="{{ url('/inventori/kategori') }}" class="px-3 py-1.5 rounded-md text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]">Kategori</a>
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

  {{-- Filter & Pencarian --}}
  <form method="GET" action="{{ route('items.index') }}" class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <input
      type="search"
      name="q"
      value="{{ request('q') }}"
      placeholder="Cari Code ID atau Item Description..."
      class="w-full max-w-md px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] text-[var(--text-primary)] focus:outline-none focus:border-[var(--accent-primary)]"
    />
    <div class="flex flex-wrap items-center gap-2.5">
      <select name="category_id" onchange="this.form.submit()" class="px-3 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
        <option value="">Semua Kategori</option>
        @foreach($categories ?? [] as $cat)
          <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
      </select>

      <select name="status" onchange="this.form.submit()" class="px-3 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
        <option value="">Semua Status</option>
        <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
        <option value="menipis" {{ request('status') === 'menipis' ? 'selected' : '' }}>Menipis</option>
        <option value="kosong" {{ request('status') === 'kosong' ? 'selected' : '' }}>Stok 0</option>
      </select>

      <button type="submit" class="px-4 py-2 rounded-lg text-xs font-medium bg-[var(--accent-primary)] text-white hover:bg-[var(--accent-hover)]">Filter</button>
    </div>
  </form>

  {{-- Tabel Master Stock --}}
  <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
            <th class="py-3 px-4 text-center w-12">No</th>
            <th class="py-3 px-3">Code ID</th>
            <th class="py-3 px-4">Item Description</th>
            <th class="py-3 px-3">Kategori</th>
            <th class="py-3 px-3 text-right">Stock</th>
            <th class="py-3 px-3 text-right">Inbound</th>
            <th class="py-3 px-3 text-right">Outbound</th>
            <th class="py-3 px-3 text-right">Defect</th>
            <th class="py-3 px-3 text-right">Transfer</th>
            <th class="py-3 px-4 text-right">Total</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
          @forelse($items ?? [] as $index => $item)
            @php
              $total = (int) ($item->total_stock ?? 0);
              $minStock = (int) ($item->min_stock ?? 5);
            @endphp
            <tr class="hover:bg-[var(--bg-subtle)]/45">
              <td class="py-3 px-4 text-center font-mono-tabular text-xs text-[var(--text-muted)]">{{ $index + 1 }}</td>
              <td class="py-3 px-3 font-mono-tabular text-xs font-semibold text-[var(--text-secondary)]">{{ $item->code_id }}</td>
              <td class="py-3 px-4 font-medium text-[var(--text-primary)]">
                {{ $item->description }}
                <span class="text-xs font-normal text-[var(--text-muted)]">({{ $item->unit }})</span>
              </td>
              <td class="py-3 px-3 text-xs text-[var(--text-secondary)]">{{ $item->category_name }}</td>
              <td class="py-3 px-3 text-right font-mono-tabular">{{ $item->opening_stock }}</td>
              <td class="py-3 px-3 text-right font-mono-tabular text-emerald-700">{{ $item->inbound_qty }}</td>
              <td class="py-3 px-3 text-right font-mono-tabular text-amber-700">{{ $item->outbound_qty }}</td>
              <td class="py-3 px-3 text-right font-mono-tabular text-red-700">{{ $item->defect_qty }}</td>
              <td class="py-3 px-3 text-right font-mono-tabular">{{ $item->transfer_qty }}</td>
              <td class="py-3 px-4 text-right font-mono-tabular font-bold">{{ $total }}</td>
              <td class="py-3 px-4 text-xs font-medium {{ $total > $minStock ? 'text-emerald-700' : ($total > 0 ? 'text-amber-700' : 'text-[var(--text-muted)]') }}">
                {{ $total > $minStock ? 'Tersedia' : ($total > 0 ? 'Menipis' : 'Stok 0') }}
              </td>
              <td class="py-3 px-4 text-right whitespace-nowrap space-x-2">
                <button
                  type="button"
                  onclick="openEditItemModal(this)"
                  data-url="{{ route('items.update', $item->id) }}"
                  data-code-id="{{ $item->code_id }}"
                  data-description="{{ $item->description }}"
                  data-category-id="{{ $item->category_id }}"
                  data-unit="{{ $item->unit }}"
                  data-opening-stock="{{ $item->opening_stock }}"
                  data-transfer-qty="{{ $item->transfer_qty }}"
                  data-min-stock="{{ $item->min_stock }}"
                  class="text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--accent-primary)]"
                >
                  Ubah
                </button>
                <button
                  type="button"
                  onclick="openDeleteItemModal(this)"
                  data-url="{{ route('items.destroy', $item->id) }}"
                  data-name="{{ $item->code_id }} - {{ $item->description }}"
                  class="text-xs font-medium text-[var(--text-muted)] hover:text-red-700"
                >
                  Hapus
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="12" class="py-8 px-4 text-center text-sm text-[var(--text-secondary)]">
                Belum ada data barang yang sesuai. Klik <strong>+ Tambah Barang</strong> untuk menambahkan data baru.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('modals')
{{-- Modal Tambah Barang --}}
<div id="modal-tambah-barang" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-lg bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Tambah Master Barang</h2>
      <button type="button" onclick="closeModal('modal-tambah-barang')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form method="POST" action="{{ route('items.store') }}" class="p-6 space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Code ID</label>
          <input name="code_id" type="text" required maxlength="20" placeholder="1031" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Item Description</label>
          <input name="description" type="text" required maxlength="150" placeholder="Contoh: Sunmi P2" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Kategori</label>
          <select name="category_id" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories ?? [] as $cat)
              <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Satuan</label>
          <input name="unit" type="text" required value="Unit" maxlength="30" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Stock Awal</label>
          <input name="opening_stock" type="number" min="0" value="0" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Transfer</label>
          <input name="transfer_qty" type="number" min="0" value="0" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Min. Stok</label>
          <input name="min_stock" type="number" min="0" value="5" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
      </div>

      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-tambah-barang')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Ubah Barang --}}
<div id="modal-edit-barang" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-lg bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Ubah Master Barang</h2>
      <button type="button" onclick="closeModal('modal-edit-barang')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form id="form-edit-barang" method="POST" action="" class="p-6 space-y-4">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Code ID</label>
          <input id="edit-item-code" name="code_id" type="text" required maxlength="20" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Item Description</label>
          <input id="edit-item-desc" name="description" type="text" required maxlength="150" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Kategori</label>
          <select id="edit-item-cat" name="category_id" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]">
            @foreach($categories ?? [] as $cat)
              <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Satuan</label>
          <input id="edit-item-unit" name="unit" type="text" required maxlength="30" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Stock Awal</label>
          <input id="edit-item-opening" name="opening_stock" type="number" min="0" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Transfer</label>
          <input id="edit-item-transfer" name="transfer_qty" type="number" min="0" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Min. Stok</label>
          <input id="edit-item-min" name="min_stock" type="number" min="0" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]" />
        </div>
      </div>

      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-edit-barang')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">Perbarui</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Konfirmasi Hapus Barang --}}
<div id="modal-hapus-barang" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-sm bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg p-6 space-y-4">
    <h2 class="text-base font-semibold text-[var(--text-primary)]">Hapus Barang?</h2>
    <p class="text-sm text-[var(--text-secondary)]">
      Anda yakin ingin menghapus <strong id="hapus-item-name" class="text-[var(--text-primary)]"></strong>? Barang yang sudah memiliki riwayat Inbound, Outbound, atau Defect tidak dapat dihapus.
    </p>
    <form id="form-hapus-barang" method="POST" action="" class="flex justify-end gap-3 pt-2">
      @csrf
      @method('DELETE')
      <button type="button" onclick="closeModal('modal-hapus-barang')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
      <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-red-600 hover:bg-red-700">Ya, Hapus</button>
    </form>
  </div>
</div>
@endpush

@push('scripts')
<script>
  function openEditItemModal(btn) {
    document.getElementById('form-edit-barang').action = btn.dataset.url;
    document.getElementById('edit-item-code').value = btn.dataset.codeId || '';
    document.getElementById('edit-item-desc').value = btn.dataset.description || '';
    document.getElementById('edit-item-cat').value = btn.dataset.categoryId || '';
    document.getElementById('edit-item-unit').value = btn.dataset.unit || 'Unit';
    document.getElementById('edit-item-opening').value = btn.dataset.openingStock || 0;
    document.getElementById('edit-item-transfer').value = btn.dataset.transferQty || 0;
    document.getElementById('edit-item-min').value = btn.dataset.minStock || 5;
    openModal('modal-edit-barang');
  }

  function openDeleteItemModal(btn) {
    document.getElementById('form-hapus-barang').action = btn.dataset.url;
    document.getElementById('hapus-item-name').textContent = btn.dataset.name || '';
    openModal('modal-hapus-barang');
  }
</script>
@endpush