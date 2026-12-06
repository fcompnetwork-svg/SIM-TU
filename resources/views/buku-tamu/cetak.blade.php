<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Rekapitulasi Buku Tamu — SMP Negeri 1 Sampang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body class="bg-white text-slate-900 p-8 max-w-5xl mx-auto text-sm">
    <div class="no-print mb-6 flex justify-between items-center bg-slate-100 p-3 rounded-lg">
        <span class="text-xs text-slate-600">Pratinjau cetak rekapitulasi buku tamu digital</span>
        <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-blue-700 text-white text-xs font-semibold">
            Cetak Dokumen
        </button>
    </div>

    @include('partials.kop-surat')

    <h2 class="text-center font-bold text-base uppercase mb-4">Rekapitulasi Buku Tamu Digital</h2>

    <table class="w-full border-collapse border border-slate-400 text-xs">
        <thead>
            <tr class="bg-slate-100">
                <th class="border border-slate-400 px-2 py-2 text-center w-8">No</th>
                <th class="border border-slate-400 px-2 py-2 text-left">Nama & Instansi</th>
                <th class="border border-slate-400 px-2 py-2 text-left">Kategori</th>
                <th class="border border-slate-400 px-2 py-2 text-left">Pihak Dituju & Keperluan</th>
                <th class="border border-slate-400 px-2 py-2 text-center">Check-In</th>
                <th class="border border-slate-400 px-2 py-2 text-center">Check-Out</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guests as $i => $guest)
                <tr>
                    <td class="border border-slate-400 px-2 py-1.5 text-center">{{ $i + 1 }}</td>
                    <td class="border border-slate-400 px-2 py-1.5">
                        <div class="font-semibold">{{ $guest->nama_lengkap }}</div>
                        <div class="text-slate-600">{{ $guest->instansi_alamat }} ({{ $guest->no_hp }})</div>
                    </td>
                    <td class="border border-slate-400 px-2 py-1.5">{{ $guest->kategori }}</td>
                    <td class="border border-slate-400 px-2 py-1.5">
                        <div class="font-medium">{{ $guest->pihak_dituju }}</div>
                        <div class="text-slate-600">{{ $guest->keperluan }}</div>
                    </td>
                    <td class="border border-slate-400 px-2 py-1.5 text-center">{{ $guest->check_in->format('d/m/Y H:i') }}</td>
                    <td class="border border-slate-400 px-2 py-1.5 text-center">{{ $guest->check_out ? $guest->check_out->format('d/m/Y H:i') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-8 flex justify-end text-xs">
        <div class="text-center w-56">
            <div>Sampang, {{ now()->translatedFormat('d F Y') }}</div>
            <div class="mb-14">Kepala Tata Usaha,</div>
            <div class="font-bold underline">Siti Aminah, S.Sos.</div>
            <div>NIP. 197508172000032005</div>
        </div>
    </div>
</body>
</html>

