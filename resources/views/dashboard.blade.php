@extends('layouts.app')

@section('title', 'Dashboard — WH 009 Kota Banjarmasin')
@section('breadcrumb_title', 'Dashboard')

@section('topbar_action')
  <a
    href="{{ url('/inventori/stok?tab=inbound') }}"
    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors whitespace-nowrap"
  >
    + Catat Inbound / Outbound
  </a>
@endsection

@section('content')
<div class="space-y-6">
  {{-- Header & Pintasan Cepat --}}
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-[var(--text-primary)]">
        Ringkasan Gudang {{ $activeWarehouse->code ?? 'WH 009' }} — {{ $activeWarehouse->name ?? 'Kota Banjarmasin' }}
      </h1>
      <p class="text-sm text-[var(--text-secondary)] mt-1">
        Pantau stok siap pakai, sisa Inbound aktif di gudang, Outbound ber-BASTB, barang Defect, dan Stock Opname.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
      <a
        href="{{ url('/inventori/stok?tab=inbound') }}"
        class="px-3 py-1.5 rounded-lg text-xs font-medium border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-primary)] hover:border-[var(--accent-primary)] transition-colors"
      >
        + Inbound
      </a>
      <a
        href="{{ url('/inventori/stok?tab=outbound') }}"
        class="px-3 py-1.5 rounded-lg text-xs font-medium border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-primary)] hover:border-[var(--accent-primary)] transition-colors"
      >
        + Outbound BASTB
      </a>
      <a
        href="{{ url('/inventori/stok?tab=defect') }}"
        class="px-3 py-1.5 rounded-lg text-xs font-medium border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-red-700 hover:border-red-300 transition-colors"
      >
        + Defect
      </a>
      <a
        href="{{ url('/inventori/stok?tab=opname') }}"
        class="px-3 py-1.5 rounded-lg text-xs font-medium border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-secondary)] hover:border-[var(--accent-primary)] hover:text-[var(--text-primary)] transition-colors"
      >
        Stock Opname
      </a>
    </div>
  </div>

  {{-- 4 KPI Utama --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-5">
      <p class="text-xs font-medium text-[var(--text-muted)]">Total Stok Siap Pakai</p>
      <p class="mt-2 text-2xl font-bold tracking-tight text-[var(--text-primary)] font-mono-tabular">
        {{ number_format($totalAvailable ?? 0, 0, ',', '.') }}
      </p>
      <p class="mt-2 text-xs text-[var(--text-secondary)]">
        Dari <span class="font-mono-tabular font-semibold">{{ $totalItems ?? 0 }}</span> jenis barang terdaftar
      </p>
    </div>

    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-5">
      <p class="text-xs font-medium text-[var(--text-muted)]">Stok Inbound Aktif</p>
      <p class="mt-2 text-2xl font-bold tracking-tight text-emerald-700 font-mono-tabular">
        {{ number_format($totalInboundActive ?? 0, 0, ',', '.') }}
      </p>
      <p class="mt-2 text-xs text-[var(--text-secondary)]">
        Unit aktif tersimpan di gudang
      </p>
    </div>

    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-5">
      <p class="text-xs font-medium text-[var(--text-muted)]">Total Barang Outbound</p>
      <p class="mt-2 text-2xl font-bold tracking-tight text-amber-700 font-mono-tabular">
        {{ number_format($totalOutbound ?? 0, 0, ',', '.') }}
      </p>
      <p class="mt-2 text-xs text-[var(--text-secondary)]">
        Tercatat dalam <span class="font-mono-tabular font-semibold">{{ $totalBastbDocs ?? 0 }}</span> dokumen BASTB
      </p>
    </div>

    <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-5">
      <p class="text-xs font-medium text-[var(--text-muted)]">Barang Defect Aktif</p>
      <p class="mt-2 text-2xl font-bold tracking-tight text-red-700 font-mono-tabular">
        {{ number_format($totalDefectActive ?? 0, 0, ',', '.') }}
      </p>
      <p class="mt-2 text-xs text-[var(--text-secondary)]">
        Unit rusak (Broken) masih di gudang
      </p>
    </div>
  </div>

  {{-- Grid Utama: BASTB Terbaru + Peringatan Stok & Opname --}}
  <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    {{-- Kolom Kiri: Dokumen BASTB Outbound Terbaru --}}
    <section class="xl:col-span-7 bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden flex flex-col">
      <div class="px-5 sm:px-6 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between gap-3">
        <div>
          <h2 class="text-base font-semibold text-[var(--text-primary)]">Dokumen BASTB Outbound Terbaru</h2>
          <p class="text-xs text-[var(--text-muted)] mt-0.5">Penyerahan barang keluar gudang ke TO Lokal</p>
        </div>
        <a href="{{ url('/inventori/stok?tab=outbound') }}" class="text-xs font-medium text-[var(--accent-primary)] hover:underline whitespace-nowrap">
          Semua Outbound
        </a>
      </div>

      <div class="overflow-x-auto flex-1">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
              <th class="py-3 px-5">Nomor BASTB</th>
              <th class="py-3 px-4">Tanggal</th>
              <th class="py-3 px-4">TO Lokal</th>
              <th class="py-3 px-4">City</th>
              <th class="py-3 px-5 text-right">Total Unit</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($recentBastbs ?? [] as $bastb)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-3 px-5 font-mono-tabular text-xs font-semibold text-[var(--accent-primary)]">
                  <a href="{{ route('bastb.show', $bastb->id) }}" class="hover:underline">
                    {{ $bastb->bastb_no }}
                  </a>
                </td>
                <td class="py-3 px-4 font-mono-tabular text-xs text-[var(--text-secondary)]">
                  {{ $bastb->bastb_date }}
                </td>
                <td class="py-3 px-4 font-medium text-[var(--text-primary)]">
                  {{ $bastb->to_lokal }}
                </td>
                <td class="py-3 px-4 text-xs text-[var(--text-secondary)]">
                  {{ $bastb->city }}
                </td>
                <td class="py-3 px-5 text-right font-mono-tabular font-semibold">
                  {{ $bastb->outbounds_sum_qty ?? 0 }} unit
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="py-10 px-5 text-center text-sm text-[var(--text-secondary)]">
                  Belum ada dokumen BASTB Outbound.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    {{-- Kolom Kanan: Peringatan Stok & Status Stock Opname --}}
    <div class="xl:col-span-5 space-y-6">
      {{-- Peringatan Stok Menipis / Kosong --}}
      <section class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between gap-3">
          <div>
            <h2 class="text-base font-semibold text-[var(--text-primary)]">Perlu Perhatian Stok</h2>
            <p class="text-xs text-[var(--text-muted)] mt-0.5">Barang dengan sisa di bawah batas minimum</p>
          </div>
          <a href="{{ url('/inventori/barang?status=low') }}" class="text-xs font-medium text-[var(--accent-primary)] hover:underline whitespace-nowrap">
            Lihat Semua
          </a>
        </div>

        <div class="divide-y divide-[var(--border-hairline)]">
          @forelse($lowStockItems ?? [] as $item)
            <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-[var(--bg-subtle)]/45">
              <div class="min-w-0">
                <p class="text-sm font-medium text-[var(--text-primary)] truncate">
                  <span class="font-mono-tabular text-xs text-[var(--text-muted)] mr-1.5">{{ $item->code_id }}</span>
                  {{ $item->description }}
                </p>
                <p class="text-xs text-[var(--text-muted)] truncate">{{ $item->category_name }}</p>
              </div>
              <div class="text-right shrink-0">
                <p class="text-sm font-bold font-mono-tabular {{ $item->total <= 0 ? 'text-red-700' : 'text-amber-700' }}">
                  {{ $item->total }}
                </p>
                <p class="text-[11px] font-mono-tabular text-[var(--text-muted)]">
                  Min {{ $item->min_stock }}
                </p>
              </div>
            </div>
          @empty
            <div class="px-5 py-8 text-center text-sm text-[var(--text-secondary)]">
              Semua stok berada di atas batas minimum.
            </div>
          @endforelse
        </div>
      </section>

      {{-- Ringkasan Stock Opname Terbaru --}}
      <section class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-5 space-y-3">
        <div class="flex items-center justify-between gap-2">
          <div>
            <h2 class="text-base font-semibold text-[var(--text-primary)]">Stock Opname Gudang</h2>
            <p class="text-xs text-[var(--text-muted)]">
              Periode aktif: <span class="font-mono-tabular font-medium text-[var(--text-primary)]">{{ $opnameSummary['latest_periode'] ?? '-' }}</span>
            </p>
          </div>
          <a href="{{ url('/inventori/stok?tab=opname') }}" class="text-xs font-medium text-[var(--accent-primary)] hover:underline">
            Buka Opname
          </a>
        </div>

        <div class="grid grid-cols-3 gap-3 pt-1">
          <div class="p-3 rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <p class="text-[11px] text-[var(--text-muted)]">Baris Opname</p>
            <p class="text-base font-bold font-mono-tabular mt-0.5">{{ $opnameSummary['total_rows'] ?? 0 }}</p>
          </div>
          <div class="p-3 rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <p class="text-[11px] text-[var(--text-muted)]">Sesuai</p>
            <p class="text-base font-bold font-mono-tabular text-emerald-700 mt-0.5">{{ $opnameSummary['matched_rows'] ?? 0 }}</p>
          </div>
          <div class="p-3 rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-hairline)]">
            <p class="text-[11px] text-[var(--text-muted)]">Ada Selisih</p>
            <p class="text-base font-bold font-mono-tabular text-amber-700 mt-0.5">{{ $opnameSummary['diff_rows'] ?? 0 }}</p>
          </div>
        </div>
      </section>
    </div>
  </div>

  {{-- Ringkasan Stok per Kategori & Aktivitas Inbound Terbaru --}}
  <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    {{-- Ringkasan per Kategori --}}
    <section class="xl:col-span-5 bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
      <div class="px-5 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
        <div>
          <h2 class="text-base font-semibold text-[var(--text-primary)]">Stok per Kategori</h2>
          <p class="text-xs text-[var(--text-muted)] mt-0.5">Sebaran stok siap pakai, inbound aktif, & defect</p>
        </div>
        <a href="{{ url('/inventori/kategori') }}" class="text-xs font-medium text-[var(--accent-primary)] hover:underline">Kategori</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
              <th class="py-2.5 px-5">Kategori</th>
              <th class="py-2.5 px-3 text-right">Inbound</th>
              <th class="py-2.5 px-3 text-right">Defect</th>
              <th class="py-2.5 px-5 text-right">Sisa</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($categorySummary ?? [] as $cat)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-2.5 px-5 font-medium text-[var(--text-primary)]">{{ $cat->category_name }}</td>
                <td class="py-2.5 px-3 text-right font-mono-tabular text-emerald-700">{{ $cat->total_inbound }}</td>
                <td class="py-2.5 px-3 text-right font-mono-tabular text-red-700">{{ $cat->total_defect }}</td>
                <td class="py-2.5 px-5 text-right font-mono-tabular font-semibold">{{ $cat->total_stock }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="py-8 px-5 text-center text-sm text-[var(--text-secondary)]">Belum ada data kategori.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    {{-- Inbound Aktif Terbaru di Gudang --}}
    <section class="xl:col-span-7 bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl overflow-hidden">
      <div class="px-5 py-4 border-b border-[var(--border-hairline)] flex items-center justify-between">
        <div>
          <h2 class="text-base font-semibold text-[var(--text-primary)]">Inbound Aktif di Gudang</h2>
          <p class="text-xs text-[var(--text-muted)] mt-0.5">Barang masuk terbaru yang masih tersisa di gudang</p>
        </div>
        <a href="{{ url('/inventori/stok?tab=inbound') }}" class="text-xs font-medium text-[var(--accent-primary)] hover:underline">Lihat Inbound</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
              <th class="py-2.5 px-5">Tanggal</th>
              <th class="py-2.5 px-3">Code ID</th>
              <th class="py-2.5 px-4">Barang</th>
              <th class="py-2.5 px-3">SN / MSISDN</th>
              <th class="py-2.5 px-3">Status</th>
              <th class="py-2.5 px-5 text-right">Sisa</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[var(--border-hairline)] text-sm">
            @forelse($recentInbounds ?? [] as $inb)
              <tr class="hover:bg-[var(--bg-subtle)]/45">
                <td class="py-2.5 px-5 font-mono-tabular text-xs text-[var(--text-secondary)]">{{ $inb->inbound_date }}</td>
                <td class="py-2.5 px-3 font-mono-tabular text-xs font-semibold">{{ $inb->item->code_id ?? '-' }}</td>
                <td class="py-2.5 px-4 font-medium">{{ $inb->item->description ?? '-' }}</td>
                <td class="py-2.5 px-3 font-mono-tabular text-xs">{{ $inb->sn_msisdn ?: '-' }}</td>
                <td class="py-2.5 px-3 text-xs font-semibold {{ $inb->device_status === 'Broken' ? 'text-red-700' : 'text-emerald-700' }}">
                  {{ $inb->device_status }}
                </td>
                <td class="py-2.5 px-5 text-right font-mono-tabular font-semibold">{{ $inb->remaining_qty }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="py-8 px-5 text-center text-sm text-[var(--text-secondary)]">
                  Belum ada stok Inbound aktif di gudang.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
</div>
@endsection