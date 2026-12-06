@extends('layouts.app')

@section('title', 'Stock Opname BHP')
@section('header', 'Stock Opname Barang Habis Pakai')
@section('subheader', 'Pencocokan stok fisik gudang dengan saldo sistem dan validasi Kepala TU')

@section('content')
    @php
        $totalOpname = \App\Models\BhpStockOpname::count();
        $opnameDraft = \App\Models\BhpStockOpname::where('status', 'Draft')->count();
        $opnameValid = \App\Models\BhpStockOpname::where('status', 'Divalidasi')->count();
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'clipboard-check',
        'title' => 'Dasbor Stock Opname BHP',
        'subtitle' => 'Pemeriksaan fisik berkala dan validasi kesesuaian saldo gudang.',
        'cards' => [
            ['label' => 'Total Catatan Opname', 'value' => $totalOpname, 'sub' => 'Seluruh pemeriksaan', 'icon' => 'clipboard-check', 'color' => 'blue'],
            ['label' => 'Menunggu Validasi', 'value' => $opnameDraft, 'sub' => 'Status Draft', 'icon' => 'clock', 'color' => 'amber'],
            ['label' => 'Sudah Divalidasi', 'value' => $opnameValid, 'sub' => 'Disetujui Admin TU', 'icon' => 'check-circle-2', 'color' => 'emerald'],
        ],
    ])

    @can('createTransaction', \App\Models\BhpStockOpname::class)
        <div class="mb-4 flex justify-end">
            <a href="{{ route('bhp.stock-opname.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">
                <i data-lucide="clipboard-plus" class="w-4 h-4"></i>
                <span>Input Stock Opname</span>
            </a>
        </div>
    @endcan

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Barang</th>
                        <th class="px-4 py-3 text-center">Sistem</th>
                        <th class="px-4 py-3 text-center">Fisik</th>
                        <th class="px-4 py-3 text-center">Selisih</th>
                        <th class="px-4 py-3">Catatan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($opnames as $op)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap text-xs">{{ $op->tanggal_opname->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $op->item->nama_barang }}</div>
                                <div class="text-xs text-slate-500">Oleh: {{ $op->user->name }}</div>
                            </td>
                            <td class="px-4 py-3 text-center text-xs">{{ $op->stok_sistem }}</td>
                            <td class="px-4 py-3 text-center text-xs font-bold">{{ $op->stok_fisik }}</td>
                            <td class="px-4 py-3 text-center text-xs font-bold {{ $op->selisih < 0 ? 'text-red-600' : ($op->selisih > 0 ? 'text-emerald-600' : 'text-slate-600') }}">
                                {{ $op->selisih > 0 ? '+' . $op->selisih : $op->selisih }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $op->catatan ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $op->status === 'Divalidasi' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $op->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    @if($op->status === 'Draft')
                                        @can('stockOpname', $op)
                                            <form method="POST" action="{{ route('bhp.stock-opname.validasi', $op) }}"
                                                  onsubmit="return confirm('Validasi stock opname ini? Saldo stok barang akan otomatis disesuaikan menjadi {{ $op->stok_fisik }}.')">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold">
                                                    Validasi & Sesuaikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400">Menunggu Kepala TU</span>
                                        @endcan
                                    @elseif($op->status === 'Divalidasi')
                                        <span class="text-[11px] text-slate-400">Oleh {{ $op->validator?->name }}</span>
                                    @endif

                                    @if(auth()->user()->hasRole('admin_tu'))
                                        <a href="{{ route('bhp.stock-opname.edit', $op) }}" class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50" title="Edit">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                        <form method="POST" action="{{ route('bhp.stock-opname.destroy', $op) }}"
                                              onsubmit="return confirm('Hapus catatan stock opname ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50" title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-slate-400">Belum ada data stock opname.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($opnames->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $opnames->links() }}</div>
        @endif
    </div>
@endsection

