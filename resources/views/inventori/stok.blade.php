@extends('layouts.app')

@section('title', 'Stok Inbound, Outbound BASTB & Defect — WH 009')
@section('breadcrumb_group', 'Inventori')
@section('breadcrumb_title', 'Stok (Inbound / Outbound / Defect)')

@section('topbar_action')
  @php $tab = $tab ?? request('tab', 'inbound'); @endphp
  @if($tab === 'inbound')
    <button type="button" onclick="openModal('modal-tambah-inbound')" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors whitespace-nowrap">
      + Catat Inbound
    </button>
  @elseif($tab === 'outbound')
    <button type="button" onclick="openModal('modal-tambah-outbound')" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors whitespace-nowrap">
      + Catat Outbound BASTB
    </button>
  @elseif($tab === 'defect')
    <button type="button" onclick="openModal('modal-tambah-defect')" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors whitespace-nowrap">
      + Catat Defect
    </button>
  @else
    <button type="button" onclick="openModal('modal-tambah-opname')" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors whitespace-nowrap">
      + Catat Opname
    </button>
  @endif
@endsection

@section('content')
@php $tab = $tab ?? request('tab', 'inbound'); @endphp
<div class="space-y-6">
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-[var(--text-primary)]">
        Stok Operasional: Inbound, Outbound BASTB & Defect
      </h1>
      <p class="text-sm text-[var(--text-secondary)] mt-1">
        Catatan barang masuk, barang keluar beserta dokumen BASTB, barang rusak (Defect), dan Stock Opname.
      </p>
    </div>

    <div class="inline-flex items-center p-1 rounded-lg bg-[var(--bg-subtle)] self-start">
      <a href="{{ url('/inventori/barang') }}" class="px-3 py-1.5 rounded-md text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]">Daftar Barang</a>
      <a href="{{ url('/inventori/stok') }}" class="px-3 py-1.5 rounded-md text-xs font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs">Stok (In/Out/Defect)</a>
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

  {{-- Tab Switcher & Filter --}}
  <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-4 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
    <div class="inline-flex items-center p-1 rounded-lg bg-[var(--bg-subtle)] overflow-x-auto max-w-full">
      <a href="{{ route('stock.index', ['tab' => 'inbound']) }}" class="px-3 py-1.5 rounded-md text-xs whitespace-nowrap {{ $tab === 'inbound' ? 'font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs' : 'font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}">Inbound</a>
      <a href="{{ route('stock.index', ['tab' => 'outbound']) }}" class="px-3 py-1.5 rounded-md text-xs whitespace-nowrap {{ $tab === 'outbound' ? 'font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs' : 'font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}">Outbound & BASTB</a>
      <a href="{{ route('stock.index', ['tab' => 'defect']) }}" class="px-3 py-1.5 rounded-md text-xs whitespace-nowrap {{ $tab === 'defect' ? 'font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs' : 'font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}">Defect</a>
      <a href="{{ route('stock.index', ['tab' => 'opname']) }}" class="px-3 py-1.5 rounded-md text-xs whitespace-nowrap {{ $tab === 'opname' ? 'font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs' : 'font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}">Stock Opname</a>
    </div>

    <form method="GET" action="{{ route('stock.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1 xl:justify-end">
      <input type="hidden" name="tab" value="{{ $tab }}" />
      <input
        type="search"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari barang, SN/MSISDN, TO Lokal, atau No. Doc..."
        class="w-full sm:w-64 px-3.5 py-1.5 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] text-[var(--text-primary)] focus:outline-none focus:border-[var(--accent-primary)]"
      />
      @if($tab === 'outbound')
        <select name="bastb_id" onchange="this.form.submit()" class="px-3 py-1.5 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
          <option value="">Semua BASTB</option>
          @foreach($bastbList ?? [] as $b)
            <option value="{{ $b->id }}" {{ request('bastb_id') == $b->id ? 'selected' : '' }}>{{ $b->bastb_no }}</option>
          @endforeach
        </select>
      @elseif($tab === 'opname')
        <select name="periode" onchange="this.form.submit()" class="px-3 py-1.5 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
          <option value="">Semua Periode</option>
          @foreach($periodeList ?? [] as $per)
            <option value="{{ $per }}" {{ request('periode') === $per ? 'selected' : '' }}>{{ $per }}</option>
          @endforeach
        </select>
      @endif
      <button type="submit" class="px-3.5 py-1.5 rounded-lg text-xs font-medium border border-[var(--border-hairline)] bg-[var(--bg-canvas)] hover:bg-[var(--bg-subtle)]">
        Cari
      </button>
    </form>
  </div>

  {{-- TAB 1: INBOUND --}}
  @if($tab === 'inbound')
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
              <th class="py-3 px-4">No</th>
              <th class="py-3 px-3">Date</th>
              <th class="py-3 px-3">Code ID</th>
              <th class="py-3 px-4">Item Description</th>
              <th class="py-3 px-3 text-right">Stok Gudang</th>
              <th class="py-3 px-4">Device Status</th>
              <th class="py-3 px-4">Batch / Box</th>
              <th class="py-3 px-4">SN / MSISDN</th>
              <th class="py-3 px-4">IMEI / ICCID</th>
              <th class="py-3 px-4">Location</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($inbounds ?? [] as $idx => $row)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-muted)]">{{ $idx + 1 }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs whitespace-nowrap">{{ $row->inbound_date }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs font-semibold">{{ $row->item->code_id ?? '-' }}</td>
                <td class="py-3 px-4 font-medium">{{ $row->item->description ?? '-' }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular font-semibold">
                  {{ $row->remaining_qty }}
                  @if($row->remaining_qty < $row->qty)
                    <span class="text-xs font-normal text-[var(--text-muted)]">/ {{ $row->qty }}</span>
                  @endif
                </td>
                <td class="py-3 px-4 text-xs font-medium {{ $row->device_status === 'Ready' ? 'text-emerald-700' : ($row->device_status === 'Broken' ? 'text-red-700' : 'text-amber-700') }}">
                  {{ $row->device_status }}
                </td>
                <td class="py-3 px-4 text-xs text-[var(--text-secondary)]">
                  {{ trim(($row->batch ?: '') . ($row->no_box ? ' / Box ' . $row->no_box : '')) ?: '-' }}
                </td>
                <td class="py-3 px-4 font-mono-tabular text-xs">{{ $row->sn_msisdn ?: '-' }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-muted)]">{{ $row->imei_iccid ?: '-' }}</td>
                <td class="py-3 px-4 text-xs">{{ $row->location }}</td>
                <td class="py-3 px-4 text-right whitespace-nowrap space-x-2">
                  <button
                    type="button"
                    onclick="openEditInboundModal(this)"
                    data-url="{{ Route::has('inbound.update') ? route('inbound.update', $row->id) : url('/inventori/inbound/' . $row->id) }}"
                    data-date="{{ $row->inbound_date }}"
                    data-item-id="{{ $row->item_id }}"
                    data-qty="{{ $row->qty }}"
                    data-remaining="{{ $row->remaining_qty }}"
                    data-status="{{ $row->device_status }}"
                    data-batch="{{ $row->batch }}"
                    data-box="{{ $row->no_box }}"
                    data-sn="{{ $row->sn_msisdn }}"
                    data-imei="{{ $row->imei_iccid }}"
                    data-anydesk="{{ $row->anydesk }}"
                    data-remarks="{{ $row->remarks }}"
                    class="text-xs font-medium text-[var(--accent-primary)] hover:underline"
                  >
                    Ubah
                  </button>
                  <form method="POST" action="{{ route('inbound.destroy', $row->id) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-[var(--text-muted)] hover:text-red-700">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="11" class="py-8 px-4 text-center text-sm text-[var(--text-secondary)]">Belum ada catatan Inbound.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- TAB 2: OUTBOUND & BASTB --}}
  @elseif($tab === 'outbound')
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
              <th class="py-3 px-4">No</th>
              <th class="py-3 px-3">Date</th>
              <th class="py-3 px-3">Code ID</th>
              <th class="py-3 px-4">Item Description</th>
              <th class="py-3 px-3 text-right">Qty</th>
              <th class="py-3 px-4">SN / MSISDN</th>
              <th class="py-3 px-4">Project ID</th>
              <th class="py-3 px-4">TO Lokal</th>
              <th class="py-3 px-4">City</th>
              <th class="py-3 px-4">BASTB</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($outbounds ?? [] as $idx => $row)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-muted)]">{{ $idx + 1 }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs whitespace-nowrap">{{ $row->outbound_date }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs font-semibold">{{ $row->item->code_id ?? '-' }}</td>
                <td class="py-3 px-4 font-medium">{{ $row->item->description ?? '-' }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular font-semibold">{{ $row->qty }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs">{{ $row->sn_msisdn ?: '-' }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs">{{ $row->bastb->project_id ?? '-' }}</td>
                <td class="py-3 px-4 text-xs font-medium">{{ $row->bastb->to_lokal ?? '-' }}</td>
                <td class="py-3 px-4 text-xs">{{ $row->bastb->city ?? '-' }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs font-semibold text-[var(--accent-primary)] whitespace-nowrap">
                  @if($row->bastb)
                    <a href="{{ route('bastb.show', $row->bastb->id) }}" class="hover:underline">{{ $row->bastb->bastb_no }}</a>
                  @else
                    -
                  @endif
                </td>
                <td class="py-3 px-4 text-right">
                  <form method="POST" action="{{ route('outbound.destroy', $row->id) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-[var(--text-muted)] hover:text-red-700">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="11" class="py-8 px-4 text-center text-sm text-[var(--text-secondary)]">Belum ada catatan Outbound.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- TAB 3: DEFECT --}}
  @elseif($tab === 'defect')
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
              <th class="py-3 px-4">No</th>
              <th class="py-3 px-3">Date</th>
              <th class="py-3 px-4">No. Doc (Autonumber)</th>
              <th class="py-3 px-3">Code ID</th>
              <th class="py-3 px-4">Item Description</th>
              <th class="py-3 px-3 text-right">Stok Gudang</th>
              <th class="py-3 px-4">Serial Number</th>
              <th class="py-3 px-4">Device Status</th>
              <th class="py-3 px-4">Location</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($defects ?? [] as $idx => $row)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-muted)]">{{ $idx + 1 }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs whitespace-nowrap">{{ $row->defect_date }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs font-medium whitespace-nowrap">{{ $row->no_doc }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs font-semibold">{{ $row->item->code_id ?? '-' }}</td>
                <td class="py-3 px-4 font-medium">{{ $row->item->description ?? '-' }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular font-semibold">
                  {{ $row->remaining_qty }}
                  @if($row->remaining_qty < $row->qty)
                    <span class="text-xs font-normal text-[var(--text-muted)]">/ {{ $row->qty }}</span>
                  @endif
                </td>
                <td class="py-3 px-4 font-mono-tabular text-xs">{{ $row->serial_number ?: '-' }}</td>
                <td class="py-3 px-4 text-xs font-medium text-red-700">{{ $row->device_status }}</td>
                <td class="py-3 px-4 text-xs">{{ $row->location }}</td>
                <td class="py-3 px-4 text-right">
                  <form method="POST" action="{{ route('defect.destroy', $row->id) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-[var(--text-muted)] hover:text-red-700">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="py-8 px-4 text-center text-sm text-[var(--text-secondary)]">Belum ada catatan Defect.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- TAB 4: STOCK OPNAME (GABUNGAN INBOUND + DEFECT) --}}
  @else
    @php
      $warehouseOpnameCount = ($warehouseOpnameItems ?? collect())->count();
    @endphp
    <div class="space-y-6">
      {{-- Bagian 1: Daftar Otomatis Stok Aktif Gudang (Inbound + Defect) --}}
      <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[var(--border-hairline)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h2 class="text-base font-semibold text-[var(--text-primary)]">
              Daftar Barang Gudang Siap Opname (Inbound + Defect)
            </h2>
            <p class="text-xs text-[var(--text-muted)] mt-0.5">
              Otomatis menampilkan semua barang aktif di Inbound dan Defect ({{ $warehouseOpnameCount }} baris).
            </p>
          </div>
          <button
            type="button"
            onclick="openModal('modal-sync-opname')"
            {{ $warehouseOpnameCount === 0 ? 'disabled' : '' }}
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap self-start sm:self-auto"
          >
            Simpan Semua ke Opname Periode Ini
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
                <th class="py-3 px-4">No</th>
                <th class="py-3 px-3">Sumber</th>
                <th class="py-3 px-3">Code ID</th>
                <th class="py-3 px-4">Item Description</th>
                <th class="py-3 px-4">SN / MSISDN</th>
                <th class="py-3 px-4">IMEI / ICCID</th>
                <th class="py-3 px-3 text-right">Qty</th>
                <th class="py-3 px-4">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
              @forelse($warehouseOpnameItems ?? [] as $idx => $row)
                <tr class="hover:bg-[var(--bg-subtle)]/45">
                  <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-muted)]">{{ $idx + 1 }}</td>
                  <td class="py-3 px-3 text-xs font-medium {{ $row->source_type === 'defect' ? 'text-red-700' : 'text-[var(--accent-primary)]' }}">
                    {{ $row->source_type === 'defect' ? 'Defect' : 'Inbound' }}
                  </td>
                  <td class="py-3 px-3 font-mono-tabular text-xs font-semibold">{{ $row->code_id }}</td>
                  <td class="py-3 px-4 font-medium">{{ $row->description }}</td>
                  <td class="py-3 px-4 font-mono-tabular text-xs">{{ $row->sn_msisdn ?: '-' }}</td>
                  <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-muted)]">{{ $row->imei_iccid ?: '-' }}</td>
                  <td class="py-3 px-3 text-right font-mono-tabular font-semibold">{{ $row->qty }}</td>
                  <td class="py-3 px-4 text-xs font-medium {{ $row->status === 'Broken' ? 'text-red-700' : ($row->status === 'Ready' ? 'text-emerald-700' : 'text-amber-700') }}">
                    {{ $row->status }}
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="py-6 px-4 text-center text-sm text-[var(--text-secondary)]">
                    Belum ada barang aktif di Inbound maupun Defect.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      {{-- Bagian 2: Arsip & Hasil Stock Opname Tersimpan --}}
      <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[var(--border-hairline)]">
          <h2 class="text-base font-semibold text-[var(--text-primary)]">Hasil Stock Opname Tersimpan</h2>
          <p class="text-xs text-[var(--text-muted)] mt-0.5">Rekap opname per periode beserta PASS, PIC, dan keterangan kondisi fisik.</p>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
                <th class="py-3 px-4">Item</th>
                <th class="py-3 px-3">Sumber</th>
                <th class="py-3 px-4">SN / MSISDN</th>
                <th class="py-3 px-4">IMEI / ICCID</th>
                <th class="py-3 px-3 text-right">Qty</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4">PASS</th>
                <th class="py-3 px-4">PIC</th>
                <th class="py-3 px-4">Lokasi WH</th>
                <th class="py-3 px-4">Tanggal Opname</th>
                <th class="py-3 px-4">Periode</th>
                <th class="py-3 px-4">Keterangan</th>
                <th class="py-3 px-4 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
              @forelse($opnames ?? [] as $row)
                <tr class="hover:bg-[var(--bg-subtle)]/45">
                  <td class="py-3 px-4 font-medium">{{ $row->item->description ?? '-' }}</td>
                  <td class="py-3 px-3 text-xs capitalize text-[var(--text-secondary)]">{{ $row->source_type ?? 'manual' }}</td>
                  <td class="py-3 px-4 font-mono-tabular text-xs">{{ $row->sn_msisdn ?: '-' }}</td>
                  <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-muted)]">{{ $row->imei_iccid ?: '-' }}</td>
                  <td class="py-3 px-3 text-right font-mono-tabular font-semibold">{{ $row->qty }}</td>
                  <td class="py-3 px-4 text-xs font-medium {{ $row->status === 'Broken' ? 'text-red-700' : 'text-emerald-700' }}">{{ $row->status }}</td>
                  <td class="py-3 px-4 text-xs text-[var(--text-secondary)]">{{ $row->pass_email ?: '-' }}</td>
                  <td class="py-3 px-4 text-xs">{{ $row->pic }}</td>
                  <td class="py-3 px-4 text-xs">{{ $row->lokasi_wh }}</td>
                  <td class="py-3 px-4 font-mono-tabular text-xs whitespace-nowrap">{{ $row->opname_date }}</td>
                  <td class="py-3 px-4 text-xs">{{ $row->periode }}</td>
                  <td class="py-3 px-4 text-xs text-[var(--text-secondary)]">{{ $row->keterangan ?: '-' }}</td>
                  <td class="py-3 px-4 text-right whitespace-nowrap space-x-2">
                    <button
                      type="button"
                      onclick="openEditOpnameModal(this)"
                      data-url="{{ route('opname.update', $row->id) }}"
                      data-qty="{{ $row->qty }}"
                      data-status="{{ $row->status }}"
                      data-pass="{{ $row->pass_email }}"
                      data-pic="{{ $row->pic }}"
                      data-lokasi="{{ $row->lokasi_wh }}"
                      data-date="{{ $row->opname_date }}"
                      data-periode="{{ $row->periode }}"
                      data-keterangan="{{ $row->keterangan }}"
                      class="text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--accent-primary)]"
                    >
                      Ubah
                    </button>
                    <form method="POST" action="{{ route('opname.destroy', $row->id) }}" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="text-xs font-medium text-[var(--text-muted)] hover:text-red-700">Hapus</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="13" class="py-8 px-4 text-center text-sm text-[var(--text-secondary)]">
                    Belum ada arsip Stock Opname. Klik <strong>Simpan Semua ke Opname Periode Ini</strong> di atas untuk menyimpan daftar Inbound & Defect.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @endif
