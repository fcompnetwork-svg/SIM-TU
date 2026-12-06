@extends('layouts.app')

@section('title', 'Monitoring Persetujuan & Barang Keluar BHP')
@section('header', 'Monitoring Persetujuan & Barang Keluar (BHP)')
@section('subheader', 'Pantau siapa yang menyetujui permintaan barang dan petugas yang mengeluarkan stok BHP')

@section('content')
    @include('partials.page-dashboard', [
        'icon' => 'package-check',
        'title' => 'Dasbor Monitoring Barang Keluar BHP',
        'subtitle' => 'Jejak persetujuan permintaan guru/karyawan serta riwayat petugas pengeluaran stok barang.',
        'badge' => $stats['menunggu'] > 0 ? $stats['menunggu'] . ' Menunggu Persetujuan' : 'Semua Terproses',
        'cards' => [
            ['label' => 'Permintaan Menunggu', 'value' => $stats['menunggu'], 'sub' => 'Perlu persetujuan', 'icon' => 'clock', 'color' => 'amber'],
            ['label' => 'Permintaan Disetujui', 'value' => $stats['disetujui'], 'sub' => 'Sudah dikeluarkan', 'icon' => 'check-circle-2', 'color' => 'emerald'],
            ['label' => 'Permintaan Ditolak', 'value' => $stats['ditolak'], 'sub' => 'Tidak disetujui', 'icon' => 'x-circle', 'color' => 'red'],
            ['label' => 'Total Barang Keluar', 'value' => $stats['keluar_total'], 'sub' => 'Transaksi pengeluaran', 'icon' => 'package-minus', 'color' => 'blue'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-6">
        <form method="GET" action="{{ route('monitoring.bhp') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode, barang, pemohon, penerima..."
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Penyetuju / Petugas</label>
                <select name="user_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
                    <option value="">Semua Petugas</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected((int) request('user_id') === $u->id)>
                            {{ $u->name }} ({{ $u->role_label }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                    Filter
                </button>
                <a href="{{ route('monitoring.bhp') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="space-y-6">
        {{-- 1. Persetujuan Permintaan Barang BHP --}}
        <div class="glass-card anim-enter anim-delay-1 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-sky-100 bg-white/40 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <h3 class="text-sm font-bold text-slate-800">Persetujuan Permintaan Barang (Guru &amp; Karyawan)</h3>
                </div>
                <span class="text-xs text-slate-500">Menampilkan siapa yang menyetujui / menolak permintaan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-sky-50/75 text-sky-900/70 text-xs uppercase border-b border-sky-100">
                        <tr>
                            <th class="px-4 py-3">Kode &amp; Tanggal</th>
                            <th class="px-4 py-3">Pemohon</th>
                            <th class="px-4 py-3">Barang &amp; Jumlah</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3">Disetujui / Diproses Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100/80">
                        @forelse($bhpRequests as $req)
                            <tr class="hover:bg-sky-50/50 transition-colors">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-bold text-blue-700 text-xs">{{ $req->kode_permintaan }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $req->tanggal_permintaan?->format('d/m/Y') ?? $req->created_at?->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-800 text-xs">{{ $req->nama_pemohon }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $req->jabatan_unit }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-semibold text-slate-800">{{ $req->item->nama_barang ?? '-' }}</div>
                                    <div class="text-slate-600">{{ $req->jumlah }} {{ $req->item->satuan ?? '' }} &bull; {{ $req->keperluan }}</div>
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold
                                        {{ $req->status === 'Disetujui' ? 'bg-emerald-100 text-emerald-700' : ($req->status === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $req->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($req->status === 'Menunggu')
                                        <div class="inline-flex items-center gap-1.5">
                                            <form method="POST" action="{{ route('bhp.permintaan.approve', $req) }}"
                                                  onsubmit="return confirm('Setujui permintaan ini dan keluarkan stok?')">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('bhp.permintaan.reject', $req) }}"
                                                  onsubmit="return confirm('Tolak permintaan ini?')">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-semibold">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="font-semibold text-slate-800 text-xs">{{ $req->processor->name ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $req->processed_at?->format('d/m/Y H:i') }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada permintaan barang BHP.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($bhpRequests->hasPages())
                <div class="px-4 py-3 border-t border-sky-100">{{ $bhpRequests->links() }}</div>
            @endif
        </div>

        {{-- 2. Riwayat Petugas Pengeluaran Barang BHP --}}
        <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-sky-100 bg-white/40 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <h3 class="text-sm font-bold text-slate-800">Riwayat Petugas Pengeluaran Barang BHP</h3>
                </div>
                <span class="text-xs text-slate-500">Seluruh barang keluar beserta petugas yang mengeluarkan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-sky-50/75 text-sky-900/70 text-xs uppercase border-b border-sky-100">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Barang</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3">Penerima &amp; Keperluan</th>
                            <th class="px-4 py-3">Dikeluarkan Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100/80">
                        @forelse($bhpKeluarLogs as $trx)
                            <tr class="hover:bg-sky-50/50 transition-colors">
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">{{ $trx->tanggal->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-800 text-xs">{{ $trx->item->nama_barang ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $trx->item->kode_barang ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-red-600 text-xs">
                                    -{{ $trx->jumlah }} {{ $trx->item->satuan ?? '' }}
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-medium text-slate-800">{{ $trx->penerima }}</div>
                                    <div class="text-slate-500">{{ $trx->keperluan }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-semibold text-slate-800 text-xs">{{ $trx->user->name ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $trx->user->role_label ?? '' }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada transaksi barang keluar BHP.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($bhpKeluarLogs->hasPages())
                <div class="px-4 py-3 border-t border-sky-100">{{ $bhpKeluarLogs->links() }}</div>
            @endif
        </div>
    </div>
@endsection

