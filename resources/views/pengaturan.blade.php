@extends('layouts.app')

@section('title', 'Pengaturan — WH 009')
@section('breadcrumb_title', 'Pengaturan Sistem')

@section('content')
<div class="space-y-6 max-w-4xl">
  <div>
    <h1 class="text-2xl font-bold tracking-tight text-[var(--text-primary)]">Pengaturan Sistem</h1>
    <p class="text-sm text-[var(--text-secondary)] mt-1">
      Atur nuansa mode terang nyaman di mata, identitas gudang & PIC, serta cadangan data inventori.
    </p>
  </div>

  {{-- Notifikasi Sukses / Validasi --}}
  @if(session('success'))
    <div class="px-4 py-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm">
      {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="px-4 py-3 rounded-xl border border-red-200 bg-red-50 text-red-800 text-sm">
      <p class="font-semibold mb-1">Gagal menyimpan pengaturan:</p>
      <ul class="list-disc list-inside space-y-0.5 text-xs">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- 1. Kenyamanan Tampilan & Kepadatan Tabel --}}
  <section class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-[var(--border-hairline)]">
      <div>
        <h2 class="text-base font-semibold text-[var(--text-primary)]">Kenyamanan Tampilan (Mode Terang)</h2>
        <p class="text-xs text-[var(--text-secondary)] mt-0.5">
          Pilih palet latar lembut tanpa silau untuk penggunaan gudang jangka panjang. Tersimpan otomatis di browser.
        </p>
      </div>
      <span id="active-theme-label" class="text-xs font-mono-tabular font-medium text-[var(--accent-primary)]">
        Aktif: Soft Paper
      </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5" id="theme-preset-grid">
      <button
        type="button"
        data-theme-option="soft"
        onclick="applyLightTheme('soft')"
        class="theme-card text-left p-4 rounded-xl border border-[var(--border-hairline)] hover:border-[var(--accent-primary)] transition-colors space-y-2.5"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded border border-slate-300" style="background:#f4f6f8;"></span>
            <span class="w-4 h-4 rounded border border-slate-300" style="background:#fcfcfd;"></span>
            <span class="w-4 h-4 rounded" style="background:#0f766e;"></span>
          </div>
          <span class="theme-check hidden text-xs font-semibold text-[var(--accent-primary)]">Aktif</span>
        </div>
        <div>
          <p class="text-sm font-semibold text-[var(--text-primary)]">Kertas Lembut (Soft Paper)</p>
          <p class="text-xs text-[var(--text-secondary)] mt-1">Latar abu-mineral lembut peredam silau layar.</p>
        </div>
      </button>

      <button
        type="button"
        data-theme-option="warm"
        onclick="applyLightTheme('warm')"
        class="theme-card text-left p-4 rounded-xl border border-[var(--border-hairline)] hover:border-[var(--accent-primary)] transition-colors space-y-2.5"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded border border-stone-300" style="background:#f5f2eb;"></span>
            <span class="w-4 h-4 rounded border border-stone-300" style="background:#fcfaf5;"></span>
            <span class="w-4 h-4 rounded" style="background:#0f766e;"></span>
          </div>
          <span class="theme-check hidden text-xs font-semibold text-[var(--accent-primary)]">Aktif</span>
        </div>
        <div>
          <p class="text-sm font-semibold text-[var(--text-primary)]">Pasir Hangat (Warm Sand)</p>
          <p class="text-xs text-[var(--text-secondary)] mt-1">Nuansa gading hangat dengan cahaya biru minimal.</p>
        </div>
      </button>

      <button
        type="button"
        data-theme-option="crisp"
        onclick="applyLightTheme('crisp')"
        class="theme-card text-left p-4 rounded-xl border border-[var(--border-hairline)] hover:border-[var(--accent-primary)] transition-colors space-y-2.5"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded border border-slate-300" style="background:#f8fafc;"></span>
            <span class="w-4 h-4 rounded border border-slate-300" style="background:#ffffff;"></span>
            <span class="w-4 h-4 rounded" style="background:#0f766e;"></span>
          </div>
          <span class="theme-check hidden text-xs font-semibold text-[var(--accent-primary)]">Aktif</span>
        </div>
        <div>
          <p class="text-sm font-semibold text-[var(--text-primary)]">Cerah Klasik (Crisp Mineral)</p>
          <p class="text-xs text-[var(--text-secondary)] mt-1">Putih bersih dengan kontras teks lebih tegas.</p>
        </div>
      </button>
    </div>

    <div class="pt-4 border-t border-[var(--border-hairline)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <p class="text-sm font-medium text-[var(--text-primary)]">Kepadatan Baris Tabel</p>
        <p class="text-xs text-[var(--text-secondary)]">
          Sesuaikan jarak baris pada Daftar Barang, Stok, dan Laporan.
        </p>
      </div>
      <div class="inline-flex items-center p-1 rounded-lg bg-[var(--bg-subtle)] self-start">
        <button
          type="button"
          data-density-option="nyaman"
          onclick="applyTableDensity('nyaman')"
          class="density-btn px-3 py-1.5 rounded-md text-xs font-medium transition-colors"
        >
          Nyaman
        </button>
        <button
          type="button"
          data-density-option="ringkas"
          onclick="applyTableDensity('ringkas')"
          class="density-btn px-3 py-1.5 rounded-md text-xs font-medium transition-colors"
        >
          Ringkas
        </button>
      </div>
    </div>
  </section>

  {{-- 2. Profil Gudang & PIC --}}
  <section class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-6">
    <div class="pb-4 border-b border-[var(--border-hairline)] mb-5">
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Profil Gudang & Penanggung Jawab (PIC)</h2>
      <p class="text-xs text-[var(--text-secondary)] mt-0.5">
        Informasi ini digunakan pada header aplikasi, penomoran dokumen BASTB, dan batas peringatan stok default.
      </p>
    </div>

    <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Kode Gudang</label>
          <input
            type="text"
            name="code"
            required
            maxlength="30"
            value="{{ old('code', $warehouse->code ?? 'WH 009') }}"
            placeholder="Contoh: WH 009"
            class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-sm font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Kode Dokumen BASTB</label>
          <input
            type="text"
            name="doc_code"
            required
            maxlength="20"
            value="{{ old('doc_code', $warehouse->doc_code ?? 'WHBJM') }}"
            placeholder="Contoh: WHBJM"
            class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-sm font-mono-tabular uppercase focus:outline-none focus:border-[var(--accent-primary)]"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Stok Minimum Default</label>
          <input
            type="number"
            name="default_min_stock"
            min="0"
            required
            value="{{ old('default_min_stock', $warehouse->default_min_stock ?? 5) }}"
            class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-sm font-mono-tabular focus:outline-none focus:border-[var(--accent-primary)]"
          />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Nama Lokasi / Kota Gudang</label>
          <input
            type="text"
            name="name"
            required
            maxlength="120"
            value="{{ old('name', $warehouse->name ?? 'Kota Banjarmasin') }}"
            placeholder="Contoh: Kota Banjarmasin"
            class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-sm focus:outline-none focus:border-[var(--accent-primary)]"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Nama PIC Gudang</label>
          <input
            type="text"
            name="manager_name"
            required
            maxlength="120"
            value="{{ old('manager_name', $warehouse->manager_name ?? 'Iqbal Maulana') }}"
            placeholder="Contoh: Iqbal Maulana"
            class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-sm focus:outline-none focus:border-[var(--accent-primary)]"
          />
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Alamat Gudang (Opsional)</label>
        <textarea
          name="address"
          rows="2"
          placeholder="Alamat lengkap gudang operasional..."
          class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-sm focus:outline-none focus:border-[var(--accent-primary)]"
        >{{ old('address', $warehouse->address ?? '') }}</textarea>
      </div>

      <div class="pt-2 flex items-center justify-end gap-3">
        <button
          type="submit"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors"
        >
          Simpan Profil Gudang
        </button>
      </div>
    </form>
  </section>

  {{-- 3. Keamanan Akun (Ganti Kata Sandi) --}}
  <section class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-6">
    <div class="pb-4 border-b border-[var(--border-hairline)] mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-base font-semibold text-[var(--text-primary)]">Keamanan Akun & Kata Sandi</h2>
        <p class="text-xs text-[var(--text-secondary)] mt-0.5">
          Perbarui kata sandi akun yang sedang masuk ({{ auth()->user()->email ?? 'petugas gudang' }}).
        </p>
      </div>
    </div>

    <form method="POST" action="{{ Route::has('settings.password') ? route('settings.password') : url('/pengaturan/password') }}" class="space-y-4">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Kata Sandi Saat Ini</label>
          <input
            type="password"
            name="current_password"
            required
            autocomplete="current-password"
            class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-sm focus:outline-none focus:border-[var(--accent-primary)]"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Kata Sandi Baru (Min. 8 karakter)</label>
          <input
            type="password"
            name="password"
            required
            minlength="8"
            autocomplete="new-password"
            class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-sm focus:outline-none focus:border-[var(--accent-primary)]"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-[var(--text-secondary)] mb-1.5">Ulangi Kata Sandi Baru</label>
          <input
            type="password"
            name="password_confirmation"
            required
            minlength="8"
            autocomplete="new-password"
            class="w-full px-3.5 py-2.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-sm focus:outline-none focus:border-[var(--accent-primary)]"
          />
        </div>
      </div>

      <div class="pt-2 flex items-center justify-end">
        <button
          type="submit"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-hover)] transition-colors"
        >
          Perbarui Kata Sandi
        </button>
      </div>
    </form>
  </section>

  {{-- 4. Cadangan Data & Ringkasan Database --}}
  <section class="bg-[var(--bg-surface)] border border-[var(--border-hairline)] rounded-xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h2 class="text-base font-semibold text-[var(--text-primary)]">Cadangan Data Gudang (Backup JSON)</h2>
      <p class="text-xs text-[var(--text-secondary)] mt-1">
        Unduh salinan lengkap seluruh data master barang, kategori, inbound, outbound & BASTB, defect, dan stock opname.
      </p>
      @if(isset($stats))
        <p class="text-xs text-[var(--text-muted)] font-mono-tabular mt-2">
          Master: {{ $stats['items'] ?? 0 }} barang · Inbound: {{ $stats['inbounds'] ?? 0 }} · Outbound: {{ $stats['outbounds'] ?? 0 }} · Defect: {{ $stats['defects'] ?? 0 }} · Opname: {{ $stats['opnames'] ?? 0 }}
        </p>
      @endif
    </div>
    <div class="flex items-center gap-2.5 shrink-0">
      <a
        href="{{ route('settings.backup') }}"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors whitespace-nowrap"
      >
        Cadangkan JSON
      </a>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
  const themeNames = {
    soft: 'Soft Paper',
    warm: 'Warm Sand',
    crisp: 'Crisp Mineral'
  };

  function syncSettingsUI() {
    const activeTheme = document.documentElement.getAttribute('data-light-theme') || 'soft';
    const activeDensity = document.documentElement.getAttribute('data-table-density') || 'nyaman';

    const labelEl = document.getElementById('active-theme-label');
    if (labelEl) {
      labelEl.textContent = 'Aktif: ' + (themeNames[activeTheme] || 'Soft Paper');
    }

    document.querySelectorAll('.theme-card').forEach(function (card) {
      const isSelected = card.getAttribute('data-theme-option') === activeTheme;
      card.classList.toggle('border-[var(--accent-primary)]', isSelected);
      card.classList.toggle('bg-[var(--accent-soft)]/40', isSelected);
      card.classList.toggle('border-[var(--border-hairline)]', !isSelected);
      const badge = card.querySelector('.theme-check');
      if (badge) badge.classList.toggle('hidden', !isSelected);
    });

    document.querySelectorAll('.density-btn').forEach(function (btn) {
      const isSelected = btn.getAttribute('data-density-option') === activeDensity;
      btn.classList.toggle('bg-[var(--bg-surface)]', isSelected);
      btn.classList.toggle('text-[var(--text-primary)]', isSelected);
      btn.classList.toggle('font-semibold', isSelected);
      btn.classList.toggle('shadow-xs', isSelected);
      btn.classList.toggle('text-[var(--text-secondary)]', !isSelected);
    });
  }

  function applyLightTheme(theme) {
    document.documentElement.setAttribute('data-light-theme', theme);
    localStorage.setItem('svara_light_theme', theme);
    syncSettingsUI();
  }

  function applyTableDensity(density) {
    document.documentElement.setAttribute('data-table-density', density);
    localStorage.setItem('svara_table_density', density);
    syncSettingsUI();
  }

  document.addEventListener('DOMContentLoaded', syncSettingsUI);
</script>
@endpush