</div>
@endsection

@push('modals')
{{-- Modal Catat Inbound --}}
<div id="modal-tambah-inbound" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-lg bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Catat Inbound (Barang Masuk)</h2>
      <button type="button" onclick="closeModal('modal-tambah-inbound')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form method="POST" action="{{ route('inbound.store') }}" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
      @csrf
      <div class="p-3 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
          <p class="text-xs font-semibold text-[var(--text-primary)]">Isi SN / Nomor / IMEI / ICCID Otomatis</p>
          <p class="text-[11px] text-[var(--text-secondary)]">Pilih Baca Foto, Scan QR Code, atau Scan Barcode tanpa mengetik manual.</p>
        </div>
        <button
          type="button"
          onclick="openSmartScanner('inbound')"
          class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-[var(--accent-soft)] text-[var(--accent-primary)] border border-[var(--accent-primary)]/30 hover:bg-[var(--accent-primary)] hover:text-white transition-colors whitespace-nowrap shrink-0"
        >
          Scan Foto / QR / Barcode
        </button>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Tanggal Masuk</label>
          <input name="inbound_date" type="date" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Qty</label>
          <input name="qty" type="number" min="1" required value="1" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
      </div>

      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Barang (Code ID)</label>
        <select id="inbound-item-select" name="item_id" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
          <option value="">-- Pilih Barang --</option>
          @foreach($items ?? [] as $it)
            <option value="{{ $it->id }}" data-desc="{{ $it->description }}">{{ $it->code_id }} — {{ $it->description }}</option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Device Status</label>
          <select name="device_status" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <option value="Ready">Ready</option>
            <option value="Penarikan">Penarikan</option>
            <option value="Broken">Broken (Otomatis masuk Defect)</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Batch</label>
          <input name="batch" type="text" maxlength="50" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">No. Box</label>
          <input name="no_box" type="text" maxlength="50" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">SN / MSISDN</label>
          <input id="inbound-sn" name="sn_msisdn" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">IMEI / ICCID</label>
          <input id="inbound-imei" name="imei_iccid" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Anydesk</label>
          <input name="anydesk" type="text" maxlength="50" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Remarks</label>
          <input name="remarks" type="text" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>

      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-tambah-inbound')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">Simpan Inbound</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Ubah Inbound --}}
