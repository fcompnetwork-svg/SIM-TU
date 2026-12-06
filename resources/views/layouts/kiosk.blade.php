<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Buku Tamu Digital') — SMP Negeri 1 Sampang</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_smpn1sampang.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        [x-cloak] { display: none !important; }
        @keyframes kioskFadeUp {
            from { opacity: 0; transform: translateY(16px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes kioskOrbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(18px, -16px) scale(1.06); }
        }
        @keyframes kioskLogoBounce {
            0% { transform: scale(1) rotate(0deg); }
            35% { transform: scale(1.14) rotate(-8deg); }
            70% { transform: scale(1.10) rotate(6deg); }
            100% { transform: scale(1.06) rotate(0deg); }
        }
        .kiosk-enter { animation: kioskFadeUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .kiosk-orb { animation: kioskOrbFloat 12s ease-in-out infinite; }
        .kiosk-logo-wrap:hover .kiosk-logo-anim { animation: kioskLogoBounce 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        .kiosk-grid-bg {
            background-image:
                linear-gradient(to right, rgba(14, 165, 233, 0.055) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(14, 165, 233, 0.055) 1px, transparent 1px);
            background-size: 32px 32px;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen relative overflow-x-hidden bg-gradient-to-br from-sky-50 via-white to-blue-100/85 text-slate-800 antialiased">
    {{-- Ambient glassmorphism background --}}
    <div class="fixed inset-0 kiosk-grid-bg pointer-events-none"></div>
    <div class="fixed -top-24 -left-20 w-80 h-80 rounded-full bg-cyan-300/30 blur-3xl kiosk-orb pointer-events-none"></div>
    <div class="fixed top-1/3 -right-24 w-96 h-96 rounded-full bg-blue-300/25 blur-3xl kiosk-orb pointer-events-none"></div>
    <div class="fixed -bottom-24 left-1/4 w-80 h-80 rounded-full bg-sky-200/35 blur-3xl kiosk-orb pointer-events-none"></div>

    <header class="sticky top-0 z-30 bg-white/75 backdrop-blur-2xl border-b border-white/90 shadow-[0_6px_28px_-10px_rgba(14,165,233,0.18)] px-3.5 sm:px-6 py-3">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-2.5">
            <div class="kiosk-logo-wrap flex items-center gap-2.5 sm:gap-3.5 min-w-0">
                <div class="kiosk-logo-anim w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white border border-sky-200/80 p-1 flex items-center justify-center shadow-sm shrink-0">
                    <img src="{{ asset('images/logo_smpn1sampang.png') }}" alt="Logo SMP Negeri 1 Sampang" class="w-full h-full object-contain">
                </div>
                <div class="min-w-0">
                    <div class="text-sm sm:text-base font-extrabold tracking-wide bg-gradient-to-r from-blue-900 via-blue-700 to-cyan-600 bg-clip-text text-transparent truncate">
                        BUKU TAMU DIGITAL
                    </div>
                    <div class="text-[11px] sm:text-xs text-slate-500 truncate">
                        SMP Negeri 1 Sampang
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <div class="px-2.5 py-1 rounded-xl bg-sky-50/90 border border-sky-200/80 text-right">
                    <div class="text-[10px] text-slate-500 hidden sm:block">{{ now()->translatedFormat('l, d F Y') }}</div>
                    <div class="text-xs sm:text-sm font-bold text-blue-700 tabular-nums" id="kiosk-clock">{{ now()->format('H:i') }} WIB</div>
                </div>
                @auth
                    <a href="{{ route('kunjungan.index') }}"
                       class="px-3 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-700 hover:to-sky-600 text-xs font-semibold text-white shadow-sm transition flex items-center gap-1.5">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                        <span class="hidden xs:inline sm:inline">Panel</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3 py-2 rounded-xl bg-white/90 hover:bg-sky-50 border border-sky-200/90 text-xs font-semibold text-blue-700 shadow-xs transition flex items-center gap-1.5">
                        <i data-lucide="log-in" class="w-3.5 h-3.5"></i>
                        <span>Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="relative z-10 max-w-7xl mx-auto px-3.5 sm:px-6 py-4 sm:py-8 pb-10">
        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
            const clockEl = document.getElementById('kiosk-clock');
            if (clockEl) {
                setInterval(() => {
                    const now = new Date();
                    const hh = String(now.getHours()).padStart(2, '0');
                    const mm = String(now.getMinutes()).padStart(2, '0');
                    clockEl.textContent = `${hh}:${mm} WIB`;
                }, 15000);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
