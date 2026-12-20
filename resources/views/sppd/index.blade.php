@extends('layouts.app')

@section('title', 'Surat Perjalanan Dinas (SPPD)')
@section('header', 'Surat Perjalanan Dinas (SPPD)')
@section('subheader', 'Pengajuan, persetujuan pimpinan, dan cetak lembar SPPD')

@section('content')
    @php
        $totalSppd = \App\Models\OfficialTravel::count();
        $sppdBulanIni = \App\Models\OfficialTravel::whereMonth('tanggal_berangkat', now()->month)->whereYear('tanggal_berangkat', now()->year)->count();
        $sppdDisetujui = \App\Models\OfficialTravel::where('status', 'Disetujui')->count();
        $sppdMenunggu = \App\Models\OfficialTravel::where('status', 'Diajukan')->count();
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'briefcase',
        'title' => 'Dasbor SPT & SPPD',
        'subtitle' => 'Monitoring pengajuan Surat Perintah Tugas, persetujuan pimpinan, dan lembar SPPD.',
        'badge' => 'Bulan ' . now()->translatedFormat('F Y'),
        'cards' => [
            ['label' => 'Total SPT / SPPD', 'value' => $totalSppd, 'sub' => 'Seluruh perjalanan dinas', 'icon' => 'briefcase', 'color' => 'blue'],
            ['label' => 'Berangkat Bulan Ini', 'value' => $sppdBulanIni, 'sub' => 'Jadwal bulan berjalan', 'icon' => 'calendar', 'color' => 'cyan'],
            ['label' => 'Menunggu Persetujuan', 'value' => $sppdMenunggu, 'sub' => 'Status Diajukan', 'icon' => 'clock', 'color' => 'amber'],
            ['label' => 'Disetujui', 'value' => $sppdDisetujui, 'sub' => 'Siap cetak SPT & SPPD', 'icon' => 'check-circle-2', 'color' => 'emerald'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5">
        <form method="GET" action="{{ route('sppd.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Nomor SPPD, nama pegawai, tujuan, maksud..."
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                    <option value="">Semua Status</option>
                    @foreach($statusList as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">Filter</button>
                <a href="{{ route('sppd.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm">Reset</a>
            </div>
        </form>

        @can('create', \App\Models\OfficialTravel::class)
            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end">
                <a href="{{ route('sppd.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Buat SPPD Baru</span>
                </a>
            </div>
        @endcan
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">No. SPPD & Tugas</th>
                        <th class="px-4 py-3">Pegawai</th>
                        <th class="px-4 py-3">Tujuan & Tanggal</th>
                        <th class="px-4 py-3 text-right">Estimasi Biaya</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($travels as $sppd)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('sppd.show', $sppd) }}" class="font-bold text-blue-700 hover:underline block">{{ $sppd->nomor_sppd }}</a>
                                <span class="text-[11px] text-slate-500">{{ $sppd->nomor_surat_tugas ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900 text-xs">{{ $sppd->pegawai_nama }}</div>
                                <div class="text-[11px] text-slate-500">{{ $sppd->jabatan }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-medium text-slate-800">{{ $sppd->tempat_tujuan }}</div>
                                <div class="text-slate-500">{{ $sppd->tanggal_berangkat->format('d/m/Y') }} - {{ $sppd->tanggal_kembali->format('d/m/Y') }} ({{ $sppd->lama_hari }} hari)</div>
                            </td>
                            <td class="px-4 py-3 text-right text-xs font-medium whitespace-nowrap">
                                Rp {{ number_format($sppd->estimasi_biaya, 0, ',', '.') }}
                                <div class="text-[11px] text-slate-400">{{ $sppd->sumber_dana }}</div>
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold
                                    {{ $sppd->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : ($sppd->status === 'Disetujui' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $sppd->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('sppd.show', $sppd) }}" class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium">Detail</a>
                                    <a href="{{ route('sppd.cetak', $sppd) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Cetak</a>
                                    @can('delete', $sppd)
                                        <form method="POST" action="{{ route('sppd.destroy', $sppd) }}"
                                              onsubmit="return confirm('Hapus data SPPD ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Hapus SPPD" aria-label="Hapus SPPD">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada data perjalanan dinas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($travels->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $travels->links() }}</div>
        @endif
    </div>
@endsection

