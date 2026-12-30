<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIM-TU') — SMP Negeri 1 Sampang</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_smpn1sampang.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        [x-cloak] { display: none !important; }
        .glass-scroll::-webkit-scrollbar { width: 5px; }
        .glass-scroll::-webkit-scrollbar-track { background: transparent; }
        .glass-scroll::-webkit-scrollbar-thumb { background: rgba(14, 165, 233, 0.22); border-radius: 9999px; }
        .glass-scroll::-webkit-scrollbar-thumb:hover { background: rgba(14, 165, 233, 0.4); }

        @keyframes situFadeUp {
            from { opacity: 0; transform: translateY(14px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes situFloatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(16px, -14px) scale(1.04); }
        }
        .anim-enter { animation: situFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .anim-delay-1 { animation-delay: 60ms; }
        .anim-delay-2 { animation-delay: 120ms; }
        .anim-delay-3 { animation-delay: 180ms; }
        .anim-delay-4 { animation-delay: 240ms; }
        .orb-float { animation: situFloatOrb 12s ease-in-out infinite; }

        .glass-card {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 10px 32px -10px rgba(37, 99, 235, 0.10);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
        }
        .glass-kpi {
            background: rgba(255, 255, 255, 0.70);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow: 0 8px 28px -8px rgba(14, 165, 233, 0.12);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.28s ease;
        }
        .glass-kpi:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 36px -10px rgba(14, 165, 233, 0.22);
            border-color: rgba(125, 211, 252, 0.85);
        }
        @keyframes situIconBounce {
            0% { transform: scale(1) rotate(0deg); }
            35% { transform: scale(1.18) rotate(-10deg); }
            70% { transform: scale(1.14) rotate(8deg); }
            100% { transform: scale(1.1) rotate(0deg); }
        }
        .kpi-icon-anim, .banner-icon-anim {
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        }
        .glass-kpi:hover .kpi-icon-anim,
        .banner-glass:hover .banner-icon-anim {
            animation: situIconBounce 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            box-shadow: 0 10px 24px -6px rgba(14, 165, 233, 0.45);
        }
        .kpi-icon-anim:hover,
        .banner-icon-anim:hover {
            animation: situIconBounce 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .glass-card, .glass-kpi { background: white !important; backdrop-filter: none !important; box-shadow: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-sky-50 via-white to-blue-100/75 text-slate-800 antialiased min-h-screen relative overflow-x-clip"
      x-data="{
          sidebarOpen: false,
          sidebarCollapsed: localStorage.getItem('situ_sidebar_collapsed') === 'true',
          toggleCollapse() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              localStorage.setItem('situ_sidebar_collapsed', this.sidebarCollapsed ? 'true' : 'false');
          }
      }">
    {{-- Ambient white-blue glass background blobs --}}
    <div class="no-print fixed -top-32 -left-24 w-96 h-96 rounded-full bg-sky-300/25 blur-3xl pointer-events-none"></div>
    <div class="no-print fixed top-1/3 -right-24 w-[28rem] h-[28rem] rounded-full bg-blue-300/20 blur-3xl pointer-events-none"></div>
    <div class="no-print fixed -bottom-32 left-1/3 w-96 h-96 rounded-full bg-cyan-200/25 blur-3xl pointer-events-none"></div>

    <div class="min-h-screen flex relative z-10">
        {{-- Mobile overlay --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-xs lg:hidden"></div>

        {{-- Collapsible Glassmorphism Sidebar --}}
        <aside :class="[
                   sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                   sidebarCollapsed ? 'lg:w-20' : 'lg:w-64'
               ]"
               class="no-print fixed inset-y-0 left-0 z-40 w-64 bg-white/75 backdrop-blur-2xl border-r border-white/90 text-slate-700 flex flex-col shadow-[8px_0_32px_-12px_rgba(37,99,235,0.14)] transition-all duration-300 ease-in-out lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen shrink-0">

            {{-- Brand + Collapse Toggle --}}
            <div class="h-16 flex items-center justify-between px-3.5 border-b border-sky-100/90 bg-white/50">
                <a href="{{ auth()->user()->hasRole('piket') ? route('kunjungan.index') : route('dashboard') }}"
                   class="flex items-center gap-3 min-w-0"
                   :class="sidebarCollapsed ? 'lg:justify-center lg:w-full' : ''">
                    <div class="w-10 h-10 rounded-xl bg-white border border-sky-200/80 p-1 flex items-center justify-center shadow-sm shrink-0">
                        <img src="{{ asset('images/logo_smpn1sampang.png') }}" alt="Logo SMP Negeri 1 Sampang" class="w-full h-full object-contain">
                    </div>
                    <div class="leading-tight min-w-0" :class="sidebarCollapsed ? 'lg:hidden' : ''">
                        <div class="font-extrabold text-base tracking-wide bg-gradient-to-r from-blue-800 to-cyan-600 bg-clip-text text-transparent">SIM-TU</div>
                        <div class="text-[11px] text-slate-500 truncate">SMP Negeri 1 Sampang</div>
                    </div>
                </a>

                <button type="button"
                        @click="toggleCollapse()"
                        :title="sidebarCollapsed ? 'Perluas Menu' : 'Perkecil Menu'"
                        class="hidden lg:inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-500 hover:text-blue-700 hover:bg-sky-100/70 transition shrink-0"
                        :class="sidebarCollapsed ? 'lg:hidden' : ''">
                    <i data-lucide="panel-left-close" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Expand button when collapsed --}}
            <div x-show="sidebarCollapsed" x-cloak class="hidden lg:flex justify-center pt-2.5 pb-1">
                <button type="button"
                        @click="toggleCollapse()"
                        title="Perluas Menu Navigasi"
                        class="inline-flex items-center justify-center w-10 h-8 rounded-lg text-blue-700 bg-sky-100/70 hover:bg-sky-200/70 border border-sky-200/70 transition">
                    <i data-lucide="panel-left-open" class="w-4 h-4"></i>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto glass-scroll px-2.5 py-3.5 space-y-1 text-sm">
                @php
                    $user = auth()->user();
                    $navClass = fn (string $pattern) => request()->routeIs($pattern)
                        ? 'bg-gradient-to-r from-blue-600 to-sky-500 text-white font-semibold shadow-[0_6px_18px_-4px_rgba(37,99,235,0.45)]'
                        : 'text-slate-600 hover:bg-sky-100/70 hover:text-blue-800';
                @endphp

                @if($user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu'))
                    <a href="{{ route('dashboard') }}" title="Dasbor Utama"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ $navClass('dashboard') }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Dasbor Utama</span>
                    </a>
                @endif

                @if($user->hasRole('admin_tu', 'staf_tu', 'piket'))
                    <div :class="sidebarCollapsed ? 'lg:hidden' : ''" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-sky-700/70">
                        Buku Tamu Digital
                    </div>
                    <div x-show="sidebarCollapsed" x-cloak class="hidden lg:block my-2 border-t border-sky-200/70"></div>
                    <a href="{{ route('kunjungan.index') }}" title="Daftar Kunjungan"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('kunjungan.*') }}">
                        <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Daftar Kunjungan</span>
                    </a>
                    <a href="{{ route('buku-tamu.kiosk') }}" title="Mode Kios Tamu"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all text-slate-600 hover:bg-sky-100/70 hover:text-blue-800">
                        <i data-lucide="tablet" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Mode Kios Tamu</span>
                        <i data-lucide="external-link" :class="sidebarCollapsed ? 'lg:hidden' : ''" class="w-3.5 h-3.5 ml-auto opacity-60"></i>
                    </a>
                @endif

                @if($user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu'))
                    <div :class="sidebarCollapsed ? 'lg:hidden' : ''" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-sky-700/70">
                        Aplikasi Persuratan
                    </div>
                    <div x-show="sidebarCollapsed" x-cloak class="hidden lg:block my-2 border-t border-sky-200/70"></div>
                    <a href="{{ route('surat-masuk.index') }}" title="Surat Masuk & Disposisi"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('surat-masuk.*') }}">
                        <i data-lucide="mail-open" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Surat Masuk &amp; Disposisi</span>
                    </a>
                    <a href="{{ route('surat-keluar.index') }}" title="Surat Keluar"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('surat-keluar.*') }}">
                        <i data-lucide="send" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Surat Keluar</span>
                    </a>
                    <a href="{{ route('sppd.index') }}" title="Perjalanan Dinas (SPPD)"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('sppd.*') }}">
                        <i data-lucide="briefcase" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Perjalanan Dinas (SPPD)</span>
                    </a>
                    <a href="{{ route('surat-umum.index') }}" title="Surat Umum"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('surat-umum.*') }}">
                        <i data-lucide="file-text" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Surat Umum</span>
                    </a>
                    @if($user->hasRole('admin_tu'))
                        <a href="{{ route('klasifikasi-surat.index') }}" title="Klasifikasi Surat"
                           :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('klasifikasi-surat.*') }}">
                            <i data-lucide="tags" class="w-4 h-4 shrink-0"></i>
                            <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Klasifikasi Surat</span>
                        </a>
                    @endif

                    <div :class="sidebarCollapsed ? 'lg:hidden' : ''" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-sky-700/70">
                        Stok Barang (BHP)
                    </div>
                    <div x-show="sidebarCollapsed" x-cloak class="hidden lg:block my-2 border-t border-sky-200/70"></div>
                    <a href="{{ route('bhp.items.index') }}" title="Master Barang BHP"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('bhp.items.*') }}">
                        <i data-lucide="package" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Master Barang BHP</span>
                    </a>
                    <a href="{{ route('bhp.permintaan.index') }}" title="Permintaan Barang (BHP)"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('bhp.permintaan.*') }}">
                        <i data-lucide="inbox" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Permintaan Barang</span>
                    </a>
                    @if($user->hasRole('admin_tu', 'staf_tu'))
                        <a href="{{ route('bhp.masuk.index') }}" title="Barang Masuk"
                           :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('bhp.masuk.*') }}">
                            <i data-lucide="arrow-down-to-line" class="w-4 h-4 shrink-0"></i>
                            <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Barang Masuk</span>
                        </a>
                        <a href="{{ route('bhp.keluar.index') }}" title="Barang Keluar"
                           :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('bhp.keluar.*') }}">
                            <i data-lucide="arrow-up-from-line" class="w-4 h-4 shrink-0"></i>
                            <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Barang Keluar</span>
                        </a>
                    @endif
                    <a href="{{ route('bhp.stock-opname.index') }}" title="Stock Opname"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('bhp.stock-opname.*') }}">
                        <i data-lucide="clipboard-check" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Stock Opname</span>
                    </a>
                    <a href="{{ route('bhp.laporan.index') }}" title="Laporan Mutasi (SPJ)"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('bhp.laporan.*') }}">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Laporan Mutasi (SPJ)</span>
                    </a>
                @endif

                @if($user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu'))
                    <div :class="sidebarCollapsed ? 'lg:hidden' : ''" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-sky-700/70">
                        Kepegawaian
                    </div>
                    <div x-show="sidebarCollapsed" x-cloak class="hidden lg:block my-2 border-t border-sky-200/70"></div>
                    <a href="{{ route('pegawai.index') }}" title="Data Guru & Karyawan"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('pegawai.*') }}">
                        <i data-lucide="id-card" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Data Guru &amp; Karyawan</span>
                    </a>
                @endif

                @if($user->hasRole('admin_tu'))
                    <div :class="sidebarCollapsed ? 'lg:hidden' : ''" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-sky-700/70">
                        Pengaturan
                    </div>
                    <div x-show="sidebarCollapsed" x-cloak class="hidden lg:block my-2 border-t border-sky-200/70"></div>
                    <a href="{{ route('users.index') }}" title="Manajemen Pengguna"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('users.*') }}">
                        <i data-lucide="user-cog" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Manajemen Pengguna</span>
                    </a>
                    <a href="{{ route('monitoring.surat') }}" title="Monitoring Surat"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('monitoring.surat') }}">
                        <i data-lucide="file-search" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Monitoring Surat</span>
                    </a>
                    <a href="{{ route('monitoring.bhp') }}" title="Monitoring Barang Keluar (BHP)"
                       :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all {{ $navClass('monitoring.bhp') }}">
                        <i data-lucide="package-check" class="w-4 h-4 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''" class="truncate">Monitoring Barang (BHP)</span>
                    </a>
                @endif
            </nav>

            {{-- User Footer --}}
            <div class="p-3 border-t border-sky-100/90 bg-white/55">
                <div class="flex items-center gap-3 mb-2.5" :class="sidebarCollapsed ? 'lg:justify-center' : ''">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center font-semibold text-xs text-white shadow-sm shrink-0"
                         title="{{ $user->name }} ({{ $user->role_label }})">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0" :class="sidebarCollapsed ? 'lg:hidden' : ''">
                        <div class="text-sm font-semibold text-slate-800 truncate">{{ $user->name }}</div>
                        <div class="text-[11px] text-slate-500 truncate">{{ $user->role_label }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar Sistem"
                            class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-sky-100/80 hover:bg-red-500 text-slate-700 hover:text-white text-xs font-semibold transition-all">
                        <i data-lucide="log-out" class="w-3.5 h-3.5 shrink-0"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : ''">Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="no-print h-16 bg-white/70 backdrop-blur-xl border-b border-white/90 shadow-[0_4px_24px_-12px_rgba(37,99,235,0.12)] px-4 sm:px-6 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-sky-100/70 transition">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <button @click="toggleCollapse()"
                            class="hidden lg:inline-flex p-2 rounded-xl text-slate-500 hover:text-blue-700 hover:bg-sky-100/70 transition"
                            :title="sidebarCollapsed ? 'Perluas Navigasi' : 'Perkecil Navigasi'">
                        <i data-lucide="panel-left" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-800">@yield('header', 'Dasbor')</h1>
                        @hasSection('subheader')
                            <p class="text-xs text-slate-500 hidden sm:block">@yield('subheader')</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2.5 text-xs text-slate-500"
                     x-data="situNotifier('{{ route('notifications.summary') }}')"
                     x-init="init()">
                    {{-- Notification Bell Dropdown --}}
                    <div class="relative">
                        <button type="button"
                                @click="bellOpen = !bellOpen"
                                title="Notifikasi Sistem"
                                class="relative p-2 rounded-xl bg-white/85 hover:bg-sky-50 border border-sky-200/80 text-slate-600 hover:text-blue-700 shadow-xs transition">
                            <i data-lucide="bell" class="w-4 h-4"></i>
                            <span x-show="alerts.length > 0" x-cloak
                                  x-text="alerts.length"
                                  class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-gradient-to-r from-cyan-500 to-blue-600 text-white text-[10px] font-bold flex items-center justify-center shadow-[0_0_10px_rgba(14,165,233,0.7)] animate-pulse"></span>
                        </button>

                        <div x-show="bellOpen" x-cloak @click.outside="bellOpen = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white/95 backdrop-blur-2xl border border-sky-200/80 shadow-[0_20px_50px_-12px_rgba(14,165,233,0.28)] overflow-hidden z-50">
                            <div class="px-4 py-3 border-b border-sky-100 bg-sky-50/70 flex items-center justify-between">
                                <span class="font-bold text-slate-800 text-xs uppercase tracking-wider">Notifikasi &amp; Pengajuan</span>
                                <span class="text-[11px] font-semibold text-blue-700" x-text="alerts.length + ' Aktif'"></span>
                            </div>
                            <div class="max-h-80 overflow-y-auto divide-y divide-sky-100/80">
                                <template x-if="alerts.length === 0">
                                    <div class="p-6 text-center text-slate-400 text-xs">
                                        Tidak ada pengajuan atau peringatan baru saat ini.
                                    </div>
                                </template>
                                <template x-for="item in alerts" :key="item.key">
                                    <a :href="item.url" class="block p-3.5 hover:bg-sky-50/80 transition">
                                        <div class="flex items-start justify-between gap-2">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-100 text-blue-700" x-text="item.category"></span>
                                            <span class="text-[10px] text-slate-400" x-text="item.time"></span>
                                        </div>
                                        <div class="font-bold text-slate-800 text-xs mt-1" x-text="item.title"></div>
                                        <div class="text-xs text-slate-600 mt-0.5 line-clamp-2" x-text="item.message"></div>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>

                    <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/85 border border-sky-200/80 text-blue-800 font-medium shadow-xs">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-cyan-600"></i>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>

                    {{-- Floating Popup Toast Stack --}}
                    <div class="no-print fixed bottom-4 right-4 z-50 w-[calc(100vw-2rem)] max-w-sm space-y-2.5 pointer-events-none">
                        <template x-for="toast in toasts" :key="toast.key">
                            <div x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 class="pointer-events-auto rounded-2xl bg-white/90 backdrop-blur-2xl border border-cyan-300/80 shadow-[0_18px_45px_-10px_rgba(14,165,233,0.4)] p-4 overflow-hidden relative">
                                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-cyan-400 via-blue-500 to-sky-400"></div>
                                <div class="flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-cyan-700" x-text="toast.category"></span>
                                            <button type="button" @click="dismissToast(toast.key)" class="text-slate-400 hover:text-slate-700 text-xs font-bold px-1">&times;</button>
                                        </div>
                                        <div class="font-bold text-slate-900 text-xs mt-0.5" x-text="toast.title"></div>
                                        <div class="text-xs text-slate-600 mt-0.5 line-clamp-2" x-text="toast.message"></div>
                                        <div class="mt-2.5 flex items-center gap-2">
                                            <a :href="toast.url"
                                               @click="dismissToast(toast.key)"
                                               class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-gradient-to-r from-blue-600 to-sky-500 text-white text-[11px] font-semibold shadow-xs hover:from-blue-700 hover:to-sky-600 transition">
                                                <span>Lihat &amp; Proses &rarr;</span>
                                            </a>
                                            <button type="button" @click="dismissToast(toast.key)" class="text-[11px] text-slate-500 hover:text-slate-700">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 w-full">
                @if(session('success'))
                    <div class="no-print mb-4 flex items-center gap-2.5 px-4 py-3 rounded-xl bg-emerald-50/90 backdrop-blur border border-emerald-200 text-emerald-800 text-sm shadow-xs">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="no-print mb-4 flex items-center gap-2.5 px-4 py-3 rounded-xl bg-red-50/90 backdrop-blur border border-red-200 text-red-800 text-sm shadow-xs">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('info'))
                    <div class="no-print mb-4 flex items-center gap-2.5 px-4 py-3 rounded-xl bg-sky-50/90 backdrop-blur border border-sky-200 text-blue-800 text-sm shadow-xs">
                        <i data-lucide="info" class="w-5 h-5 text-blue-600 shrink-0"></i>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="no-print mb-4 px-4 py-3 rounded-xl bg-red-50/90 backdrop-blur border border-red-200 text-red-800 text-sm shadow-xs">
                        <div class="font-semibold mb-1 flex items-center gap-1.5">
                            <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                            <span>Terjadi kesalahan input:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function situNotifier(endpoint) {
            return {
                bellOpen: false,
                alerts: [],
                toasts: [],
                init() {
                    this.fetchAlerts();
                    setInterval(() => this.fetchAlerts(), 15000);
                },
                async fetchAlerts() {
                    try {
                        const res = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const data = await res.json();
                        this.alerts = Array.isArray(data.alerts) ? data.alerts : [];

                        const seen = JSON.parse(sessionStorage.getItem('situ_seen_notifs') || '[]');
                        const newOnes = this.alerts.filter(a => !seen.includes(a.key));
                        if (newOnes.length > 0) {
                            newOnes.forEach(a => {
                                if (!this.toasts.some(t => t.key === a.key)) {
                                    this.toasts.push(a);
                                }
                                seen.push(a.key);
                            });
                            sessionStorage.setItem('situ_seen_notifs', JSON.stringify(seen.slice(-50)));
                        }
                    } catch (e) {
                        // Abaikan error jaringan sementara
                    }
                },
                dismissToast(key) {
                    this.toasts = this.toasts.filter(t => t.key !== key);
                }
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
    @include('partials.indonesian-datepicker')
    @stack('scripts')
</body>
</html>
