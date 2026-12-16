<header class="sticky top-0 z-30 h-16 bg-[var(--bg-surface)]/95 backdrop-blur-sm border-b border-[var(--border-hairline)] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 print:hidden">
  <div class="flex items-center gap-3 min-w-0">
    <button
      type="button"
      onclick="toggleMobileSidebar(true)"
      aria-label="Buka menu navigasi"
      class="lg:hidden p-2 -ml-2 rounded-lg text-[var(--text-secondary)] hover:bg-[var(--bg-subtle)] hover:text-[var(--text-primary)] shrink-0"
    >
      <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="4" x2="20" y1="12" y2="12" /><line x1="4" x2="20" y1="6" y2="6" /><line x1="4" x2="20" y1="18" y2="18" />
      </svg>
    </button>

    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm min-w-0 truncate">
      <span class="hidden sm:inline text-[var(--text-muted)] whitespace-nowrap shrink-0">
        {{ $activeWarehouse->code ?? 'WH 009' }} - {{ $activeWarehouse->name ?? 'Kota Banjarmasin' }}
      </span>
      <span class="hidden sm:inline text-[var(--text-muted)]">/</span>
      @hasSection('breadcrumb_group')
        <span class="text-[var(--text-muted)] whitespace-nowrap shrink-0">@yield('breadcrumb_group')</span>
        <span class="text-[var(--text-muted)]">/</span>
      @endif
      <span class="font-semibold text-[var(--text-primary)] truncate">
        @yield('breadcrumb_title', 'Dashboard')
      </span>
    </nav>
  </div>

  @hasSection('topbar_action')
    <div class="shrink-0">
      @yield('topbar_action')
    </div>
  @endif
</header>