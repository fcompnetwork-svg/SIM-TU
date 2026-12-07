<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <title>Masuk Sistem — SIM-TU SMP Negeri 1 Sampang</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_smpn1sampang.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @keyframes floatOrbSlow {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(24px, -20px) scale(1.06); }
        }
        @keyframes floatOrbReverse {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-22px, 18px) scale(1.05); }
        }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(18px) scale(0.985); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes neonRingPulse {
            0%, 100% { box-shadow: 0 0 18px rgba(14, 165, 233, 0.35), 0 0 40px rgba(34, 211, 238, 0.22); }
            50% { box-shadow: 0 0 28px rgba(14, 165, 233, 0.58), 0 0 56px rgba(34, 211, 238, 0.38); }
        }
        @keyframes borderGlowSweep {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .orb-slow { animation: floatOrbSlow 11s ease-in-out infinite; }
        .orb-reverse { animation: floatOrbReverse 13s ease-in-out infinite; }
        .auth-card-enter { animation: fadeSlideUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .logo-neon-pulse { animation: neonRingPulse 3.6s ease-in-out infinite; }
        .neon-line-anim {
            background-size: 200% 200%;
            animation: borderGlowSweep 5s ease infinite;
        }
        .tech-grid-bg {
            background-image:
                linear-gradient(to right, rgba(14, 165, 233, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(14, 165, 233, 0.06) 1px, transparent 1px);
            background-size: 36px 36px;
        }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden bg-gradient-to-br from-sky-50 via-white to-blue-100/80 flex items-center justify-center p-4 sm:p-6 antialiased text-slate-800">
    {{-- Futuristic bright ambient background --}}
    <div class="fixed inset-0 tech-grid-bg pointer-events-none"></div>
    <div class="fixed -top-28 -left-24 w-96 h-96 rounded-full bg-cyan-300/35 blur-3xl orb-slow pointer-events-none"></div>
    <div class="fixed -bottom-28 -right-20 w-[28rem] h-[28rem] rounded-full bg-blue-400/25 blur-3xl orb-reverse pointer-events-none"></div>
    <div class="fixed top-1/3 right-1/4 w-64 h-64 rounded-full bg-sky-300/25 blur-3xl orb-slow pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[920px] auth-card-enter">
        {{-- Outer neon rim --}}
        <div class="p-[1.5px] rounded-3xl bg-gradient-to-br from-cyan-400/70 via-white/90 to-blue-500/60 shadow-[0_24px_70px_-15px_rgba(14,165,233,0.32)]">
            <div class="relative rounded-[22px] bg-white/75 backdrop-blur-2xl overflow-hidden border border-white/80">
                {{-- Top animated neon bar --}}
                <div class="h-1 w-full bg-gradient-to-r from-cyan-400 via-blue-500 to-sky-400 neon-line-anim"></div>

                <div class="grid grid-cols-1 md:grid-cols-12">
                    {{-- Left Panel: Scan QR Buku Tamu Digital (lebih besar, tampil di kiri pada desktop & di bawah pada mobile) --}}
                    <div class="order-2 md:order-1 md:col-span-5 relative overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-cyan-800 text-white p-7 sm:p-8 flex flex-col items-center justify-between text-center">
                        {{-- Ambient glow inside left panel --}}
                        <div class="absolute -top-16 -left-16 w-48 h-48 rounded-full bg-cyan-400/20 blur-2xl pointer-events-none"></div>
                        <div class="absolute -bottom-16 -right-16 w-56 h-56 rounded-full bg-blue-400/20 blur-2xl pointer-events-none"></div>

                        <div class="relative z-10 w-full">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-cyan-300/30 text-[11px] font-semibold tracking-wider uppercase text-cyan-200 mb-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 shadow-[0_0_8px_#22d3ee] animate-pulse"></span>
                                Layanan Mandiri Tamu
                            </div>
                            <h2 class="text-lg sm:text-xl font-extrabold tracking-tight text-white flex items-center justify-center gap-2">
                                <i data-lucide="qr-code" class="w-5 h-5 text-cyan-300 shrink-0"></i>
                                <span>Scan QR Buku Tamu Digital</span>
                            </h2>
                            <p class="text-xs text-sky-100/85 mt-1.5 leading-relaxed max-w-xs mx-auto">
                                Arahkan kamera HP Anda ke barcode 2D di bawah ini untuk mengisi Buku Tamu secara langsung tanpa perlu login.
                            </p>
                        </div>

                        <div class="relative z-10 my-6">
                            <div class="p-4 rounded-3xl bg-white shadow-[0_20px_50px_-12px_rgba(6,182,212,0.55)] ring-4 ring-cyan-300/30 inline-block transition-transform duration-300 hover:scale-[1.03]">
                                {!! \App\Services\QrCodeService::svg(route('buku-tamu.kiosk'), 200) !!}
                            </div>
                            <div class="mt-2.5 text-[11px] font-medium text-cyan-200/90 tracking-wide">
                                Scan menggunakan kamera HP / Google Lens
                            </div>
                        </div>

                        <div class="relative z-10 w-full space-y-2.5">
                            <a href="{{ route('buku-tamu.kiosk') }}"
                               class="w-full py-2.5 px-4 rounded-xl bg-white text-blue-900 hover:bg-cyan-50 font-semibold text-xs sm:text-sm shadow-lg transition-all duration-200 flex items-center justify-center gap-2">
                                <i data-lucide="tablet" class="w-4 h-4 text-cyan-600"></i>
                                <span>Buka Kios Buku Tamu</span>
                                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ route('bhp.permintaan.public') }}"
                               class="w-full py-2 px-4 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-sky-100 font-medium text-xs transition-all duration-200 flex items-center justify-center gap-1.5">
                                <i data-lucide="package-plus" class="w-3.5 h-3.5 text-cyan-300"></i>
                                <span>Form Permintaan Barang (BHP)</span>
                            </a>
                        </div>
                    </div>

                    {{-- Right Panel: Form Login SIM-TU --}}
                    <div class="order-1 md:order-2 md:col-span-7 flex flex-col justify-center">
                        {{-- Header --}}
                        <div class="px-7 sm:px-9 pt-8 pb-4 text-center relative">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-50/90 border border-cyan-200/80 text-[11px] font-semibold tracking-wider uppercase text-sky-700 mb-4 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 shadow-[0_0_8px_#06b6d4] animate-pulse"></span>
                                Portal Administrasi Terpadu
                            </div>

                            <div class="w-20 h-20 mx-auto rounded-2xl bg-white/90 backdrop-blur-md border border-cyan-200/80 flex items-center justify-center p-2 mb-3.5 logo-neon-pulse transition-transform duration-300 hover:scale-105">
                                <img src="{{ asset('images/logo_smpn1sampang.png') }}"
                                     alt="Logo SMP Negeri 1 Sampang"
                                     class="w-full h-full object-contain drop-shadow-sm">
                            </div>

                            <h1 class="text-2xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-blue-800 to-cyan-600 bg-clip-text text-transparent">
                                SIM-TU
                            </h1>
                            <p class="text-xs text-slate-500 mt-1">Sistem Informasi Administrasi Tata Usaha</p>
                            <p class="text-sm font-semibold text-blue-800 mt-0.5">SMP Negeri 1 Sampang</p>
                        </div>

                        {{-- Form --}}
                        <div class="px-7 sm:px-9 pb-8 pt-2">
                            @if(session('success'))
                                <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50/90 backdrop-blur border border-emerald-200 text-emerald-700 text-sm flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="mb-4 px-4 py-3 rounded-xl bg-red-50/90 backdrop-blur border border-red-200 text-red-700 text-sm flex items-center gap-2">
                                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                                    <span>{{ $errors->first() }}</span>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                                    <div class="relative group">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-cyan-500 transition-colors">
                                            <i data-lucide="mail" class="w-4 h-4"></i>
                                        </span>
                                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                               placeholder="nama@smpn1sampang.sch.id"
                                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/80 backdrop-blur border border-sky-200/90 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 focus:shadow-[0_0_20px_rgba(6,182,212,0.2)] outline-none transition-all duration-200">
                                    </div>
                                </div>

                                <div>
                                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                                    <div class="relative group">
                                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-cyan-500 transition-colors">
                                            <i data-lucide="lock" class="w-4 h-4"></i>
                                        </span>
                                        <input type="password" id="password" name="password" required
                                               placeholder="••••••••"
                                               class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-white/80 backdrop-blur border border-sky-200/90 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 focus:shadow-[0_0_20px_rgba(6,182,212,0.2)] outline-none transition-all duration-200">
                                        <button type="button" onclick="togglePassword()" aria-label="Tampilkan sandi"
                                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-cyan-600 transition-colors">
                                            <i data-lucide="eye" id="eye-icon" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between text-xs pt-0.5 gap-2">
                                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer select-none">
                                        <input type="checkbox" name="remember" class="rounded border-sky-300 text-cyan-600 focus:ring-cyan-400">
                                        <span>Ingat sesi saya</span>
                                    </label>
                                    <span class="text-[11px] text-slate-400">Akses Khusus Pegawai</span>
                                </div>

                                <button type="submit"
                                        class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-cyan-500 via-blue-600 to-sky-500 hover:from-cyan-400 hover:via-blue-500 hover:to-sky-400 text-white font-semibold text-sm shadow-[0_10px_28px_-6px_rgba(14,165,233,0.65)] hover:shadow-[0_14px_34px_-6px_rgba(6,182,212,0.85)] active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2">
                                    <i data-lucide="log-in" class="w-4 h-4"></i>
                                    <span>Masuk ke Sistem</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                window.location.reload();
            }
        });
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</body>
</html>