<div id="modal-edit-inbound" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-lg bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Ubah Data Inbound</h2>
      <button type="button" onclick="closeModal('modal-edit-inbound')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form id="form-edit-inbound" method="POST" action="" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
      @csrf
      @method('PUT')

      <div class="p-3 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div>
          <p class="text-xs font-semibold text-[var(--text-primary)]">Perbaiki SN / Nomor / IMEI via Scan</p>
          <p class="text-[11px] text-[var(--text-secondary)]">Gunakan Foto, QR Code, atau Barcode jika sebelumnya salah input.</p>
        </div>
        <button
          type="button"
          onclick="openSmartScanner('inbound-edit')"
          class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-[var(--accent-soft)] text-[var(--accent-primary)] border border-[var(--accent-primary)]/30 hover:bg-[var(--accent-primary)] hover:text-white transition-colors whitespace-nowrap shrink-0"
        >
          Scan Ulang
        </button>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Tanggal Masuk</label>
          <input id="edit-inb-date" name="inbound_date" type="date" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Total Qty Masuk</label>
          <input id="edit-inb-qty" name="qty" type="number" min="1" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
          <p id="edit-inb-qty-hint" class="mt-1 text-[11px] text-[var(--text-muted)]"></p>
        </div>
      </div>

      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Barang (Code ID)</label>
        <select id="edit-inb-item" name="item_id" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
          <option value="">-- Pilih Barang --</option>
          @foreach($items ?? [] as $it)
            <option value="{{ $it->id }}" data-desc="{{ $it->description }}">{{ $it->code_id }} — {{ $it->description }}</option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Device Status</label>
          <select id="edit-inb-status" name="device_status" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <option value="Ready">Ready</option>
            <option value="Penarikan">Penarikan</option>
            <option value="Broken">Broken (Otomatis masuk Defect)</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Batch</label>
          <input id="edit-inb-batch" name="batch" type="text" maxlength="50" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">No. Box</label>
          <input id="edit-inb-box" name="no_box" type="text" maxlength="50" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">SN / MSISDN</label>
          <input id="edit-inb-sn" name="sn_msisdn" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">IMEI / ICCID</label>
          <input id="edit-inb-imei" name="imei_iccid" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Anydesk</label>
          <input id="edit-inb-anydesk" name="anydesk" type="text" maxlength="50" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Remarks</label>
          <input id="edit-inb-remarks" name="remarks" type="text" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>

      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-edit-inbound')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Catat Outbound & BASTB --}}
