@php
    $accentMap = [
        'blue' => 'from-blue-500/15 to-cyan-400/20 border-sky-200/80 text-blue-600',
        'cyan' => 'from-cyan-500/15 to-sky-400/20 border-cyan-200/80 text-cyan-600',
        'indigo' => 'from-indigo-500/15 to-blue-400/20 border-indigo-200/80 text-indigo-600',
        'emerald' => 'from-emerald-500/15 to-teal-400/20 border-emerald-200/80 text-emerald-600',
        'amber' => 'from-amber-500/15 to-orange-400/20 border-amber-200/80 text-amber-600',
        'red' => 'from-red-500/15 to-rose-400/20 border-red-200/80 text-red-600',
        'slate' => 'from-slate-500/10 to-sky-400/15 border-slate-200/80 text-slate-600',
    ];
    $colClass = count($cards ?? []) === 3 ? 'sm:grid-cols-3' : 'sm:grid-cols-2 xl:grid-cols-4';
@endphp

<div class="mb-6 space-y-4">
    <div class="banner-glass anim-enter relative overflow-hidden rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-blue-800 via-blue-700 to-cyan-600 text-white shadow-[0_14px_34px_-10px_rgba(37,99,235,0.48)] border border-blue-500/40">
        {{-- Decorative glass light accents --}}
        <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-cyan-300/20 blur-2xl pointer-events-none"></div>
        <div class="absolute right-1/4 -bottom-12 w-36 h-36 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex items-center gap-4">
            <div class="banner-icon-anim w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md border border-white/35 text-white flex items-center justify-center shadow-lg shrink-0 cursor-pointer">
                <i data-lucide="{{ $icon ?? 'layout-grid' }}" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg sm:text-xl font-extrabold tracking-tight text-white drop-shadow-xs">{{ $title }}</h2>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-[10px] font-bold uppercase tracking-wider text-white">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-300 animate-pulse"></span>
                        SIM-TU
                    </span>
                </div>
                @if(!empty($subtitle))
                    <p class="text-xs sm:text-sm text-sky-100 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
        @if(!empty($badge))
            <div class="relative z-10 text-xs font-bold text-white bg-white/20 backdrop-blur-md border border-white/35 px-3.5 py-2 rounded-xl shadow-xs self-start sm:self-center shrink-0">
                {{ $badge }}
            </div>
        @endif
    </div>

    @if(!empty($cards))
        <div class="grid grid-cols-1 {{ $colClass }} gap-4">
            @foreach($cards as $idx => $card)
                @php
                    $color = $accentMap[$card['color'] ?? 'blue'] ?? $accentMap['blue'];
                    $delayClass = 'anim-delay-' . min($idx + 1, 4);
                @endphp
                <div class="glass-kpi anim-enter {{ $delayClass }} rounded-2xl p-4 sm:p-5 group">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-sky-800/70 truncate">{{ $card['label'] }}</p>
                            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $card['value'] }}</p>
                            @if(!empty($card['sub']))
                                <p class="text-xs text-slate-500 mt-1 truncate">{{ $card['sub'] }}</p>
                            @endif
                        </div>
                        <div class="kpi-icon-anim w-11 h-11 rounded-xl bg-gradient-to-br {{ $color }} border flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $card['icon'] ?? 'activity' }}" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

