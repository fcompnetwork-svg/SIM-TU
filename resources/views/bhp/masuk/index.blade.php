@extends('layouts.app')

@section('title', 'Barang Masuk BHP')
@section('header', 'Riwayat Barang Masuk')
@section('subheader', 'Pencatatan pengadaan & penambahan stok barang habis pakai')

@section('content')
    @php
        $trxMasukTotal = \App\Models\BhpTransaction::where('tipe', 'masuk')->count();
        $trxMasukBulan = \App\Models\BhpTransaction::where('tipe', 'masuk')->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year)->count();
        $unitMasukBulan = \App\Models\BhpTransaction::where('tipe', 'masuk')->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year)->sum('jumlah');
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'arrow-down-to-line',
        'title' => 'Dasbor Barang Masuk BHP',
        'subtitle' => 'Rekapitulasi pengadaan dan penambahan stok barang habis pakai.',
        'badge' => 'Bulan ' . now()->translatedFormat('F Y'),
        'cards' => [
            ['label' => 'Total Transaksi Masuk', 'value' => $trxMasukTotal, 'sub' => 'Seluruh riwayat pengadaan', 'icon' => 'archive', 'color' => 'blue'],
            ['label' => 'Transaksi Bulan Ini', 'value' => $trxMasukBulan, 'sub' => 'Penerimaan bulan berjalan', 'icon' => 'calendar', 'color' => 'cyan'],
            ['label' => 'Total Unit Masuk', 'value' => number_format($unitMasukBulan, 0, ',', '.'), 'sub' => 'Unit diterima bulan ini', 'icon' => 'package-plus', 'color' => 'emerald'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('bhp.masuk.index') }}" class="flex flex-wrap gap-2 items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang atau pemasok..."
                   class="px-3 py-2 rounded-lg border border-slate-300 text-sm">
            <select name="sumber_dana" class="px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                <option value="">Semua Sumber Dana</option>
                @foreach($sumberDanaList as $sd)
                    <option value="{{ $sd }}" @selected(request('sumber_dana') === $sd)>{{ $sd }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-700 text-white text-sm font-medium">Filter</button>
        </form>

        <a href="{{ route('bhp.masuk.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Catat Barang Masuk</span>
        </a>
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Barang</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3">Pemasok & Sumber Dana</th>
                        <th class="px-4 py-3 text-right">Total Harga</th>
                        <th class="px-4 py-3 text-center">Nota</th>
                        @if(auth()->user()->hasRole('admin_tu'))
                            <th class="px-4 py-3 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap text-xs">{{ $trx->tanggal->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $trx->item->nama_barang }}</div>
                                <div class="text-xs text-slate-500">{{ $trx->item->kode_barang }}</div>
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-emerald-700">
                                +{{ $trx->jumlah }} {{ $trx->item->satuan }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-medium text-slate-800">{{ $trx->pemasok }}</div>
                                <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-800 text-[11px]">{{ $trx->sumber_dana }}</span>
                            </td>
                            <td class="px-4 py-3 text-right text-xs font-semibold text-slate-800">
                                Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-center text-xs">
                                @if($trx->foto_nota)
                                    <a href="{{ route('files.bhp-nota', $trx) }}" class="text-blue-700 hover:underline font-medium">Lihat Nota</a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            @if(auth()->user()->hasRole('admin_tu'))
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('bhp.masuk.edit', $trx) }}" class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50" title="Edit">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                        <form method="POST" action="{{ route('bhp.masuk.destroy', $trx) }}"
                                              onsubmit="return confirm('Hapus transaksi barang masuk ini? Stok barang akan dikurangi sesuai jumlah masuk.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50" title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole('admin_tu') ? 7 : 6 }}" class="px-4 py-8 text-center text-slate-400">Belum ada transaksi barang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $transactions->links() }}</div>
        @endif
    </div>
@endsection