<div id="modal-tambah-outbound" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-lg bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Catat Outbound & BASTB</h2>
      <button type="button" onclick="closeModal('modal-tambah-outbound')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form method="POST" action="{{ route('outbound.store') }}" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
      @csrf
      @php
        $hasAvailableStock = ($availableInboundSources ?? collect())->isNotEmpty() || ($availableDefectSources ?? collect())->isNotEmpty();
      @endphp

      @if(!$hasAvailableStock)
        <div class="px-4 py-3 rounded-lg border border-amber-200 bg-amber-50 text-amber-800 text-xs">
          Belum ada barang tersedia di <strong>Inbound</strong> maupun <strong>Defect</strong>. Tambahkan barang ke Inbound atau Defect terlebih dahulu sebelum membuat Outbound.
        </div>
      @else
        <div class="p-3 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
          <div>
            <p class="text-xs font-semibold text-[var(--text-primary)]">Cari Stok Gudang via Scan</p>
            <p class="text-[11px] text-[var(--text-secondary)]">Scan SN (Sunmi), Nomor/ICCID (SIM Card), atau SN/IMEI (Hub) untuk memilih otomatis.</p>
          </div>
          <button
            type="button"
            onclick="openSmartScanner('outbound')"
            class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-[var(--accent-soft)] text-[var(--accent-primary)] border border-[var(--accent-primary)]/30 hover:bg-[var(--accent-primary)] hover:text-white transition-colors whitespace-nowrap shrink-0"
          >
            Scan Cari Barang
          </button>
        </div>
      @endif

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Tanggal Keluar</label>
          <input name="outbound_date" type="date" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">No. BASTB</label>
          <input name="bastb_no" type="text" required maxlength="50" placeholder="BASTB NO. 001" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular uppercase" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Pilih Barang di Gudang (Inbound / Defect)</label>
          <select id="outbound-source-select" name="source" required onchange="fillOutboundSource(this)" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <option value="">-- Pilih dari Inbound / Defect --</option>
            @if(($availableInboundSources ?? collect())->isNotEmpty())
              <optgroup label="Dari Inbound (Siap Kirim)">
                @foreach($availableInboundSources as $src)
                  <option
                    value="inbound:{{ $src->id }}"
                    data-max="{{ $src->remaining_qty }}"
                    data-sn="{{ $src->sn_msisdn }}"
                    data-imei="{{ $src->imei_iccid }}"
                    data-desc="{{ $src->item->description ?? '' }}"
                    data-anydesk="{{ $src->anydesk }}"
                  >
                    [Inbound] {{ $src->item->code_id ?? '-' }} — {{ $src->item->description ?? '-' }} | SN: {{ $src->sn_msisdn ?: '-' }}@if($src->imei_iccid) | IMEI/CCID: {{ $src->imei_iccid }}@endif (Sisa: {{ $src->remaining_qty }})
                  </option>
                @endforeach
              </optgroup>
            @endif
            @if(($availableDefectSources ?? collect())->isNotEmpty())
              <optgroup label="Dari Defect (Barang Rusak di Gudang)">
                @foreach($availableDefectSources as $src)
                  <option
                    value="defect:{{ $src->id }}"
                    data-max="{{ $src->remaining_qty }}"
                    data-sn="{{ $src->serial_number }}"
                    data-imei="{{ $src->inbound->imei_iccid ?? '' }}"
                    data-desc="{{ $src->item->description ?? '' }}"
                    data-anydesk=""
                  >
                    [Defect] {{ $src->item->code_id ?? '-' }} — {{ $src->item->description ?? '-' }} | SN: {{ $src->serial_number ?: '-' }} (Sisa: {{ $src->remaining_qty }})
                  </option>
                @endforeach
              </optgroup>
            @endif
          </select>
          <p id="outbound-scan-feedback" class="hidden mt-1.5 text-xs font-medium"></p>
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Qty Keluar</label>
          <input id="outbound-qty" name="qty" type="number" min="1" required value="1" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">SN / MSISDN</label>
          <input id="outbound-sn" name="sn_msisdn" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Project ID</label>
          <input name="project_id" type="text" maxlength="50" placeholder="AW637123001" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">TO Lokal (Penerima)</label>
          <input name="to_lokal" type="text" required maxlength="100" placeholder="Nama teknisi / penerima" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Kota Tujuan (City)</label>
          <input name="city" type="text" required maxlength="100" value="KOTA BANJARMASIN" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] uppercase" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Shipper</label>
          <input name="shipper" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">No. Resi</label>
          <input name="no_resi" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Anydesk</label>
          <input id="outbound-anydesk" name="anydesk" type="text" maxlength="50" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
      </div>

      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-tambah-outbound')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" {{ !$hasAvailableStock ? 'disabled' : '' }} class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] disabled:opacity-50 disabled:cursor-not-allowed">Simpan Outbound</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Catat Defect --}}
<div id="modal-tambah-defect" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-lg bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Catat Barang Rusak (Defect)</h2>
      <button type="button" onclick="closeModal('modal-tambah-defect')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form method="POST" action="{{ route('defect.store') }}" class="p-6 space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Ambil dari Barang Inbound (Opsional — mengubah status Ready → Broken)</label>
        <select id="defect-inbound-select" name="inbound_id" onchange="fillDefectSource(this)" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
          <option value="">-- Pilih dari Inbound Ready / Input Manual di bawah --</option>
          @foreach($availableInboundSources ?? [] as $src)
            <option
              value="{{ $src->id }}"
              data-item-id="{{ $src->item_id }}"
              data-sn="{{ $src->sn_msisdn }}"
              data-max="{{ $src->remaining_qty }}"
            >
              [{{ $src->device_status }}] {{ $src->item->code_id ?? '-' }} — {{ $src->item->description ?? '-' }} | SN: {{ $src->sn_msisdn ?: '-' }} (Sisa: {{ $src->remaining_qty }})
            </option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Tanggal Defect</label>
          <input name="defect_date" type="date" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Qty</label>
          <input id="defect-qty" name="qty" type="number" min="1" required value="1" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
      </div>

      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Barang (Code ID)</label>
        <select id="defect-item-select" name="item_id" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
          <option value="">-- Pilih Barang --</option>
          @foreach($items ?? [] as $it)
            <option value="{{ $it->id }}">{{ $it->code_id }} — {{ $it->description }}</option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Serial Number</label>
          <input id="defect-sn" name="serial_number" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Device Status</label>
          <select name="device_status" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <option value="Mati Total">Mati Total</option>
            <option value="OS Bermasalah">OS Bermasalah</option>
            <option value="Broken">Broken</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Keterangan (Opsional)</label>
        <input name="remarks" type="text" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
      </div>

      <p class="text-xs text-[var(--text-muted)]">Nomor dokumen Defect (<code>.../DEF-EFDOPS-WHBJM/...</code>) dibuat otomatis oleh sistem.</p>

      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-tambah-defect')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-red-600 hover:bg-red-700">Simpan Defect</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Catat Stock Opname --}}
