@extends('layouts.app')

@section('title', 'Kartu Stok: ' . $item->nama_barang)
@section('header', 'Kartu Stok Barang')
@section('subheader', $item->kode_barang . ' — ' . $item->nama_barang)

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('bhp.items.index') }}" class="text-sm text-blue-700 hover:underline flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Master Barang</span>
        </a>
        <div class="px-4 py-2 rounded-xl bg-blue-900 text-white text-sm font-semibold">
            Stok Saat Ini: {{ $item->stok_saat_ini }} {{ $item->satuan }}
        </div>
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-800">Riwayat Transaksi Masuk & Keluar</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3">Keterangan (Pemasok / Penerima & Keperluan)</th>
                        <th class="px-4 py-3">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap text-xs">{{ $trx->tanggal->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $trx->tipe === 'masuk' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ strtoupper($trx->tipe) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-bold {{ $trx->tipe === 'masuk' ? 'text-emerald-700' : 'text-red-600' }}">
                                {{ $trx->tipe === 'masuk' ? '+' : '-' }}{{ $trx->jumlah }} {{ $item->satuan }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if($trx->tipe === 'masuk')
                                    <div class="font-medium text-slate-800">Pemasok: {{ $trx->pemasok }} ({{ $trx->sumber_dana }})</div>
                                    <div class="text-slate-500">Total: Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</div>
                                @else
                                    <div class="font-medium text-slate-800">Penerima: {{ $trx->penerima }}</div>
                                    <div class="text-slate-500">{{ $trx->keperluan }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $trx->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-400 text-xs">Belum ada riwayat transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-800">Riwayat Stock Opname</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-center">Stok Sistem</th>
                        <th class="px-4 py-3 text-center">Stok Fisik</th>
                        <th class="px-4 py-3 text-center">Selisih</th>
                        <th class="px-4 py-3">Catatan</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($opnames as $op)
                        <tr>
                            <td class="px-4 py-3 text-xs">{{ $op->tanggal_opname->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-center text-xs">{{ $op->stok_sistem }}</td>
                            <td class="px-4 py-3 text-center text-xs font-semibold">{{ $op->stok_fisik }}</td>
                            <td class="px-4 py-3 text-center text-xs font-bold {{ $op->selisih < 0 ? 'text-red-600' : 'text-emerald-600' }}">
                                {{ $op->selisih > 0 ? '+' . $op->selisih : $op->selisih }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $op->catatan ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $op->status === 'Divalidasi' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $op->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-400 text-xs">Belum ada riwayat stock opname.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

