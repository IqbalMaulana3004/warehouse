<!doctype html>
<html lang="id" data-light-theme="soft">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk — Svara Inventori WH 009</title>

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
      })();
    </script>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
      :root {
        --font-sans: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, monospace;
        --bg-canvas: #f4f6f8;
        --bg-surface: #fcfcfd;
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
    </style>
  </head>
  <body class="min-h-screen flex flex-col justify-center items-center px-4 py-10 bg-[var(--bg-canvas)] text-[var(--text-primary)] antialiased">
    <div class="w-full max-w-[420px] space-y-6">
      {{-- Brand Header --}}
      <div class="flex flex-col items-center text-center space-y-2.5">
        <span class="w-11 h-11 rounded-xl bg-[var(--accent-primary)] text-white flex items-center justify-center shadow-xs">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
            <path d="m3.3 7 8.7 5 8.7-5" /><path d="M12 22V12" />
          </svg>
        </span>
        <div>
          <h1 class="text-xl font-bold tracking-tight text-[var(--text-primary)]">Svara Inventori</h1>
          <p class="text-xs text-[var(--text-secondary)] mt-0.5">
            WH 009 — Kota Banjarmasin · Sistem Gudang Operasional
          </p>
        </div>
      </div>

      {{-- Card Login --}}
      <div class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-6 sm:p-7 shadow-xs space-y-5">
        <div>
          <h2 class="text-base font-semibold text-[var(--text-primary)]">Masuk ke Akun Gudang</h2>
          <p class="text-xs text-[var(--text-secondary)] mt-0.5">
            Masukkan email dan kata sandi terdaftar untuk mengelola stok dan BASTB.
          </p>
        </div>

        @if(session('status'))
          <div class="px-3.5 py-2.5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs font-medium">
            {{ session('status') }}
          </div>
        @endif

        @if($errors->any())
          <div class="px-3.5 py-2.5 rounded-lg border border-red-200 bg-red-50 text-red-800 text-xs space-y-0.5">
            @foreach($errors->all() as $error)
              <p>{{ $error }}</p>
            @endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
          @csrf

          <div>
            <label for="email" class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">
              Email
            </label>
            <input
              id="email"
              name="email"
              type="email"
              required
              autofocus
              autocomplete="email"
              value="{{ old('email') }}"
              placeholder="nama@perusahaan.co.id"
              class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-canvas)] text-sm text-[var(--text-primary)] focus:outline-none focus:border-[var(--accent-primary)]"
            />
          </div>

          <div>
            <label for="password" class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">
              Kata Sandi
            </label>
            <div class="relative">
              <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="w-full px-3.5 py-2.5 pr-16 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-canvas)] text-sm text-[var(--text-primary)] focus:outline-none focus:border-[var(--accent-primary)]"
              />
              <button
                type="button"
                onclick="togglePasswordVisibility()"
                id="btn-toggle-pass"
                class="absolute inset-y-0 right-2.5 px-2 text-xs font-medium text-[var(--text-muted)] hover:text-[var(--text-primary)]"
              >
                Lihat
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between pt-0.5">
            <label class="inline-flex items-center gap-2 text-xs text-[var(--text-secondary)] cursor-pointer select-none">
              <input
                type="checkbox"
                name="remember"
                value="1"
                class="rounded border-[var(--border-hairline)] text-[var(--accent-primary)] focus:ring-0"
              />
              <span>Ingat saya</span>
            </label>
          </div>

          <button
            type="submit"
            class="w-full py-2.5 px-4 rounded-lg text-sm font-semibold text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors"
          >
            Masuk
          </button>
        </form>
      </div>

      <p class="text-center text-xs text-[var(--text-muted)]">
        Akses terbatas untuk petugas gudang WH 009 Kota Banjarmasin.
      </p>
    </div>

    <script>
      function togglePasswordVisibility() {
        const input = document.getElementById('password');
        const btn = document.getElementById('btn-toggle-pass');
        if (!input || !btn) return;
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        btn.textContent = hidden ? 'Tutup' : 'Lihat';
      }
    </script>
  </body>
</html>