<div id="modal-tambah-opname" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-lg bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Catat Stock Opname</h2>
      <button type="button" onclick="closeModal('modal-tambah-opname')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form method="POST" action="{{ route('opname.store') }}" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Tanggal Opname</label>
          <input name="opname_date" type="date" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Periode</label>
          <input name="periode" type="text" required maxlength="30" placeholder="Agustus" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Barang</label>
          <select name="item_id" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <option value="">-- Pilih Barang --</option>
            @foreach($items ?? [] as $it)
              <option value="{{ $it->id }}">{{ $it->code_id }} — {{ $it->description }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Qty</label>
          <input name="qty" type="number" min="1" required value="1" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">SN / MSISDN</label>
          <input name="sn_msisdn" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">IMEI / ICCID</label>
          <input name="imei_iccid" type="text" maxlength="100" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Status</label>
          <select name="status" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <option value="Ready">Ready</option>
            <option value="Broken">Broken</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">PIC</label>
          <input name="pic" type="text" required value="Iqbal Maulana" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Lokasi WH</label>
          <input name="lokasi_wh" type="text" required value="Kota Banjarmasin" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">PASS (Email)</label>
          <input name="pass_email" type="text" maxlength="150" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Keterangan</label>
          <input name="keterangan" type="text" placeholder="MATOT / BAT DROP / -" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>

      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-tambah-opname')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">Simpan Opname</button>
      </div>
    </form>
  </div>
</div>
{{-- Modal Generate Opname dari Semua Inbound & Defect --}}
<div id="modal-sync-opname" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-md bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Simpan Opname (Inbound + Defect)</h2>
      <button type="button" onclick="closeModal('modal-sync-opname')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form method="POST" action="{{ route('opname.sync') }}" class="p-6 space-y-4">
      @csrf
      <p class="text-xs text-[var(--text-secondary)]">
        Seluruh barang aktif di <strong>Inbound</strong> dan <strong>Defect</strong> akan otomatis dicatat ke Stock Opname untuk periode ini.
      </p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Tanggal Opname</label>
          <input name="opname_date" type="date" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Periode</label>
          <input name="periode" type="text" required maxlength="30" value="{{ date('F Y') }}" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">PIC</label>
          <input name="pic" type="text" required value="Iqbal Maulana" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Lokasi WH</label>
          <input name="lokasi_wh" type="text" required value="Kota Banjarmasin" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">PASS (Email Verifikator)</label>
        <input name="pass_email" type="text" maxlength="150" placeholder="contoh@perusahaan.co.id" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
      </div>
      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-sync-opname')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">Generate Opname</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Ubah Baris Stock Opname --}}
<div id="modal-edit-opname" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30">
  <div class="w-full max-w-md bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Ubah Hasil Stock Opname</h2>
      <button type="button" onclick="closeModal('modal-edit-opname')" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>
    <form id="form-edit-opname" method="POST" action="" class="p-6 space-y-4">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Tanggal Opname</label>
          <input id="edit-opn-date" name="opname_date" type="date" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Periode</label>
          <input id="edit-opn-periode" name="periode" type="text" required maxlength="30" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Qty</label>
          <input id="edit-opn-qty" name="qty" type="number" min="1" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Status</label>
          <select id="edit-opn-status" name="status" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <option value="Ready">Ready</option>
            <option value="Penarikan">Penarikan</option>
            <option value="Broken">Broken</option>
          </select>
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">PIC</label>
          <input id="edit-opn-pic" name="pic" type="text" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
        <div>
          <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Lokasi WH</label>
          <input id="edit-opn-lokasi" name="lokasi_wh" type="text" required class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
        </div>
      </div>
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">PASS (Email)</label>
        <input id="edit-opn-pass" name="pass_email" type="text" maxlength="150" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
      </div>
      <div>
        <label class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Keterangan</label>
        <input id="edit-opn-ket" name="keterangan" type="text" placeholder="MATOT / BAT DROP / -" class="w-full px-3.5 py-2 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]" />
      </div>
      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeModal('modal-edit-opname')" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Smart Scan (Baca Foto / Scan QR Code / Scan Barcode) --}}
<div id="modal-smart-scan" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/45">
  <div class="w-full max-w-xl bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl shadow-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
      <div>
        <h2 class="text-base font-semibold text-[var(--text-primary)]" id="smart-scan-title">Smart Scan Perangkat</h2>
        <p class="text-xs text-[var(--text-secondary)] mt-0.5">Pilih tipe perangkat dan metode baca: Barcode, QR Code, atau Foto Label.</p>
      </div>
      <button type="button" onclick="closeSmartScanner()" class="p-1.5 text-[var(--text-muted)] hover:text-[var(--text-primary)]">✕</button>
    </div>

    <div class="p-6 space-y-5 max-h-[82vh] overflow-y-auto">
      {{-- 1. Pilih Profil Perangkat --}}
      <div class="space-y-2">
        <label class="block text-xs font-semibold text-[var(--text-secondary)]">1. Tipe Perangkat yang Discan</label>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2" id="scan-device-buttons">
          <button type="button" data-device="auto" onclick="setScanDeviceType('auto')" class="scan-device-btn px-3 py-2 rounded-lg text-xs border border-[var(--border-hairline)] text-left">
            <span class="block font-semibold">Otomatis</span>
            <span class="block text-[11px] text-[var(--text-muted)]">Deteksi pola</span>
          </button>
          <button type="button" data-device="sunmi" onclick="setScanDeviceType('sunmi')" class="scan-device-btn px-3 py-2 rounded-lg text-xs border border-[var(--border-hairline)] text-left">
            <span class="block font-semibold">Sunmi / EDC</span>
            <span class="block text-[11px] text-[var(--text-muted)]">Scan SN</span>
          </button>
          <button type="button" data-device="simcard" onclick="setScanDeviceType('simcard')" class="scan-device-btn px-3 py-2 rounded-lg text-xs border border-[var(--border-hairline)] text-left">
            <span class="block font-semibold">SIM Card</span>
            <span class="block text-[11px] text-[var(--text-muted)]">Nomor + CCID</span>
          </button>
          <button type="button" data-device="hub" onclick="setScanDeviceType('hub')" class="scan-device-btn px-3 py-2 rounded-lg text-xs border border-[var(--border-hairline)] text-left">
            <span class="block font-semibold">Hub / Modem</span>
            <span class="block text-[11px] text-[var(--text-muted)]">SN + IMEI</span>
          </button>
        </div>
      </div>

      {{-- 2. Pilih Metode Scan --}}
      <div class="space-y-3">
        <label class="block text-xs font-semibold text-[var(--text-secondary)]">2. Pilih Metode Baca / Scan</label>
        <div class="grid grid-cols-3 p-1 rounded-lg bg-[var(--bg-subtle)] gap-1">
          <button type="button" data-scan-mode="barcode" onclick="setScanMode('barcode')" class="scan-mode-btn py-2 px-3 rounded-md text-xs font-medium transition-colors">
            Scan Barcode
          </button>
          <button type="button" data-scan-mode="qr" onclick="setScanMode('qr')" class="scan-mode-btn py-2 px-3 rounded-md text-xs font-medium transition-colors">
            Scan QR Code
          </button>
          <button type="button" data-scan-mode="photo" onclick="setScanMode('photo')" class="scan-mode-btn py-2 px-3 rounded-md text-xs font-medium transition-colors">
            Baca Foto (AI)
          </button>
        </div>

        {{-- Panel Kamera Live (Barcode & QR Code) --}}
        <div id="scan-panel-camera" class="space-y-3">
          <div class="rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] p-3 space-y-3">
            <div id="qr-reader-box" class="w-full min-h-[220px] rounded-lg overflow-hidden bg-slate-900/5 flex items-center justify-center text-xs text-[var(--text-muted)] text-center px-4">
              Klik "Nyalakan Kamera" untuk memindai langsung, atau unggah gambar barcode/QR.
            </div>
            <div id="qr-file-temp" class="hidden"></div>
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="btn-start-camera" onclick="startCameraScanner()" class="px-3.5 py-2 rounded-lg text-xs font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">
                  Nyalakan Kamera
                </button>
                <button type="button" id="btn-stop-camera" onclick="stopCameraScanner()" class="hidden px-3.5 py-2 rounded-lg text-xs font-medium border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-secondary)] hover:text-[var(--text-primary)]">
                  Matikan Kamera
                </button>
              </div>
              <label class="cursor-pointer px-3.5 py-2 rounded-lg text-xs font-medium border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-primary)] hover:border-[var(--accent-primary)]">
                Upload Gambar QR/Barcode
                <input id="scan-code-file" type="file" accept="image/*" class="hidden" onchange="scanCodeFromFile(this)" />
              </label>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <input
              id="scan-usb-input"
              type="text"
              placeholder="Atau arahkan scanner barcode USB di sini lalu tembak kode (Enter)..."
              onkeydown="if(event.key==='Enter'){ event.preventDefault(); parseScannedPayload(this.value); this.value=''; }"
              class="w-full px-3 py-2 text-xs rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]"
            />
          </div>
          <p class="text-[11px] text-[var(--text-muted)]" id="scan-camera-hint">
            Untuk SIM Card & Hub, Anda bisa scan barcode pertama (mis. SN/Nomor) lalu scan barcode kedua (IMEI/ICCID) secara berurutan sebelum klik Terapkan.
          </p>
        </div>

        {{-- Panel Baca Foto (OCR AI) --}}
        <div id="scan-panel-photo" class="hidden space-y-3">
          <div class="rounded-xl border border-dashed border-[var(--border-hairline)] bg-[var(--bg-canvas)] p-4 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <p class="text-xs font-semibold text-[var(--text-primary)]">Ambil / Unggah Foto Stiker Perangkat</p>
                <p class="text-[11px] text-[var(--text-secondary)]">Cocok untuk label Sunmi (SN), bungkus SIM Card (Nomor & ICCID), atau stiker Hub/Modem (SN & IMEI).</p>
              </div>
              <label class="cursor-pointer inline-flex items-center justify-center px-3.5 py-2 rounded-lg text-xs font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] shrink-0">
                Pilih / Ambil Foto
                <input id="scan-photo-file" type="file" accept="image/*" capture="environment" class="hidden" onchange="previewScanPhoto(this)" />
              </label>
            </div>

            <div id="scan-photo-preview-wrap" class="hidden space-y-3 pt-2 border-t border-[var(--border-hairline)]">
              <img id="scan-photo-preview" src="" alt="Preview Foto Perangkat" class="max-h-48 w-auto mx-auto rounded-lg border border-[var(--border-hairline)] object-contain" />
              <div class="flex justify-end">
                <button type="button" id="btn-read-photo" onclick="readPhotoWithAI()" class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]">
                  Baca Foto Sekarang
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Status / Error Scan --}}
      <div id="scan-status-box" class="hidden px-3.5 py-2.5 rounded-lg text-xs font-medium"></div>

      {{-- 3. Hasil Scan --}}
      <div class="p-4 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] space-y-3">
        <div class="flex items-center justify-between">
          <p class="text-xs font-semibold text-[var(--text-primary)]">3. Hasil Terbaca (Siap Diterapkan)</p>
          <button type="button" onclick="clearScanResults()" class="text-[11px] text-[var(--text-muted)] hover:text-red-600">Reset Hasil</button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-[11px] font-medium text-[var(--text-secondary)] mb-1" id="scan-label-sn">SN / Nomor (MSISDN)</label>
            <input id="scan-result-sn" type="text" placeholder="Hasil SN atau Nomor HP..." class="w-full px-3 py-2 text-sm rounded-lg bg-[var(--bg-surface)] border border-[var(--border-hairline)] font-mono-tabular" />
          </div>
          <div>
            <label class="block text-[11px] font-medium text-[var(--text-secondary)] mb-1" id="scan-label-imei">IMEI / ICCID</label>
            <input id="scan-result-imei" type="text" placeholder="Hasil IMEI atau CCID/ICCID..." class="w-full px-3 py-2 text-sm rounded-lg bg-[var(--bg-surface)] border border-[var(--border-hairline)] font-mono-tabular" />
          </div>
        </div>
      </div>

      <div class="pt-3 border-t border-[var(--border-hairline)] flex justify-end gap-3">
        <button type="button" onclick="closeSmartScanner()" class="px-4 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]">Tutup</button>
        <button type="button" onclick="applyScanResults()" class="px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]" id="btn-apply-scan">
          Terapkan ke Form
        </button>
      </div>
    </div>
  </div>
