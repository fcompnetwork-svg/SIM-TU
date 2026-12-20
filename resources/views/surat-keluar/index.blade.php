@extends('layouts.app')

@section('title', 'Surat Keluar')
@section('header', 'Arsip Surat Keluar')
@section('subheader', 'Daftar surat dinas yang diterbitkan SMP Negeri 1 Sampang')

@section('content')
    @php
        $totalKeluar = \App\Models\OutgoingLetter::count();
        $keluarBulanIni = \App\Models\OutgoingLetter::whereMonth('tanggal_surat', now()->month)->whereYear('tanggal_surat', now()->year)->count();
        $berkasAda = \App\Models\OutgoingLetter::whereNotNull('file_path')->count();
        $berkasKosong = max(0, $totalKeluar - $berkasAda);
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'send',
        'title' => 'Dasbor Arsip Surat Keluar',
        'subtitle' => 'Pantau penerbitan surat dinas keluar dan kelengkapan arsip pindaian digital.',
        'badge' => 'Bulan ' . now()->translatedFormat('F Y'),
        'cards' => [
            ['label' => 'Total Surat Keluar', 'value' => $totalKeluar, 'sub' => 'Seluruh surat diterbitkan', 'icon' => 'send', 'color' => 'blue'],
            ['label' => 'Terbit Bulan Ini', 'value' => $keluarBulanIni, 'sub' => 'Periode berjalan', 'icon' => 'calendar', 'color' => 'cyan'],
            ['label' => 'Arsip Digital Lengkap', 'value' => $berkasAda, 'sub' => 'Memiliki berkas pindaian', 'icon' => 'file-check', 'color' => 'emerald'],
            ['label' => 'Belum Unggah Berkas', 'value' => $berkasKosong, 'sub' => 'Perlu lengkapi pindaian', 'icon' => 'file-warning', 'color' => 'amber'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5">
        <form method="GET" action="{{ route('surat-keluar.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Nomor surat, tujuan, perihal..."
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Klasifikasi</label>
                <select name="classification_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                    <option value="">Semua</option>
                    @foreach($classifications as $cls)
                        <option value="{{ $cls->id }}" @selected(request('classification_id') == $cls->id)>{{ $cls->kode }} - {{ $cls->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">Cari</button>
                <a href="{{ route('surat-keluar.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm">Reset</a>
            </div>
        </form>

        @can('create', \App\Models\OutgoingLetter::class)
            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end">
                <a href="{{ route('surat-keluar.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Catat Surat Keluar</span>
                </a>
            </div>
        @endcan
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Nomor Surat</th>
                        <th class="px-4 py-3">Tujuan & Perihal</th>
                        <th class="px-4 py-3">Tgl Surat</th>
                        <th class="px-4 py-3">Berkas</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($letters as $letter)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('surat-keluar.show', $letter) }}" class="font-bold text-blue-700 hover:underline block">{{ $letter->nomor_surat }}</a>
                                <span class="text-[11px] text-slate-500">{{ $letter->classification->kode }} - {{ $letter->classification->nama }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900 text-xs">{{ $letter->tujuan }}</div>
                                <div class="text-xs text-slate-600 line-clamp-1">{{ $letter->perihal }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">
                                {{ $letter->tanggal_surat->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs">
                                @if($letter->file_path)
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-medium">Tersedia</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    @can('view', $letter)
                                        <a href="{{ route('surat-keluar.show', $letter) }}" class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium">Detail</a>
                                        <a href="{{ route('surat-keluar.cetak', $letter) }}" class="px-2.5 py-1 rounded bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-medium">Cetak</a>
                                    @endcan
                                    @can('update', $letter)
                                        <a href="{{ route('surat-keluar.edit', $letter) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit</a>
                                    @endcan
                                    @can('delete', $letter)
                                        <form method="POST" action="{{ route('surat-keluar.destroy', $letter) }}"
                                              onsubmit="return confirm('Hapus arsip surat keluar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Hapus Surat Keluar" aria-label="Hapus Surat Keluar">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">Tidak ada data surat keluar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($letters->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $letters->links() }}</div>
        @endif
    </div>
@endsection

