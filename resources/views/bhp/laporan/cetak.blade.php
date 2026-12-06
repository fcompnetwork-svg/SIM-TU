<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mutasi BHP — {{ \Carbon\Carbon::create($tahun, $bulan, 1)->translatedFormat('F Y') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-white text-slate-900 p-8 max-w-5xl mx-auto text-sm">
    <div class="no-print mb-6 flex justify-between items-center bg-slate-100 p-3 rounded-lg">
        <span class="text-xs text-slate-600">Pratinjau cetak laporan mutasi BHP untuk lampiran SPJ</span>
        <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-blue-700 text-white text-xs font-semibold">
            Cetak Laporan
        </button>
    </div>

    @include('partials.kop-surat')

    <div class="text-center mb-5">
        <h2 class="font-bold text-base uppercase">Laporan Mutasi Barang Habis Pakai (BHP)</h2>
        <p class="text-xs text-slate-600">Periode: {{ \Carbon\Carbon::create($tahun, $bulan, 1)->translatedFormat('F Y') }}</p>
    </div>

    <table class="w-full border-collapse border border-slate-400 text-xs mb-8">
        <thead>
            <tr class="bg-slate-100">
                <th class="border border-slate-400 px-2 py-2 text-center w-8">No</th>
                <th class="border border-slate-400 px-2 py-2 text-left">Kode</th>
                <th class="border border-slate-400 px-2 py-2 text-left">Nama Barang</th>
                <th class="border border-slate-400 px-2 py-2 text-center">Satuan</th>
                <th class="border border-slate-400 px-2 py-2 text-center">Masuk</th>
                <th class="border border-slate-400 px-2 py-2 text-center">Keluar</th>
                <th class="border border-slate-400 px-2 py-2 text-center">Stok Akhir</th>
                <th class="border border-slate-400 px-2 py-2 text-right">Nilai Pengadaan</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($rekapItems as $i => $row)
                @php $grandTotal += $row['nilai_masuk']; @endphp
                <tr>
                    <td class="border border-slate-400 px-2 py-1.5 text-center">{{ $i + 1 }}</td>
                    <td class="border border-slate-400 px-2 py-1.5">{{ $row['item']->kode_barang }}</td>
                    <td class="border border-slate-400 px-2 py-1.5 font-medium">{{ $row['item']->nama_barang }}</td>
                    <td class="border border-slate-400 px-2 py-1.5 text-center">{{ $row['item']->satuan }}</td>
                    <td class="border border-slate-400 px-2 py-1.5 text-center">{{ $row['masuk'] }}</td>
                    <td class="border border-slate-400 px-2 py-1.5 text-center">{{ $row['keluar'] }}</td>
                    <td class="border border-slate-400 px-2 py-1.5 text-center font-bold">{{ $row['item']->stok_saat_ini }}</td>
                    <td class="border border-slate-400 px-2 py-1.5 text-right">Rp {{ number_format($row['nilai_masuk'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="bg-slate-50 font-bold">
                <td colspan="7" class="border border-slate-400 px-2 py-2 text-right">TOTAL NILAI PENGADAAN PERIODE INI</td>
                <td class="border border-slate-400 px-2 py-2 text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="mt-8 grid grid-cols-2 text-xs">
        <div class="text-center">
            <div>Mengetahui,</div>
            <div class="mb-14">Kepala SMP Negeri 1 Sampang</div>
            <div class="font-bold underline">Drs. H. Ahmad Fauzi, M.Pd.</div>
            <div>NIP. 196805121994031008</div>
        </div>
        <div class="text-center">
            <div>Sampang, {{ now()->translatedFormat('d F Y') }}</div>
            <div class="mb-14">Kepala Tata Usaha,</div>
            <div class="font-bold underline">Siti Aminah, S.Sos.</div>
            <div>NIP. 197508172000032005</div>
        </div>
    </div>
</body>
</html>

