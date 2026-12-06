@extends('layouts.app')

@section('title', 'Dasbor Utama')
@section('header', 'Dasbor Utama')
@section('subheader', 'Ringkasan aktivitas administrasi Tata Usaha SMP Negeri 1 Sampang')

@section('content')
    @php
        $totalPersuratan = $suratMasukBulanIni + $suratKeluarBulanIni + $sppdBulanIni + $suratUmumBulanIni;
    @endphp

    {{-- Glass Hero Banner --}}
    <div class="banner-glass anim-enter relative overflow-hidden mb-6 rounded-2xl bg-gradient-to-r from-blue-800 via-blue-700 to-cyan-600 text-white border border-blue-500/40 shadow-[0_14px_35px_-10px_rgba(37,99,235,0.48)] p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-cyan-300/20 blur-2xl pointer-events-none"></div>
        <div class="absolute left-1/3 -bottom-14 w-40 h-40 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex items-center gap-4">
            <div class="banner-icon-anim w-14 h-14 rounded-2xl bg-white/95 border border-white/60 p-1.5 shadow-lg flex items-center justify-center shrink-0 cursor-pointer">
                <img src="{{ asset('images/logo_smpn1sampang.png') }}" alt="Logo SMP Negeri 1 Sampang" class="w-full h-full object-contain">
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-[11px] font-semibold text-white mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-300 animate-pulse"></span>
                    Sistem Informasi Tata Usaha
                </div>
                <h2 class="text-lg sm:text-xl font-extrabold text-white">
                    Selamat Datang, {{ auth()->user()->name }}
                </h2>
                <p class="text-xs text-sky-100 mt-0.5">
                    Pantau layanan buku tamu, persuratan, disposisi, dan stok BHP secara real-time.
                </p>
            </div>
        </div>

        <div class="relative z-10 flex flex-wrap items-center gap-2">
            @if(auth()->user()->hasRole('admin_tu', 'staf_tu'))
                <a href="{{ route('surat-masuk.create') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white text-blue-800 hover:bg-sky-50 text-xs font-bold shadow-sm transition">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Catat Surat Masuk</span>
                </a>
                <a href="{{ route('sppd.create') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/35 text-white text-xs font-semibold shadow-xs transition">
                    <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                    <span>Buat SPPD / SPT</span>
                </a>
            @endif
        </div>
    </div>

    {{-- Glass KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="glass-kpi anim-enter anim-delay-1 group rounded-2xl p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold text-sky-700/80 uppercase tracking-wider">Tamu Hari Ini</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1.5">{{ $tamuHariIni }}</p>
                    <p class="text-xs text-blue-700 font-medium mt-1.5 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        {{ $tamuAktif }} masih berada di lokasi
                    </p>
                </div>
                <div class="kpi-icon-anim w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500/15 to-cyan-400/20 border border-sky-200/70 text-blue-600 flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <div class="glass-kpi anim-enter anim-delay-2 group rounded-2xl p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold text-sky-700/80 uppercase tracking-wider">Persuratan Bulan Ini</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1.5">{{ $totalPersuratan }}</p>
                    <p class="text-[11px] text-slate-500 mt-1.5">
                        {{ $suratMasukBulanIni }} Masuk &bull; {{ $suratKeluarBulanIni }} Keluar &bull; {{ $sppdBulanIni }} SPPD &bull; {{ $suratUmumBulanIni }} Umum
                    </p>
                </div>
                <div class="kpi-icon-anim w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500/15 to-blue-400/20 border border-indigo-200/70 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="mail" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <div class="glass-kpi anim-enter anim-delay-3 group rounded-2xl p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold text-sky-700/80 uppercase tracking-wider">Disposisi Belum Selesai</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1.5">{{ $disposisiBelumSelesai }}</p>
                    <p class="text-xs text-amber-600 font-medium mt-1.5">Perlu tindak lanjut segera</p>
                </div>
                <div class="kpi-icon-anim w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500/15 to-orange-400/20 border border-amber-200/70 text-amber-600 flex items-center justify-center">
                    <i data-lucide="clock" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <div class="glass-kpi anim-enter anim-delay-4 group rounded-2xl p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold text-sky-700/80 uppercase tracking-wider">Peringatan Stok BHP</p>
                    <p class="text-3xl font-extrabold {{ $jumlahStokMenipis > 0 ? 'text-red-600' : 'text-emerald-600' }} mt-1.5">{{ $jumlahStokMenipis }}</p>
                    <p class="text-xs text-slate-500 mt-1.5">Item di bawah batas minimum</p>
                </div>
                <div class="kpi-icon-anim w-12 h-12 rounded-2xl {{ $jumlahStokMenipis > 0 ? 'bg-red-500/15 border-red-200/70 text-red-600' : 'bg-emerald-500/15 border-emerald-200/70 text-emerald-600' }} border flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Smooth Glassmorphism Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="rounded-2xl bg-white/65 backdrop-blur-xl border border-white/90 p-5 sm:p-6 shadow-[0_8px_32px_rgba(37,99,235,0.08)]">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Tren Kunjungan Tamu (7 Hari Terakhir)</h2>
                    <p class="text-xs text-slate-500">Jumlah tamu yang melakukan check-in harian</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-sky-100/80 text-blue-700 text-[11px] font-semibold border border-sky-200/70">
                    Harian
                </span>
            </div>
            <div class="h-64">
                <canvas id="guestTrendChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl bg-white/65 backdrop-blur-xl border border-white/90 p-5 sm:p-6 shadow-[0_8px_32px_rgba(37,99,235,0.08)]">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Mutasi Barang BHP (7 Hari Terakhir)</h2>
                    <p class="text-xs text-slate-500">Perbandingan jumlah barang masuk dan barang keluar</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-sky-100/80 text-blue-700 text-[11px] font-semibold border border-sky-200/70">
                    Stok BHP
                </span>
            </div>
            <div class="h-64">
                <canvas id="bhpMutationChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Modern Glass Tables --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl bg-white/65 backdrop-blur-xl border border-white/90 shadow-[0_8px_32px_rgba(37,99,235,0.08)] overflow-hidden">
            <div class="px-5 py-4 border-b border-sky-100/90 bg-white/40 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <h2 class="text-sm font-bold text-slate-800">5 Surat Masuk Terbaru</h2>
                </div>
                <a href="{{ route('surat-masuk.index') }}" class="text-xs font-semibold text-blue-600 hover:text-cyan-600 transition">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-sky-50/75 text-sky-900/70 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Agenda / Pengirim</th>
                            <th class="px-4 py-3 font-semibold">Perihal</th>
                            <th class="px-4 py-3 font-semibold">Disposisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100/80">
                        @forelse($suratMasukTerbaru as $surat)
                            @php $lastDisp = $surat->dispositions->first(); @endphp
                            <tr class="hover:bg-sky-50/60 transition-colors">
                                <td class="px-4 py-3">
                                    @can('view', $surat)
                                        <a href="{{ route('surat-masuk.show', $surat) }}" class="font-semibold text-blue-700 hover:text-cyan-600 hover:underline block">
                                            {{ $surat->nomor_agenda }}
                                        </a>
                                    @else
                                        <span class="font-semibold text-slate-700 block">{{ $surat->nomor_agenda }}</span>
                                    @endcan
                                    <span class="text-xs text-slate-500">{{ $surat->pengirim }}</span>
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    <div class="line-clamp-2 text-xs">{{ $surat->perihal }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($lastDisp)
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold
                                            {{ $lastDisp->status === 'Selesai' ? 'bg-emerald-100/90 text-emerald-700' : ($lastDisp->status === 'Diproses' ? 'bg-blue-100/90 text-blue-700' : 'bg-amber-100/90 text-amber-700') }}">
                                            {{ $lastDisp->status }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100/90 text-slate-600">
                                            Belum Ada
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-400 text-xs">Belum ada data surat masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl bg-white/65 backdrop-blur-xl border border-white/90 shadow-[0_8px_32px_rgba(37,99,235,0.08)] overflow-hidden">
            <div class="px-5 py-4 border-b border-sky-100/90 bg-white/40 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                    <h2 class="text-sm font-bold text-slate-800">Barang dengan Stok Menipis</h2>
                </div>
                <a href="{{ route('bhp.items.index', ['menipis' => 1]) }}" class="text-xs font-semibold text-blue-600 hover:text-cyan-600 transition">Kelola Stok &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-sky-50/75 text-sky-900/70 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Barang</th>
                            <th class="px-4 py-3 text-center font-semibold">Stok</th>
                            <th class="px-4 py-3 text-center font-semibold">Min</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100/80">
                        @forelse($stokMenipisItems as $item)
                            <tr class="hover:bg-sky-50/60 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-800 text-xs">{{ $item->nama_barang }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $item->kode_barang }} &bull; {{ $item->kategori }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100/90 text-red-700">
                                        {{ $item->stok_saat_ini }} {{ $item->satuan }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-500">
                                    {{ $item->stok_minimum }} {{ $item->satuan }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('bhp.items.kartu-stok', $item) }}" class="text-xs text-blue-600 hover:text-cyan-600 hover:underline font-semibold">
                                        Kartu Stok
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-emerald-600 text-xs font-medium">
                                    Semua stok barang dalam kondisi aman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const labels = @json($labels);
        const guestData = @json($guestChartData);
        const masukData = @json($bhpMasukData);
        const keluarData = @json($bhpKeluarData);

        const guestCanvas = document.getElementById('guestTrendChart');
        if (guestCanvas && window.Chart) {
            const gCtx = guestCanvas.getContext('2d');
            const gFill = gCtx.createLinearGradient(0, 0, 0, 260);
            gFill.addColorStop(0, 'rgba(14, 165, 233, 0.34)');
            gFill.addColorStop(0.65, 'rgba(37, 99, 235, 0.10)');
            gFill.addColorStop(1, 'rgba(255, 255, 255, 0.0)');

            new Chart(gCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Tamu',
                        data: guestData,
                        borderColor: '#0284c7',
                        backgroundColor: gFill,
                        borderWidth: 3,
                        tension: 0.44,
                        fill: true,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#0ea5e9',
                        pointBorderWidth: 2.5,
                        pointRadius: 4.5,
                        pointHoverRadius: 6.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.88)',
                            padding: 10,
                            cornerRadius: 10,
                            displayColors: false
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#64748b', font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(148, 163, 184, 0.18)', borderDash: [4, 4] },
                            ticks: { precision: 0, color: '#64748b', font: { size: 11 } }
                        }
                    }
                }
            });
        }

        const bhpCanvas = document.getElementById('bhpMutationChart');
        if (bhpCanvas && window.Chart) {
            const bCtx = bhpCanvas.getContext('2d');
            const masukGrad = bCtx.createLinearGradient(0, 0, 0, 240);
            masukGrad.addColorStop(0, '#0ea5e9');
            masukGrad.addColorStop(1, '#2563eb');

            const keluarGrad = bCtx.createLinearGradient(0, 0, 0, 240);
            keluarGrad.addColorStop(0, '#93c5fd');
            keluarGrad.addColorStop(1, '#64748b');

            new Chart(bCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Barang Masuk', data: masukData, backgroundColor: masukGrad, borderRadius: 8, barPercentage: 0.65 },
                        { label: 'Barang Keluar', data: keluarData, backgroundColor: keluarGrad, borderRadius: 8, barPercentage: 0.65 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, boxWidth: 8, color: '#475569', font: { size: 11 } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.88)',
                            padding: 10,
                            cornerRadius: 10
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#64748b', font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(148, 163, 184, 0.18)', borderDash: [4, 4] },
                            ticks: { precision: 0, color: '#64748b', font: { size: 11 } }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
