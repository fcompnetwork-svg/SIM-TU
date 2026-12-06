@extends('layouts.app')

@section('title', 'Master Barang BHP')
@section('header', 'Master Barang Habis Pakai (BHP)')
@section('subheader', 'Daftar inventaris ATK, Kebersihan, Lab, dan UKS beserta stok minimum')

@section('content')
    @php
        $totalJenisBhp = \App\Models\BhpItem::count();
        $totalUnitStok = \App\Models\BhpItem::sum('stok_saat_ini');
        $stokMenipisCount = \App\Models\BhpItem::whereColumn('stok_saat_ini', '<=', 'stok_minimum')->count();
        $stokAmanCount = max(0, $totalJenisBhp - $stokMenipisCount);
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'package',
        'title' => 'Dasbor Master Barang BHP',
        'subtitle' => 'Pantau ketersediaan stok barang habis pakai dan peringatan batas minimum.',
        'badge' => $stokMenipisCount > 0 ? $stokMenipisCount . ' Item Perlu Restok' : 'Semua Stok Aman',
        'cards' => [
            ['label' => 'Total Jenis Barang', 'value' => $totalJenisBhp, 'sub' => 'Item terdaftar', 'icon' => 'boxes', 'color' => 'blue'],
            ['label' => 'Total Saldo Stok', 'value' => number_format($totalUnitStok, 0, ',', '.'), 'sub' => 'Akumulasi seluruh unit', 'icon' => 'layers', 'color' => 'cyan'],
            ['label' => 'Stok Kondisi Aman', 'value' => $stokAmanCount, 'sub' => 'Di atas batas minimum', 'icon' => 'shield-check', 'color' => 'emerald'],
            ['label' => 'Stok Menipis', 'value' => $stokMenipisCount, 'sub' => 'Di bawah / sama batas min', 'icon' => 'alert-triangle', 'color' => $stokMenipisCount > 0 ? 'red' : 'emerald'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5">
        <form method="GET" action="{{ route('bhp.items.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Kode barang, nama barang, lokasi..."
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
                <select name="kategori" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center pb-2">
                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="menipis" value="1" @checked(request('menipis')) class="rounded border-slate-300 text-red-600">
                    <span>Hanya Stok Menipis</span>
                </label>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">Filter</button>
                <a href="{{ route('bhp.items.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm">Reset</a>
            </div>
        </form>

        @can('createTransaction', \App\Models\BhpItem::class)
            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap justify-between gap-2">
                <div class="flex gap-2">
                    <a href="{{ route('bhp.masuk.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                        <i data-lucide="arrow-down-to-line" class="w-3.5 h-3.5"></i>
                        <span>Catat Barang Masuk</span>
                    </a>
                    <a href="{{ route('bhp.keluar.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">
                        <i data-lucide="arrow-up-from-line" class="w-3.5 h-3.5"></i>
                        <span>Catat Barang Keluar</span>
                    </a>
                </div>
                <a href="{{ route('bhp.items.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Tambah Barang Baru</span>
                </a>
            </div>
        @endcan
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Kode & Nama Barang</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3 text-center">Stok Saat Ini</th>
                        <th class="px-4 py-3 text-center">Min</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $item->nama_barang }}</div>
                                <div class="text-xs text-blue-700 font-medium">{{ $item->kode_barang }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-800">{{ $item->kategori }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $item->lokasi_penyimpanan ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->isLowStock() ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $item->stok_saat_ini }} {{ $item->satuan }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-slate-500">{{ $item->stok_minimum }} {{ $item->satuan }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('bhp.items.kartu-stok', $item) }}" class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-medium">Kartu Stok</a>
                                    @can('createTransaction', $item)
                                        <a href="{{ route('bhp.items.edit', $item) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit</a>
                                    @endcan
                                    @can('delete', $item)
                                        <form method="POST" action="{{ route('bhp.items.destroy', $item) }}"
                                              onsubmit="return confirm('Hapus barang {{ addslashes($item->nama_barang) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Hapus Barang">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada data barang BHP.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $items->links() }}</div>
        @endif
    </div>
@endsection

