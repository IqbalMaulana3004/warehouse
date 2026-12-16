@extends('layouts.app')

@section('title', ($bastbNo ?? 'BASTB') . ' — Berita Acara Serah Terima Barang')
@section('breadcrumb_group', 'Outbound')
@section('breadcrumb_title', $bastbNo ?? 'BASTB')

@section('topbar_action')
  <button
    type="button"
    onclick="window.print()"
    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)]"
  >
    Cetak BASTB
  </button>
@endsection

@section('content')
<div class="max-w-3xl mx-auto bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-6 sm:p-8 space-y-6 print:border-none print:p-0">
  <div class="border-b border-[var(--border-hairline)] pb-4 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
    <div>
      <p class="text-xs font-medium text-[var(--text-muted)]">BERITA ACARA SERAH TERIMA BARANG</p>
      <h1 class="text-xl font-bold text-[var(--text-primary)] mt-1 font-mono-tabular">
        {{ $bastbNo ?? 'BASTB NO. 001' }}
      </h1>
      <p class="text-sm text-[var(--text-secondary)] mt-1">WH 009 - Kota Banjarmasin (WHBJM)</p>
    </div>
    <div class="text-sm sm:text-right">
      <p class="text-xs text-[var(--text-muted)]">Tanggal Serah Terima</p>
      <p class="font-semibold font-mono-tabular mt-0.5">{{ $date ?? '-' }}</p>
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
    <div>
      <p class="text-xs text-[var(--text-muted)]">Penerima / TO Lokal</p>
      <p class="font-semibold mt-0.5">{{ $toLokal ?? '-' }}</p>
    </div>
    <div>
      <p class="text-xs text-[var(--text-muted)]">Project ID</p>
      <p class="font-semibold font-mono-tabular mt-0.5">{{ $projectId ?? '-' }}</p>
    </div>
    <div>
      <p class="text-xs text-[var(--text-muted)]">Kota Tujuan</p>
      <p class="font-semibold mt-0.5">{{ $city ?? 'KOTA BANJARMASIN' }}</p>
    </div>
  </div>

  <div class="border border-[var(--border-hairline)] rounded-lg overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
      <thead>
        <tr class="border-b border-[var(--border-hairline)] bg-[var(--bg-sidebar)] text-xs font-medium text-[var(--text-muted)]">
          <th class="py-2.5 px-3 w-10 text-center">No</th>
          <th class="py-2.5 px-3">Code ID</th>
          <th class="py-2.5 px-3">Item Description</th>
          <th class="py-2.5 px-3">SN / MSISDN</th>
          <th class="py-2.5 px-3 text-right">Qty</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[var(--border-hairline)]">
        @foreach($items ?? [] as $idx => $row)
          <tr>
            <td class="py-2.5 px-3 text-center font-mono-tabular text-xs text-[var(--text-muted)]">{{ $idx + 1 }}</td>
            <td class="py-2.5 px-3 font-mono-tabular text-xs">{{ $row->code_id }}</td>
            <td class="py-2.5 px-3 font-medium">{{ $row->item_description }}</td>
            <td class="py-2.5 px-3 font-mono-tabular text-xs">{{ $row->sn_msisdn ?: '-' }}</td>
            <td class="py-2.5 px-3 text-right font-mono-tabular font-semibold">{{ $row->qty }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="grid grid-cols-2 gap-8 pt-6 text-center text-xs">
    <div class="space-y-14">
      <p class="text-[var(--text-secondary)]">Pihak Yang Menyerahkan (WHBJM)</p>
      <p class="font-semibold underline underline-offset-4">{{ $managerName ?? 'Iqbal Maulana' }}</p>
    </div>
    <div class="space-y-14">
      <p class="text-[var(--text-secondary)]">Pihak Yang Menerima (TO Lokal)</p>
      <p class="font-semibold underline underline-offset-4">{{ $toLokal ?? 'Penerima Lapangan' }}</p>
    </div>
  </div>
</div>
@endsection
