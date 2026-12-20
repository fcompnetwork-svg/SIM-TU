@extends('layouts.app')

@section('title', 'Surat Masuk & Disposisi')
@section('header', 'Arsip Surat Masuk')
@section('subheader', 'Daftar surat masuk, pindaian dokumen, dan status disposisi')

@section('content')
    @php
        $totalMasuk = \App\Models\IncomingLetter::count();
        $masukBulanIni = \App\Models\IncomingLetter::whereMonth('tanggal_diterima', now()->month)->whereYear('tanggal_diterima', now()->year)->count();
        $dispPending = \App\Models\Disposition::whereIn('status', ['Menunggu', 'Diproses'])->count();
        $dispSelesai = \App\Models\Disposition::where('status', 'Selesai')->count();
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'mail-open',
        'title' => 'Dasbor Surat Masuk & Disposisi',
        'subtitle' => 'Ringkasan surat masuk, status disposisi pimpinan, dan tindak lanjut administrasi.',
        'badge' => 'Bulan ' . now()->translatedFormat('F Y'),
        'cards' => [
            ['label' => 'Total Surat Masuk', 'value' => $totalMasuk, 'sub' => 'Seluruh arsip terdaftar', 'icon' => 'inbox', 'color' => 'blue'],
            ['label' => 'Masuk Bulan Ini', 'value' => $masukBulanIni, 'sub' => 'Periode berjalan', 'icon' => 'calendar', 'color' => 'cyan'],
            ['label' => 'Disposisi Berjalan', 'value' => $dispPending, 'sub' => 'Menunggu / Diproses', 'icon' => 'clock', 'color' => 'amber'],
            ['label' => 'Disposisi Selesai', 'value' => $dispSelesai, 'sub' => 'Telah ditindaklanjuti', 'icon' => 'check-circle-2', 'color' => 'emerald'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5">
        <form method="GET" action="{{ route('surat-masuk.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="No. surat, agenda, pengirim, perihal..."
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
                <a href="{{ route('surat-masuk.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm">Reset</a>
            </div>
        </form>

        @can('create', \App\Models\IncomingLetter::class)
            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end">
                <a href="{{ route('surat-masuk.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Catat Surat Masuk</span>
                </a>
            </div>
        @endcan
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">No. Agenda & Surat</th>
                        <th class="px-4 py-3">Pengirim & Perihal</th>
                        <th class="px-4 py-3">Tgl Diterima</th>
                        <th class="px-4 py-3">Sifat</th>
                        <th class="px-4 py-3">Disposisi</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($letters as $letter)
                        @php $lastDisp = $letter->dispositions->first(); @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap">
                                @can('view', $letter)
                                    <a href="{{ route('surat-masuk.show', $letter) }}" class="font-bold text-blue-700 hover:underline block">{{ $letter->nomor_agenda }}</a>
                                @else
                                    <span class="font-bold text-slate-700 block">{{ $letter->nomor_agenda }}</span>
                                @endcan
                                <span class="text-xs text-slate-500">{{ $letter->nomor_surat }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900 text-xs">{{ $letter->pengirim }}</div>
                                <div class="text-xs text-slate-600 line-clamp-1">{{ $letter->perihal }}</div>
                                <span class="inline-block mt-0.5 text-[11px] text-blue-700">{{ $letter->classification->kode }} - {{ $letter->classification->nama }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">
                                {{ $letter->tanggal_diterima->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                    {{ $letter->sifat === 'Rahasia' ? 'bg-red-100 text-red-700' : ($letter->sifat === 'Penting' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $letter->sifat }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($lastDisp)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                        {{ $lastDisp->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : ($lastDisp->status === 'Diproses' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $lastDisp->status }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">Belum ada</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    @can('view', $letter)
                                        <a href="{{ route('surat-masuk.show', $letter) }}" class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium">Detail</a>
                                    @endcan
                                    @can('update', $letter)
                                        <a href="{{ route('surat-masuk.edit', $letter) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit</a>
                                    @endcan
                                    @can('delete', $letter)
                                        <form method="POST" action="{{ route('surat-masuk.destroy', $letter) }}"
                                              onsubmit="return confirm('Hapus arsip surat masuk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Hapus Surat Masuk" aria-label="Hapus Surat Masuk">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">Tidak ada data surat masuk.</td>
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

