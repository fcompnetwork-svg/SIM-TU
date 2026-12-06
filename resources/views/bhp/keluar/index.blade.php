@extends('layouts.app')

@section('title', 'Barang Keluar BHP')
@section('header', 'Riwayat Barang Keluar')
@section('subheader', 'Pencatatan pengambilan & pemakaian barang habis pakai')

@section('content')
    @php
        $trxKeluarTotal = \App\Models\BhpTransaction::where('tipe', 'keluar')->count();
        $trxKeluarBulan = \App\Models\BhpTransaction::where('tipe', 'keluar')->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year)->count();
        $unitKeluarBulan = \App\Models\BhpTransaction::where('tipe', 'keluar')->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year)->sum('jumlah');
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'arrow-up-from-line',
        'title' => 'Dasbor Barang Keluar BHP',
        'subtitle' => 'Monitoring distribusi dan pemakaian barang oleh guru, staf, dan unit sekolah.',
        'badge' => 'Bulan ' . now()->translatedFormat('F Y'),
        'cards' => [
            ['label' => 'Total Transaksi Keluar', 'value' => $trxKeluarTotal, 'sub' => 'Seluruh pengambilan', 'icon' => 'clipboard-list', 'color' => 'blue'],
            ['label' => 'Transaksi Bulan Ini', 'value' => $trxKeluarBulan, 'sub' => 'Pengambilan bulan berjalan', 'icon' => 'calendar', 'color' => 'cyan'],
            ['label' => 'Total Unit Keluar', 'value' => number_format($unitKeluarBulan, 0, ',', '.'), 'sub' => 'Unit terpakai bulan ini', 'icon' => 'package-minus', 'color' => 'amber'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('bhp.keluar.index') }}" class="flex flex-wrap gap-2 items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang, penerima, keperluan..."
                   class="px-3 py-2 rounded-lg border border-slate-300 text-sm w-64">
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-700 text-white text-sm font-medium">Cari</button>
        </form>

        <a href="{{ route('bhp.keluar.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Catat Barang Keluar</span>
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
                        <th class="px-4 py-3">Penerima & Keperluan</th>
                        <th class="px-4 py-3">Petugas</th>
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
                            <td class="px-4 py-3 text-center font-bold text-red-600">
                                -{{ $trx->jumlah }} {{ $trx->item->satuan }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-medium text-slate-800">{{ $trx->penerima }}</div>
                                <div class="text-slate-500">{{ $trx->keperluan }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $trx->user->name }}</td>
                            @if(auth()->user()->hasRole('admin_tu'))
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('bhp.keluar.edit', $trx) }}" class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50" title="Edit">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                        <form method="POST" action="{{ route('bhp.keluar.destroy', $trx) }}"
                                              onsubmit="return confirm('Hapus transaksi barang keluar ini? Stok barang akan dikembalikan.')">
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
                            <td colspan="{{ auth()->user()->hasRole('admin_tu') ? 6 : 5 }}" class="px-4 py-8 text-center text-slate-400">Belum ada transaksi barang keluar.</td>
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

