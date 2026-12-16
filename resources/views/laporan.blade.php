@extends('layouts.app')

@section('title', 'Laporan & BASTB — WH 009')
@section('breadcrumb_title', 'Laporan & BASTB')

@section('topbar_action')
  <a
    href="{{ route('reports.export', array_filter(['tab' => $tab ?? 'master', 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'periode' => request('periode')])) }}"
    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors whitespace-nowrap"
  >
    Unduh CSV
  </a>
@endsection

@section('content')
@php $tab = $tab ?? request('tab', 'master'); @endphp
<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-[var(--text-primary)]">Laporan Gudang & BASTB</h1>
      <p class="text-sm text-[var(--text-secondary)] mt-1">
        Rekapitulasi Master Stock, dokumen BASTB serah terima Outbound, barang Defect, dan Stock Opname.
      </p>
    </div>
    <a
      href="{{ route('reports.export', array_filter(['tab' => $tab, 'start_date' => request('start_date'), 'end_date' => request('end_date'), 'periode' => request('periode')])) }}"
      class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-primary)] hover:border-[var(--accent-primary)] hover:text-[var(--accent-primary)] transition-colors whitespace-nowrap self-start sm:self-auto"
    >
      Unduh CSV Laporan Ini
    </a>
  </div>

  {{-- Tab Laporan & Filter Tanggal/Periode --}}
  <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-4 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
    <div class="inline-flex items-center p-1 rounded-lg bg-[var(--bg-subtle)] overflow-x-auto max-w-full">
      <a href="{{ route('reports.index', ['tab' => 'master']) }}" class="px-3 py-1.5 rounded-md text-xs whitespace-nowrap {{ $tab === 'master' ? 'font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs' : 'font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}">Rekap Master Stock</a>
      <a href="{{ route('reports.index', ['tab' => 'outbound-bastb']) }}" class="px-3 py-1.5 rounded-md text-xs whitespace-nowrap {{ $tab === 'outbound-bastb' ? 'font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs' : 'font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}">Rekap BASTB Outbound</a>
      <a href="{{ route('reports.index', ['tab' => 'defect']) }}" class="px-3 py-1.5 rounded-md text-xs whitespace-nowrap {{ $tab === 'defect' ? 'font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs' : 'font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}">Rekap Barang Defect</a>
      <a href="{{ route('reports.index', ['tab' => 'opname']) }}" class="px-3 py-1.5 rounded-md text-xs whitespace-nowrap {{ $tab === 'opname' ? 'font-semibold bg-[var(--bg-surface)] text-[var(--text-primary)] shadow-xs' : 'font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}">Rekap Stock Opname</a>
    </div>

    @if($tab !== 'master')
      <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-2.5">
        <input type="hidden" name="tab" value="{{ $tab }}" />
        @if($tab === 'opname')
          <select name="periode" class="px-3 py-1.5 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <option value="">Semua Periode</option>
            @foreach($periodeList ?? [] as $per)
              <option value="{{ $per }}" {{ request('periode') === $per ? 'selected' : '' }}>{{ $per }}</option>
            @endforeach
          </select>
        @endif
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-1.5 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        <span class="text-xs text-[var(--text-muted)]">s/d</span>
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-1.5 text-sm rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)] font-mono-tabular" />
        <button type="submit" class="px-3.5 py-1.5 rounded-lg text-xs font-medium bg-[var(--accent-primary)] text-white hover:bg-[var(--accent-hover)]">Terapkan</button>
      </form>
    @endif
  </div>

  {{-- Ringkasan Angka Laporan --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-4">
      <p class="text-xs font-medium text-[var(--text-muted)]">Total Jenis Barang</p>
      <p class="text-xl font-bold font-mono-tabular mt-1">{{ $summary['total_items'] ?? 0 }}</p>
    </div>
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-4">
      <p class="text-xs font-medium text-[var(--text-muted)]">Total Inbound</p>
      <p class="text-xl font-bold font-mono-tabular text-emerald-700 mt-1">{{ $summary['total_inbound'] ?? 0 }}</p>
    </div>
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-4">
      <p class="text-xs font-medium text-[var(--text-muted)]">Total Outbound</p>
      <p class="text-xl font-bold font-mono-tabular text-amber-700 mt-1">{{ $summary['total_outbound'] ?? 0 }}</p>
    </div>
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-4">
      <p class="text-xs font-medium text-[var(--text-muted)]">Total Sisa Siap Pakai</p>
      <p class="text-xl font-bold font-mono-tabular text-[var(--text-primary)] mt-1">{{ $summary['total_stock'] ?? 0 }}</p>
    </div>
  </div>

  {{-- TAB 1: REKAP MASTER STOCK --}}
  @if($tab === 'master')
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
              <th class="py-3 px-4 text-right">Total Sisa</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($masterItems ?? [] as $idx => $item)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-3 px-4 text-center font-mono-tabular text-xs text-[var(--text-muted)]">{{ $idx + 1 }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs font-semibold">{{ $item->code_id }}</td>
                <td class="py-3 px-4 font-medium">{{ $item->description }}</td>
                <td class="py-3 px-3 text-xs text-[var(--text-secondary)]">{{ $item->category_name }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular">{{ $item->stock }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular text-emerald-700">{{ $item->inbound }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular text-amber-700">{{ $item->outbound }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular text-red-700">{{ $item->defect }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular">{{ $item->transfer }}</td>
                <td class="py-3 px-4 text-right font-mono-tabular font-bold">{{ $item->total }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="py-8 px-4 text-center text-sm text-[var(--text-secondary)]">Belum ada data barang.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- TAB 2: REKAP BASTB OUTBOUND --}}
  @elseif($tab === 'outbound-bastb')
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
              <th class="py-3 px-4">No</th>
              <th class="py-3 px-4">No. BASTB</th>
              <th class="py-3 px-3">Tanggal</th>
              <th class="py-3 px-4">Project ID</th>
              <th class="py-3 px-4">TO Lokal</th>
              <th class="py-3 px-4">City</th>
              <th class="py-3 px-3 text-right">Total Unit</th>
              <th class="py-3 px-4 text-right">Dokumen</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($bastbs ?? [] as $idx => $b)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-muted)]">{{ $idx + 1 }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs font-semibold text-[var(--accent-primary)]">{{ $b->bastb_no }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs">{{ $b->bastb_date }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs">{{ $b->project_id ?: '-' }}</td>
                <td class="py-3 px-4 font-medium">{{ $b->to_lokal }}</td>
                <td class="py-3 px-4 text-xs">{{ $b->city }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular font-semibold">{{ $b->outbounds_sum_qty ?? 0 }}</td>
                <td class="py-3 px-4 text-right">
                  <a href="{{ route('bastb.show', $b->id) }}" class="text-xs font-medium text-[var(--accent-primary)] hover:underline">Lihat / Cetak</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="py-8 px-4 text-center text-sm text-[var(--text-secondary)]">Belum ada dokumen BASTB Outbound pada periode ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- TAB 3: REKAP BARANG DEFECT --}}
  @elseif($tab === 'defect')
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
              <th class="py-3 px-4">No</th>
              <th class="py-3 px-3">Date</th>
              <th class="py-3 px-4">No. Doc</th>
              <th class="py-3 px-3">Code ID</th>
              <th class="py-3 px-4">Item Description</th>
              <th class="py-3 px-3 text-right">Qty Awal</th>
              <th class="py-3 px-3 text-right">Sisa di Gudang</th>
              <th class="py-3 px-4">Serial Number</th>
              <th class="py-3 px-4">Device Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($defects ?? [] as $idx => $d)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-muted)]">{{ $idx + 1 }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs">{{ $d->defect_date }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs font-medium">{{ $d->no_doc }}</td>
                <td class="py-3 px-3 font-mono-tabular text-xs font-semibold">{{ $d->item->code_id ?? '-' }}</td>
                <td class="py-3 px-4 font-medium">{{ $d->item->description ?? '-' }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular">{{ $d->qty }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular font-semibold">{{ $d->remaining_qty }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs">{{ $d->serial_number ?: '-' }}</td>
                <td class="py-3 px-4 text-xs font-medium text-red-700">{{ $d->device_status }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="py-8 px-4 text-center text-sm text-[var(--text-secondary)]">Belum ada data Defect pada periode ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- TAB 4: REKAP STOCK OPNAME --}}
  @else
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
              <th class="py-3 px-4">Item</th>
              <th class="py-3 px-4">SN / MSISDN</th>
              <th class="py-3 px-3 text-right">Qty</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4">PASS</th>
              <th class="py-3 px-4">PIC</th>
              <th class="py-3 px-4">Lokasi WH</th>
              <th class="py-3 px-4">Tanggal</th>
              <th class="py-3 px-4">Periode</th>
              <th class="py-3 px-4">Keterangan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($opnames ?? [] as $o)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-3 px-4 font-medium">{{ $o->item->description ?? '-' }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs">{{ $o->sn_msisdn ?: '-' }}</td>
                <td class="py-3 px-3 text-right font-mono-tabular font-semibold">{{ $o->qty }}</td>
                <td class="py-3 px-4 text-xs font-medium {{ $o->status === 'Broken' ? 'text-red-700' : 'text-emerald-700' }}">{{ $o->status }}</td>
                <td class="py-3 px-4 text-xs">{{ $o->pass_email ?: '-' }}</td>
                <td class="py-3 px-4 text-xs">{{ $o->pic }}</td>
                <td class="py-3 px-4 text-xs">{{ $o->lokasi_wh }}</td>
                <td class="py-3 px-4 font-mono-tabular text-xs">{{ $o->opname_date }}</td>
                <td class="py-3 px-4 text-xs">{{ $o->periode }}</td>
                <td class="py-3 px-4 text-xs text-[var(--text-secondary)]">{{ $o->keterangan ?: '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="py-8 px-4 text-center text-sm text-[var(--text-secondary)]">Belum ada arsip Stock Opname.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  @endif
</div>
@endsection