<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak {{ $generalLetter->jenis_surat }} — {{ $generalLetter->nomor_surat }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page { size: A4 portrait; margin: 12mm 18mm; }
        @media print {
            .no-print { display: none !important; }
        }
        .letter-body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.55;
        }
        .letter-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        .letter-body table td, .letter-body table th {
            padding: 3px 6px;
            vertical-align: top;
        }
    </style>
</head>
<body class="bg-white text-slate-900 p-10 max-w-4xl mx-auto text-sm leading-relaxed">
    <div class="no-print mb-6 flex justify-between items-center bg-slate-100 p-3 rounded-lg">
        <span class="text-xs text-slate-600">Pratinjau cetak {{ $generalLetter->jenis_surat }}</span>
        <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-blue-700 text-white text-xs font-semibold">Cetak Surat</button>
    </div>

    @include('partials.kop-surat')

    <div class="text-center mb-6">
        <h2 class="font-bold text-base uppercase underline">{{ $generalLetter->jenis_surat }}</h2>
        <div class="text-xs">Nomor: {{ $generalLetter->nomor_surat }}</div>
    </div>

    <div class="mb-4 text-xs text-slate-700">
        <div><strong>Perihal:</strong> {{ $generalLetter->perihal }}</div>
        <div><strong>Kepada / Terkait:</strong> {{ $generalLetter->pihak_terkait }}</div>
    </div>

    <div class="letter-body text-slate-900 mb-10">
        {!! \App\Services\HtmlSanitizer::sanitize($generalLetter->isi_surat) !!}
    </div>

    <div class="mt-10 flex justify-end text-xs">
        <div class="text-center w-64">
            <div>Sampang, {{ $generalLetter->tanggal_surat->translatedFormat('d F Y') }}</div>
            <div class="mb-14">Kepala SMP Negeri 1 Sampang,</div>
            <div class="font-bold underline">Drs. DIRWANTO</div>
            <div>NIP. 19670512 199512 1 002</div>
        </div>
    </div>
</body>
</html>

