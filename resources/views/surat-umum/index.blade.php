@extends('layouts.app')

@section('title', 'Surat Umum')
@section('header', 'Arsip Surat Umum')
@section('subheader', 'Surat Keterangan, Surat Edaran, Surat Pengantar, dan Surat Tugas')

@section('content')
    @php
        $totalUmum = \App\Models\GeneralLetter::count();
        $umumBulanIni = \App\Models\GeneralLetter::whereMonth('tanggal_surat', now()->month)->whereYear('tanggal_surat', now()->year)->count();
        $umumKeterangan = \App\Models\GeneralLetter::where('jenis_surat', 'Surat Keterangan')->count();
        $umumLainnya = max(0, $totalUmum - $umumKeterangan);
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'file-text',
        'title' => 'Dasbor Surat Umum',
        'subtitle' => 'Ringkasan Surat Keterangan, Surat Edaran, Surat Pengantar, dan Surat Tugas.',
        'badge' => 'Bulan ' . now()->translatedFormat('F Y'),
        'cards' => [
            ['label' => 'Total Surat Umum', 'value' => $totalUmum, 'sub' => 'Seluruh dokumen resmi', 'icon' => 'files', 'color' => 'blue'],
            ['label' => 'Terbit Bulan Ini', 'value' => $umumBulanIni, 'sub' => 'Periode berjalan', 'icon' => 'calendar', 'color' => 'cyan'],
            ['label' => 'Surat Keterangan', 'value' => $umumKeterangan, 'sub' => 'Siswa / Guru / Umum', 'icon' => 'file-check-2', 'color' => 'indigo'],
            ['label' => 'Edaran / Tugas / Lain', 'value' => $umumLainnya, 'sub' => 'Dokumen dinas lainnya', 'icon' => 'scroll-text', 'color' => 'emerald'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5">
        <form method="GET" action="{{ route('surat-umum.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Nomor surat, pihak terkait, perihal..."
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Jenis Surat</label>
                <select name="jenis_surat" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                    <option value="">Semua Jenis</option>
                    @foreach($jenisList as $jenis)
                        <option value="{{ $jenis }}" @selected(request('jenis_surat') === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">Filter</button>
                <a href="{{ route('surat-umum.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm">Reset</a>
            </div>
        </form>

        @can('create', \App\Models\GeneralLetter::class)
            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end">
                <a href="{{ route('surat-umum.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Buat Surat Umum</span>
                </a>
            </div>
        @endcan
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Nomor & Jenis Surat</th>
                        <th class="px-4 py-3">Pihak Terkait & Perihal</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($letters as $letter)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('surat-umum.show', $letter) }}" class="font-bold text-blue-700 hover:underline block">{{ $letter->nomor_surat }}</a>
                                <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-800 text-[11px] font-medium">{{ $letter->jenis_surat }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900 text-xs">{{ $letter->pihak_terkait }}</div>
                                <div class="text-xs text-slate-600 line-clamp-1">{{ $letter->perihal }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">
                                {{ $letter->tanggal_surat->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('surat-umum.show', $letter) }}" class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium">Detail</a>
                                    <a href="{{ route('surat-umum.cetak', $letter) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Cetak</a>
                                    @can('delete', $letter)
                                        <form method="POST" action="{{ route('surat-umum.destroy', $letter) }}"
                                              onsubmit="return confirm('Hapus surat umum ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Hapus Surat Umum" aria-label="Hapus Surat Umum">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada data surat umum.</td>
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

