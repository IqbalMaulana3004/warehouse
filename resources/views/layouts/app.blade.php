<!doctype html>
<html lang="id" data-light-theme="soft">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Svara Inventori — WH 009 Kota Banjarmasin')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <script>
      (function () {
        var savedTheme = localStorage.getItem('svara_light_theme');
        if (savedTheme === 'soft' || savedTheme === 'warm' || savedTheme === 'crisp') {
          document.documentElement.setAttribute('data-light-theme', savedTheme);
        }
        var savedDensity = localStorage.getItem('svara_table_density');
        if (savedDensity === 'nyaman' || savedDensity === 'ringkas') {
          document.documentElement.setAttribute('data-table-density', savedDensity);
        } else {
          document.documentElement.setAttribute('data-table-density', 'nyaman');
        }
      })();
    </script>

    {{-- Jika memakai Vite di Laravel, gunakan: @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    {{-- Untuk uji coba cepat tanpa build, bisa pakai Tailwind Play CDN: --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
      :root {
        --font-sans: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, monospace;
        --bg-canvas: #f4f6f8;
        --bg-surface: #fcfcfd;
        --bg-sidebar: #f8f9fb;
        --bg-subtle: #eceff3;
        --border-hairline: #e2e6ed;
        --text-primary: #1a202c;
        --text-secondary: #525d70;
        --text-muted: #768196;
        --accent-primary: #0f766e;
        --accent-hover: #0d5e58;
        --accent-soft: #e6f4f1;
      }
      [data-light-theme="warm"] {
        --bg-canvas: #f5f2eb;
        --bg-surface: #fcfaf5;
        --bg-sidebar: #f8f5ee;
        --bg-subtle: #ebe6da;
        --border-hairline: #e3ddd0;
        --text-primary: #22201c;
        --text-secondary: #5c574d;
        --text-muted: #7e776a;
        --accent-primary: #0f766e;
        --accent-hover: #0d5e58;
        --accent-soft: #e4f1ee;
      }
      [data-light-theme="crisp"] {
        --bg-canvas: #f8fafc;
        --bg-surface: #ffffff;
        --bg-sidebar: #f8fafc;
        --bg-subtle: #f1f5f9;
        --border-hairline: #e2e8f0;
        --text-primary: #0f172a;
        --text-secondary: #475569;
        --text-muted: #64748b;
        --accent-primary: #0f766e;
        --accent-hover: #0d5e58;
        --accent-soft: #ecfdf5;
      }
      html, body {
        font-family: var(--font-sans);
        background-color: var(--bg-canvas);
        color: var(--text-primary);
      }
      .font-mono-tabular {
        font-family: var(--font-mono);
        font-variant-numeric: tabular-nums;
      }
      [data-table-density="ringkas"] table th,
      [data-table-density="ringkas"] table td {
        padding-top: 0.45rem !important;
        padding-bottom: 0.45rem !important;
      }
    </style>
  </head>
  <body class="min-h-screen flex bg-[var(--bg-canvas)] text-[var(--text-primary)] antialiased">
    @include('layouts.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
      @include('layouts.topbar')

      <main class="flex-1 w-full max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 print:hidden">
        @yield('content')
      </main>
    </div>

    @stack('modals')

    <script>
      // Toggle Sidebar Mobile
      function toggleMobileSidebar(open) {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('mobile-sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
      }

      // Toggle Accordion Inventori
      function toggleInventoriMenu() {
        const sub = document.getElementById('inventori-submenu');
        const chev = document.getElementById('inventori-chevron');
        if (!sub || !chev) return;
        sub.classList.toggle('hidden');
        chev.classList.toggle('rotate-180');
      }

      // Buka / Tutup Modal HTML
      function openModal(id) {
        document.getElementById(id)?.classList.remove('hidden');
      }
      function closeModal(id) {
        document.getElementById(id)?.classList.add('hidden');
      }
    </script>
    @stack('scripts')
  </body>
</html>