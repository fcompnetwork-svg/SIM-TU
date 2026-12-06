@extends('layouts.app')

@section('title', 'Laporan Mutasi BHP')
@section('header', 'Laporan Mutasi Barang Habis Pakai (SPJ)')
@section('subheader', 'Rekapitulasi bulanan barang masuk dan keluar siap cetak untuk lampiran SPJ')

@section('content')
    @php
        $laporanMasuk = \App\Models\BhpTransaction::where('tipe', 'masuk')->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->sum('jumlah');
        $laporanKeluar = \App\Models\BhpTransaction::where('tipe', 'keluar')->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->sum('jumlah');
        $laporanItemCount = \App\Models\BhpItem::count();
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'file-spreadsheet',
        'title' => 'Dasbor Laporan Mutasi (SPJ)',
        'subtitle' => 'Ikhtisar mutasi barang masuk dan keluar sesuai periode laporan SPJ.',
        'badge' => \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') . ' ' . $tahun,
        'cards' => [
            ['label' => 'Jenis Barang Terlapor', 'value' => $laporanItemCount, 'sub' => 'Master barang aktif', 'icon' => 'package', 'color' => 'blue'],
            ['label' => 'Total Masuk Periode', 'value' => number_format($laporanMasuk, 0, ',', '.'), 'sub' => 'Unit bertambah', 'icon' => 'arrow-down-circle', 'color' => 'emerald'],
            ['label' => 'Total Keluar Periode', 'value' => number_format($laporanKeluar, 0, ',', '.'), 'sub' => 'Unit terpakai', 'icon' => 'arrow-up-circle', 'color' => 'amber'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('bhp.laporan.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="bulan" class="px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($bulan === $m)>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <select name="tahun" class="px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" @selected($tahun === $y)>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-700 text-white text-sm font-medium">Tampilkan</button>
        </form>

        <a href="{{ route('bhp.laporan.cetak', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Laporan SPJ</span>
        </a>
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-800">
                Rekapitulasi Mutasi Bulan {{ \Carbon\Carbon::create($tahun, $bulan, 1)->translatedFormat('F Y') }}
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Barang</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-center">Masuk</th>
                        <th class="px-4 py-3 text-center">Keluar</th>
                        <th class="px-4 py-3 text-center">Stok Akhir</th>
                        <th class="px-4 py-3 text-right">Nilai Pengadaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($rekapItems as $row)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 text-xs font-semibold text-blue-800">{{ $row['item']->kode_barang }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $row['item']->nama_barang }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $row['item']->kategori }}</td>
                            <td class="px-4 py-3 text-center text-emerald-700 font-semibold">+{{ $row['masuk'] }}</td>
                            <td class="px-4 py-3 text-center text-red-600 font-semibold">-{{ $row['keluar'] }}</td>
                            <td class="px-4 py-3 text-center font-bold text-slate-800">{{ $row['item']->stok_saat_ini }} {{ $row['item']->satuan }}</td>
                            <td class="px-4 py-3 text-right text-xs font-medium">Rp {{ number_format($row['nilai_masuk'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

