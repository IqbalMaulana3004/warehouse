<div
  id="mobile-sidebar-backdrop"
  onclick="toggleMobileSidebar(false)"
  class="hidden fixed inset-0 z-40 bg-slate-900/25 backdrop-blur-[1px] lg:hidden"
></div>

<aside
  id="app-sidebar"
  aria-label="Navigasi Samping"
  class="fixed inset-y-0 left-0 z-50 w-[264px] -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen shrink-0 bg-[var(--bg-sidebar)] border-r border-[var(--border-hairline)] flex flex-col select-none transition-transform duration-200 print:hidden"
>
  <!-- Brand Header -->
  <div class="h-16 px-5 flex items-center justify-between border-b border-[var(--border-hairline)] shrink-0">
    <a href="{{ url('/dashboard') }}" class="flex items-center gap-2.5 rounded-md">
      <span class="w-8 h-8 rounded-lg bg-[var(--accent-primary)] text-white flex items-center justify-center shrink-0">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
          <path d="m3.3 7 8.7 5 8.7-5" /><path d="M12 22V12" />
        </svg>
      </span>
      <span class="text-[16px] font-bold tracking-tight text-[var(--text-primary)] whitespace-nowrap">
        WH-BJM Inventori
      </span>
    </a>

    <button
      type="button"
      onclick="toggleMobileSidebar(false)"
      aria-label="Tutup menu navigasi"
      class="lg:hidden p-2 rounded-lg text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)]"
    >
      <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M18 6 6 18" /><path d="m6 6 12 12" />
      </svg>
    </button>
  </div>

  <!-- Navigation Menu -->
  <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-1.5">
    <!-- Dashboard -->
    <a
      href="{{ url('/dashboard') }}"
      class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors whitespace-nowrap {{ request()->is('dashboard*') ? 'font-semibold bg-[var(--accent-soft)] text-[var(--accent-primary)]' : 'font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
    >
      <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect width="7" height="9" x="3" y="3" rx="1" /><rect width="7" height="5" x="14" y="3" rx="1" /><rect width="7" height="9" x="14" y="12" rx="1" /><rect width="7" height="5" x="3" y="16" rx="1" />
      </svg>
      <span>Dashboard</span>
    </a>

    <!-- Inventori -->
    <div class="space-y-1">
      <button
        type="button"
        onclick="toggleInventoriMenu()"
        class="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)] transition-colors whitespace-nowrap"
      >
        <span class="flex items-center gap-3">
          <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m7.5 4.27 9 5.15" /><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" /><path d="m3.3 7 8.7 5 8.7-5" /><path d="M12 22V12" />
          </svg>
          <span>Inventori</span>
        </span>
        <svg id="inventori-chevron" class="w-4 h-4 text-[var(--text-muted)] transition-transform duration-150 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="m6 9 6 6 6-6" />
        </svg>
      </button>

      <div id="inventori-submenu" class="space-y-0.5 pt-0.5">
        <a
          href="{{ url('/inventori/barang') }}"
          class="w-full flex items-center gap-2.5 pl-9 pr-3 py-2 rounded-lg text-[13.5px] transition-colors whitespace-nowrap {{ request()->is('inventori/barang*') ? 'font-semibold bg-[var(--accent-soft)] text-[var(--accent-primary)]' : 'font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
        >
          <span>Daftar Barang</span>
        </a>
        <a
          href="{{ url('/inventori/stok') }}"
          class="w-full flex items-center justify-between gap-2.5 pl-9 pr-3 py-2 rounded-lg text-[13.5px] transition-colors whitespace-nowrap {{ request()->is('inventori/stok*') ? 'font-semibold bg-[var(--accent-soft)] text-[var(--accent-primary)]' : 'font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
        >
          <span>Stok</span>
          @if(!empty($lowStockCount) && $lowStockCount > 0)
            <span class="text-xs font-mono-tabular font-medium text-amber-700">{{ $lowStockCount }} menipis</span>
          @endif
        </a>
        <a
          href="{{ url('/inventori/kategori') }}"
          class="w-full flex items-center gap-2.5 pl-9 pr-3 py-2 rounded-lg text-[13.5px] transition-colors whitespace-nowrap {{ request()->is('inventori/kategori*') ? 'font-semibold bg-[var(--accent-soft)] text-[var(--accent-primary)]' : 'font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
        >
          <span>Kategori</span>
        </a>
      </div>
    </div>

    <!-- Laporan -->
    <a
      href="{{ url('/laporan') }}"
      class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors whitespace-nowrap {{ request()->is('laporan*') ? 'font-semibold bg-[var(--accent-soft)] text-[var(--accent-primary)]' : 'font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
    >
      <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M3 3v18h18" /><path d="M18 17V9" /><path d="M13 17V5" /><path d="M8 17v-3" />
      </svg>
      <span>Laporan</span>
    </a>

    <!-- Pengaturan -->
    <a
      href="{{ url('/pengaturan') }}"
      class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors whitespace-nowrap {{ request()->is('pengaturan*') ? 'font-semibold bg-[var(--accent-soft)] text-[var(--accent-primary)]' : 'font-medium text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)]' }}"
    >
      <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="3" />
        <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
      </svg>
      <span>Pengaturan</span>
    </a>
  </nav>

  <!-- Warehouse, Authenticated User & Logout Footer -->
  @php
    $picName = auth()->user()->name ?? ($activeWarehouse->manager_name ?? ($warehouseManager ?? 'Iqbal Maulana'));
    $whCode = $activeWarehouse->code ?? 'WH 009';
    $whName = $activeWarehouse->name ?? 'Kota Banjarmasin';
    $whDocCode = $activeWarehouse->doc_code ?? 'WHBJM';
    $picInitials = collect(explode(' ', trim($picName)))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('') ?: 'IM';
  @endphp
  <div class="p-4 border-t border-[var(--border-hairline)] shrink-0 space-y-3">
    <div class="flex items-center justify-between gap-2">
      <div class="flex items-center gap-3 min-w-0">
        <div class="w-9 h-9 rounded-lg bg-[var(--bg-subtle)] border border-[var(--border-hairline)] flex items-center justify-center text-xs font-semibold text-[var(--text-primary)] shrink-0">
          {{ $picInitials }}
        </div>
        <div class="min-w-0">
          <p class="text-[13px] font-semibold text-[var(--text-primary)] truncate">
            {{ $picName }}
          </p>
          <p class="text-xs text-[var(--text-muted)] truncate">
            {{ $whCode }} - {{ $whName }} · {{ $whDocCode }}
          </p>
        </div>
      </div>

      @auth
        <form method="POST" action="{{ Route::has('logout') ? route('logout') : url('/logout') }}" class="shrink-0">
          @csrf
          <button
            type="submit"
            title="Keluar dari akun"
            class="px-2.5 py-1.5 rounded-lg text-xs font-medium text-red-700 border border-red-200 bg-red-50/70 hover:bg-red-100 transition-colors"
          >
            Keluar
          </button>
        </form>
      @endauth
    </div>
  </div>
</aside>