</div>
@endpush

@push('scripts')
<script>
  function loadHtml5QrcodeScript() {
    if (typeof Html5Qrcode !== 'undefined') return Promise.resolve(true);

    const sources = [
      "{{ asset('js/html5-qrcode.min.js') }}",
      "https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js",
      "https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"
    ];

    return new Promise(function (resolve) {
      let idx = 0;
      function tryNext() {
        if (typeof Html5Qrcode !== 'undefined') return resolve(true);
        if (idx >= sources.length) return resolve(false);
        const s = document.createElement('script');
        s.src = sources[idx++];
        s.onload = function () { resolve(typeof Html5Qrcode !== 'undefined'); };
        s.onerror = tryNext;
        document.head.appendChild(s);
      }
      tryNext();
    });
  }
</script>
<script>
  const SCAN_CSRF_TOKEN = "{{ csrf_token() }}";
  const SCAN_PHOTO_URL = "{{ route('scan.photo') }}";

  let scanTargetForm = 'inbound';
  let scanDeviceType = 'auto';
  let scanMode = 'barcode';
  let html5QrInstance = null;
  let cameraRunning = false;
  let lastScannedRaw = '';
  let lastScannedAt = 0;

  function fillOutboundSource(select) {
    const opt = select.options[select.selectedIndex];
    const qtyInput = document.getElementById('outbound-qty');
    const snInput = document.getElementById('outbound-sn');
    const anydeskInput = document.getElementById('outbound-anydesk');
    if (!opt || !opt.value) return;

    const maxQty = parseInt(opt.dataset.max || '1', 10);
    qtyInput.max = maxQty;
    if (parseInt(qtyInput.value || '1', 10) > maxQty) {
      qtyInput.value = maxQty;
    }
    snInput.value = opt.dataset.sn || '';
    anydeskInput.value = opt.dataset.anydesk || '';
  }

  function fillDefectSource(select) {
    const opt = select.options[select.selectedIndex];
    const itemSelect = document.getElementById('defect-item-select');
    const qtyInput = document.getElementById('defect-qty');
    const snInput = document.getElementById('defect-sn');

    if (!opt || !opt.value) {
      qtyInput.removeAttribute('max');
      return;
    }

    itemSelect.value = opt.dataset.itemId || '';
    snInput.value = opt.dataset.sn || '';
    const maxQty = parseInt(opt.dataset.max || '1', 10);
    qtyInput.max = maxQty;
    if (parseInt(qtyInput.value || '1', 10) > maxQty) {
      qtyInput.value = maxQty;
    }
  }

  function openEditInboundModal(btn) {
    const form = document.getElementById('form-edit-inbound');
    form.action = btn.dataset.url;

    const qty = parseInt(btn.dataset.qty || '1', 10);
    const remaining = parseInt(btn.dataset.remaining || String(qty), 10);
    const used = Math.max(0, qty - remaining);

    document.getElementById('edit-inb-date').value = btn.dataset.date || '';
    document.getElementById('edit-inb-item').value = btn.dataset.itemId || '';

    const qtyInput = document.getElementById('edit-inb-qty');
    qtyInput.value = qty;
    qtyInput.min = Math.max(1, used);
    document.getElementById('edit-inb-qty-hint').textContent = used > 0
      ? 'Minimal ' + used + ' unit (sudah keluar Outbound/Defect).'
      : 'Sisa di gudang: ' + remaining + ' unit.';

    document.getElementById('edit-inb-status').value = btn.dataset.status || 'Ready';
    document.getElementById('edit-inb-batch').value = btn.dataset.batch || '';
    document.getElementById('edit-inb-box').value = btn.dataset.box || '';
    document.getElementById('edit-inb-sn').value = btn.dataset.sn || '';
    document.getElementById('edit-inb-imei').value = btn.dataset.imei || '';
    document.getElementById('edit-inb-anydesk').value = btn.dataset.anydesk || '';
    document.getElementById('edit-inb-remarks').value = btn.dataset.remarks || '';
    openModal('modal-edit-inbound');
  }

  function openEditOpnameModal(btn) {
    document.getElementById('form-edit-opname').action = btn.dataset.url;
    document.getElementById('edit-opn-qty').value = btn.dataset.qty || 1;
    document.getElementById('edit-opn-status').value = btn.dataset.status || 'Ready';
    document.getElementById('edit-opn-pass').value = btn.dataset.pass || '';
    document.getElementById('edit-opn-pic').value = btn.dataset.pic || '';
    document.getElementById('edit-opn-lokasi').value = btn.dataset.lokasi || '';
    document.getElementById('edit-opn-date').value = btn.dataset.date || '';
    document.getElementById('edit-opn-periode').value = btn.dataset.periode || '';
    document.getElementById('edit-opn-ket').value = btn.dataset.keterangan || '';
    openModal('modal-edit-opname');
  }

  // ===== SMART SCANNER (FOTO OCR / QR CODE / BARCODE) =====
  function detectDeviceFromDescription(desc) {
    const text = (desc || '').toLowerCase();
    if (text.includes('sunmi') || text.includes('cuscapi') || text.includes('edc')) return 'sunmi';
    if (text.includes('sim') || text.includes('telkomsel') || text.includes('xl') || text.includes('indosat')) return 'simcard';
    if (text.includes('hub') || text.includes('modem') || text.includes('interceptor') || text.includes('router')) return 'hub';
    return 'auto';
  }

  function openSmartScanner(target) {
    scanTargetForm = target;
    clearScanResults();
    hideScanStatus();

    const titleEl = document.getElementById('smart-scan-title');
    const applyBtn = document.getElementById('btn-apply-scan');
    if (target === 'outbound') {
      titleEl.textContent = 'Scan Cari Barang Gudang (Outbound)';
      applyBtn.textContent = 'Cari & Pilih Barang';
    } else if (target === 'inbound-edit') {
      titleEl.textContent = 'Smart Scan Ubah Data Inbound';
      applyBtn.textContent = 'Terapkan ke Form Ubah';
    } else {
      titleEl.textContent = 'Smart Scan Input Inbound';
      applyBtn.textContent = 'Terapkan ke Form Inbound';
    }

    let guessedDevice = 'auto';
    if (target === 'inbound' || target === 'inbound-edit') {
      const selId = target === 'inbound-edit' ? 'edit-inb-item' : 'inbound-item-select';
      const sel = document.getElementById(selId);
      const opt = sel && sel.options[sel.selectedIndex];
      if (opt && opt.dataset.desc) {
        guessedDevice = detectDeviceFromDescription(opt.dataset.desc);
      }
    }

    setScanDeviceType(guessedDevice);
    setScanMode('barcode');
    openModal('modal-smart-scan');
  }

  function closeSmartScanner() {
    stopCameraScanner();
    closeModal('modal-smart-scan');
  }

  function setScanDeviceType(type) {
    scanDeviceType = type;
    document.querySelectorAll('.scan-device-btn').forEach(function (btn) {
      const active = btn.dataset.device === type;
      btn.classList.toggle('border-[var(--accent-primary)]', active);
      btn.classList.toggle('bg-[var(--accent-soft)]/50', active);
      btn.classList.toggle('text-[var(--accent-primary)]', active);
      btn.classList.toggle('border-[var(--border-hairline)]', !active);
    });

    const lblSn = document.getElementById('scan-label-sn');
    const lblImei = document.getElementById('scan-label-imei');
    if (type === 'sunmi') {
      lblSn.textContent = 'Serial Number (SN Sunmi)';
      lblImei.textContent = 'IMEI / ICCID (Opsional)';
    } else if (type === 'simcard') {
      lblSn.textContent = 'Nomor SIM Card (MSISDN)';
      lblImei.textContent = 'CCID / ICCID / IMEI';
    } else if (type === 'hub') {
      lblSn.textContent = 'Serial Number (SN Hub/Modem)';
      lblImei.textContent = 'IMEI Hub/Modem';
    } else {
      lblSn.textContent = 'SN / Nomor (MSISDN)';
      lblImei.textContent = 'IMEI / ICCID';
    }
  }

  function setScanMode(mode) {
    scanMode = mode;
    stopCameraScanner();
    hideScanStatus();

    document.querySelectorAll('.scan-mode-btn').forEach(function (btn) {
      const active = btn.dataset.scanMode === mode;
      btn.classList.toggle('bg-[var(--bg-surface)]', active);
      btn.classList.toggle('text-[var(--text-primary)]', active);
      btn.classList.toggle('font-semibold', active);
      btn.classList.toggle('shadow-xs', active);
      btn.classList.toggle('text-[var(--text-secondary)]', !active);
    });

    const isPhoto = mode === 'photo';
    document.getElementById('scan-panel-camera').classList.toggle('hidden', isPhoto);
    document.getElementById('scan-panel-photo').classList.toggle('hidden', !isPhoto);
  }

  function showScanStatus(message, tone) {
    const box = document.getElementById('scan-status-box');
    box.className = 'px-3.5 py-2.5 rounded-lg text-xs font-medium border';
    if (tone === 'success') {
      box.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-800');
    } else if (tone === 'error') {
      box.classList.add('border-red-200', 'bg-red-50', 'text-red-800');
    } else {
      box.classList.add('border-amber-200', 'bg-amber-50', 'text-amber-800');
    }
    box.textContent = message;
    box.classList.remove('hidden');
  }

  function hideScanStatus() {
    document.getElementById('scan-status-box')?.classList.add('hidden');
  }

  function clearScanResults() {
    document.getElementById('scan-result-sn').value = '';
    document.getElementById('scan-result-imei').value = '';
  }

  function normalizeCode(val) {
    return (val || '').toString().trim().replace(/\s+/g, '').toUpperCase();
  }

  function normalizePhoneVariant(val) {
    const digits = (val || '').replace(/[^0-9]/g, '');
    if (digits.startsWith('628')) return '08' + digits.slice(3);
    return digits;
  }

  function parseScannedPayload(rawText) {
    const text = (rawText || '').trim();
    if (!text) return;

    // Cek apakah payload berbentuk JSON (misal QR code terstruktur)
    if (text.startsWith('{') && text.endsWith('}')) {
      try {
        const obj = JSON.parse(text);
        const snVal = obj.sn || obj.SN || obj.serial_number || obj.msisdn || obj.nomor || '';
        const imeiVal = obj.imei || obj.IMEI || obj.iccid || obj.ICCID || obj.ccid || '';
        if (snVal) document.getElementById('scan-result-sn').value = String(snVal).trim();
        if (imeiVal) document.getElementById('scan-result-imei').value = String(imeiVal).trim();
        showScanStatus('QR JSON berhasil dibaca.', 'success');
        return;
      } catch (e) {}
    }

    // Cek apakah multi-field (label SN / MSISDN / IMEI / ICCID dalam satu teks)
    const snMatch = text.match(/(?:S\/?N|SERIAL(?:\s*NO)?|MSISDN|NO(?:MOR)?)\s*[:=\-]?\s*([A-Z0-9\-+]{6,30})/i);
    const imeiMatch = text.match(/(?:IMEI\d*|I?CCID)\s*[:=\-]?\s*([0-9]{14,22})/i);

    if (snMatch || imeiMatch) {
      if (snMatch) document.getElementById('scan-result-sn').value = snMatch[1].trim();
      if (imeiMatch) document.getElementById('scan-result-imei').value = imeiMatch[1].trim();
      showScanStatus('Data berhasil diekstrak: ' + text, 'success');
      return;
    }

    // Klasifikasi cerdas untuk scan barcode tunggal (1D) atau QR tunggal
    const clean = text.replace(/\s+/g, '');
    const isNumeric = /^[0-9]+$/.test(clean);
    const snInput = document.getElementById('scan-result-sn');
    const imeiInput = document.getElementById('scan-result-imei');

    if (scanDeviceType === 'sunmi') {
      snInput.value = clean;
    } else if (scanDeviceType === 'simcard') {
      // ICCID umumnya 18-22 digit diawali 89, sedangkan MSISDN 10-14 digit (08... / 628...)
      if ((isNumeric && clean.length >= 16) || clean.startsWith('89')) {
        imeiInput.value = clean;
      } else if (isNumeric && (clean.startsWith('08') || clean.startsWith('628') || clean.length <= 15)) {
        snInput.value = clean;
      } else if (!snInput.value) {
        snInput.value = clean;
      } else {
        imeiInput.value = clean;
      }
    } else if (scanDeviceType === 'hub') {
      // IMEI Hub umumnya 15 digit angka; SN biasanya alfanumerik atau panjang selain 15 digit
      if (isNumeric && clean.length === 15) {
        imeiInput.value = clean;
      } else if (!snInput.value) {
        snInput.value = clean;
      } else {
        imeiInput.value = clean;
      }
    } else {
      // Mode Otomatis
      if (isNumeric && (clean.length === 15 || clean.length >= 18)) {
        imeiInput.value = clean;
      } else if (!snInput.value) {
        snInput.value = clean;
      } else {
        imeiInput.value = clean;
      }
    }

    showScanStatus('Kode terbaca: ' + clean + '. Scan kode pasangan jika perlu, atau klik Terapkan.', 'success');
  }

  function getSupportedScanFormats() {
    if (typeof Html5QrcodeSupportedFormats === 'undefined') return undefined;
    if (scanMode === 'qr') {
      return [Html5QrcodeSupportedFormats.QR_CODE];
    }
    return [
      Html5QrcodeSupportedFormats.CODE_128,
      Html5QrcodeSupportedFormats.CODE_39,
      Html5QrcodeSupportedFormats.EAN_13,
      Html5QrcodeSupportedFormats.EAN_8,
      Html5QrcodeSupportedFormats.ITF,
      Html5QrcodeSupportedFormats.CODABAR,
      Html5QrcodeSupportedFormats.UPC_A,
      Html5QrcodeSupportedFormats.QR_CODE,
    ];
  }

  async function startCameraScanner() {
    showScanStatus('Menyiapkan kamera & library scanner...', 'info');
    const loaded = await loadHtml5QrcodeScript();
    if (!loaded) {
      showScanStatus('Library html5-qrcode belum tersedia. Simpan file html5-qrcode.min.js ke public/js/ atau gunakan tab Baca Foto (AI).', 'error');
      return;
    }

    await stopCameraScanner();

    const readerId = 'qr-reader-box';
    const formats = getSupportedScanFormats();
    const boxConfig = scanMode === 'qr' ? { width: 220, height: 220 } : { width: 280, height: 120 };

    try {
      html5QrInstance = new Html5Qrcode(readerId, {
        formatsToSupport: formats,
        useBarCodeDetectorIfSupported: true,
        verbose: false,
      });

      let cameraTarget = { facingMode: 'environment' };
      try {
        const cameras = await Html5Qrcode.getCameras();
        if (cameras && cameras.length > 0) {
          const backCam = cameras.find((c) => /back|rear|environment/i.test(c.label || ''));
          cameraTarget = backCam ? backCam.id : cameras[0].id;
        }
      } catch (camErr) {}

      document.getElementById('btn-start-camera').classList.add('hidden');
      document.getElementById('btn-stop-camera').classList.remove('hidden');
      cameraRunning = true;
      hideScanStatus();

      await html5QrInstance.start(
        cameraTarget,
        { fps: 10, qrbox: boxConfig },
        function onSuccess(decodedText) {
          const now = Date.now();
          if (decodedText === lastScannedRaw && now - lastScannedAt < 1800) return;
          lastScannedRaw = decodedText;
          lastScannedAt = now;
          parseScannedPayload(decodedText);
        },
        function onScanError() {}
      );
    } catch (err) {
      cameraRunning = false;
      document.getElementById('btn-start-camera').classList.remove('hidden');
      document.getElementById('btn-stop-camera').classList.add('hidden');
      const detail = err && err.message ? ' (' + err.message + ')' : '';
      showScanStatus('Kamera tidak bisa dibuka' + detail + '. Pastikan izin kamera diizinkan di browser, atau gunakan Upload Gambar / Baca Foto.', 'error');
    }
  }

  async function stopCameraScanner() {
    if (html5QrInstance && cameraRunning) {
      try {
        await html5QrInstance.stop();
        await html5QrInstance.clear();
      } catch (e) {}
    }
    cameraRunning = false;
    html5QrInstance = null;
    document.getElementById('btn-start-camera')?.classList.remove('hidden');
    document.getElementById('btn-stop-camera')?.classList.add('hidden');
  }

  async function scanCodeFromFile(input) {
    const file = input.files && input.files[0];
    if (!file) return;

    await stopCameraScanner();
    showScanStatus('Memindai barcode / QR dari gambar...', 'info');

    // 1. Coba native BarcodeDetector terlebih dahulu jika browser mendukung
    if ('BarcodeDetector' in window) {
      try {
        const bitmap = await createImageBitmap(file);
        const detector = new BarcodeDetector();
        const results = await detector.detect(bitmap);
        if (results && results.length > 0) {
          results.forEach((r) => parseScannedPayload(r.rawValue));
          input.value = '';
          return;
        }
      } catch (e) {}
    }

    // 2. Fallback ke html5-qrcode lokal/CDN menggunakan kontainer terpisah
    const loaded = await loadHtml5QrcodeScript();
    if (loaded) {
      try {
        const fileScanner = new Html5Qrcode('qr-file-temp', {
          formatsToSupport: getSupportedScanFormats(),
          useBarCodeDetectorIfSupported: true,
          verbose: false,
        });
        const decoded = await fileScanner.scanFile(file, false);
        try { fileScanner.clear(); } catch (e) {}
        parseScannedPayload(decoded);
        input.value = '';
        return;
      } catch (e) {}
    }

    showScanStatus('Barcode/QR terlalu kecil atau tidak terbaca. Jika fotonya label penuh (seperti stiker belakang EDC), gunakan tab "Baca Foto (AI)".', 'error');
    input.value = '';
  }

  function previewScanPhoto(input) {
    const file = input.files && input.files[0];
    if (!file) return;
    hideScanStatus();

    const reader = new FileReader();
    reader.onload = function (e) {
      document.getElementById('scan-photo-preview').src = e.target.result;
      document.getElementById('scan-photo-preview-wrap').classList.remove('hidden');
    };
    reader.readAsDataURL(file);
  }

  async function readPhotoWithAI() {
    const fileInput = document.getElementById('scan-photo-file');
    const file = fileInput && fileInput.files && fileInput.files[0];
    if (!file) {
      showScanStatus('Pilih atau ambil foto perangkat terlebih dahulu.', 'error');
      return;
    }

    const btn = document.getElementById('btn-read-photo');
    btn.disabled = true;
    btn.textContent = 'Membaca Foto...';
    showScanStatus('Sedang membaca teks SN / Nomor / IMEI / ICCID dari foto...', 'info');

    try {
      const formData = new FormData();
      formData.append('image', file);
      formData.append('device_type', scanDeviceType);

      const response = await fetch(SCAN_PHOTO_URL, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': SCAN_CSRF_TOKEN,
          'Accept': 'application/json',
        },
        body: formData,
      });

      const data = await response.json();
      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Gagal membaca foto.');
      }

      if (data.sn_msisdn) document.getElementById('scan-result-sn').value = data.sn_msisdn;
      if (data.imei_iccid) document.getElementById('scan-result-imei').value = data.imei_iccid;

      if (!data.sn_msisdn && !data.imei_iccid) {
        showScanStatus('Foto terbaca, namun SN / Nomor / IMEI tidak ditemukan dengan jelas. Coba foto ulang lebih dekat.', 'error');
      } else {
        showScanStatus(data.message || 'Foto berhasil dibaca! Periksa hasil lalu klik Terapkan.', 'success');
      }
    } catch (err) {
      showScanStatus(err.message || 'Terjadi kesalahan saat membaca foto.', 'error');
    } finally {
      btn.disabled = false;
      btn.textContent = 'Baca Foto Sekarang';
    }
  }

  function applyScanResults() {
    const snVal = document.getElementById('scan-result-sn').value.trim();
    const imeiVal = document.getElementById('scan-result-imei').value.trim();

    if (!snVal && !imeiVal) {
      showScanStatus('Belum ada hasil SN / Nomor / IMEI / ICCID untuk diterapkan.', 'error');
      return;
    }

    if (scanTargetForm === 'inbound') {
      if (snVal) document.getElementById('inbound-sn').value = snVal;
      if (imeiVal) document.getElementById('inbound-imei').value = imeiVal;
      closeSmartScanner();
      return;
    }

    if (scanTargetForm === 'inbound-edit') {
      if (snVal) document.getElementById('edit-inb-sn').value = snVal;
      if (imeiVal) document.getElementById('edit-inb-imei').value = imeiVal;
      closeSmartScanner();
      return;
    }

    // Mode Outbound: Cari barang di dropdown sumber stok gudang (Inbound / Defect)
    const select = document.getElementById('outbound-source-select');
    const feedback = document.getElementById('outbound-scan-feedback');
    if (!select) return;

    const targetSn = normalizeCode(snVal);
    const targetImei = normalizeCode(imeiVal);
    const targetPhone = normalizePhoneVariant(snVal);

    let matchedOption = null;
    for (let i = 0; i < select.options.length; i++) {
      const opt = select.options[i];
      if (!opt.value) continue;

      const optSn = normalizeCode(opt.dataset.sn);
      const optImei = normalizeCode(opt.dataset.imei);
      const optPhone = normalizePhoneVariant(opt.dataset.sn);

      const snMatches = targetSn && (
        optSn === targetSn ||
        optImei === targetSn ||
        (targetPhone.length >= 9 && optPhone === targetPhone)
      );
      const imeiMatches = targetImei && (
        optImei === targetImei ||
        optSn === targetImei
      );

      if (snMatches || imeiMatches) {
        matchedOption = opt;
        break;
      }
    }

    if (matchedOption) {
      select.value = matchedOption.value;
      fillOutboundSource(select);
      if (feedback) {
        feedback.textContent = 'Ditemukan otomatis: ' + matchedOption.textContent.trim();
        feedback.className = 'mt-1.5 text-xs font-medium text-emerald-700';
        feedback.classList.remove('hidden');
      }
      closeSmartScanner();
    } else {
      showScanStatus('Barang dengan SN/Nomor "' + (snVal || '-') + '" atau IMEI/CCID "' + (imeiVal || '-') + '" tidak ditemukan di stok Inbound/Defect aktif.', 'error');
    }
  }
</script>
@endpush