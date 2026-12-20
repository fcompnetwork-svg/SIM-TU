@extends('layouts.app')

@section('title', 'Master Klasifikasi Surat')
@section('header', 'Master Klasifikasi Surat')
@section('subheader', 'Pengaturan kode klasifikasi arsip surat dinas')

@section('content')
    @php
        $totalKlas = \App\Models\LetterClassification::count();
        $pakaiMasuk = \App\Models\IncomingLetter::distinct('classification_id')->count('classification_id');
        $pakaiKeluar = \App\Models\OutgoingLetter::distinct('classification_id')->count('classification_id');
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'tags',
        'title' => 'Dasbor Klasifikasi Surat',
        'subtitle' => 'Pengelolaan kode klasifikasi resmi arsip surat masuk dan surat keluar.',
        'cards' => [
            ['label' => 'Total Kode Klasifikasi', 'value' => $totalKlas, 'sub' => 'Terdaftar di sistem', 'icon' => 'tags', 'color' => 'blue'],
            ['label' => 'Dipakai Surat Masuk', 'value' => $pakaiMasuk, 'sub' => 'Kategori aktif', 'icon' => 'mail-open', 'color' => 'cyan'],
            ['label' => 'Dipakai Surat Keluar', 'value' => $pakaiKeluar, 'sub' => 'Kategori aktif', 'icon' => 'send', 'color' => 'emerald'],
        ],
    ])

    <div class="mb-4 flex justify-end">
        <a href="{{ route('klasifikasi-surat.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Klasifikasi</span>
        </a>
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 w-28">Kode</th>
                        <th class="px-4 py-3">Nama Klasifikasi</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3 text-center">Jumlah Arsip</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($classifications as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-bold text-blue-800">{{ $item->kode }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->nama }}</td>
                            <td class="px-4 py-3 text-slate-500 text-xs">{{ $item->keterangan ?? '-' }}</td>
                            <td class="px-4 py-3 text-center text-xs text-slate-600">
                                {{ $item->incoming_letters_count }} Masuk &bull; {{ $item->outgoing_letters_count }} Keluar &bull; {{ $item->general_letters_count }} Umum
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('klasifikasi-surat.edit', $item) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit</a>
                                    <form method="POST" action="{{ route('klasifikasi-surat.destroy', $item) }}" onsubmit="return confirm('Hapus klasifikasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Hapus Klasifikasi" aria-label="Hapus Klasifikasi">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada data klasifikasi surat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($classifications->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $classifications->links() }}</div>
        @endif
    </div>
@endsection

