<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Surat Keluar — {{ $outgoingLetter->nomor_surat }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page { size: A4 portrait; margin: 14mm 20mm; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0 !important; }
        }
        .official-letter {
            font-family: 'Liberation Sans', Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.55;
            color: #0f172a;
        }
        .letter-body {
            text-align: justify;
        }
        .letter-body p {
            text-indent: 1.25cm;
            margin-bottom: 0.75rem;
        }
        .letter-body ul, .letter-body ol {
            margin: 0.5rem 0 0.75rem 2.25rem;
        }
        .letter-body ul { list-style-type: disc; }
        .letter-body ol { list-style-type: decimal; }
        .letter-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        .letter-body table td, .letter-body table th {
            padding: 4px 6px;
            vertical-align: top;
        }
    </style>
</head>
<body class="bg-white text-slate-900 p-8 max-w-4xl mx-auto">
    <div class="no-print mb-6 flex justify-between items-center bg-slate-100 p-3 rounded-lg">
        <span class="text-xs text-slate-600">Pratinjau cetak Surat Keluar ({{ $outgoingLetter->nomor_surat }})</span>
        <div class="flex items-center gap-2">
            <a href="{{ route('surat-keluar.show', $outgoingLetter) }}" class="px-3 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-medium">Kembali</a>
            <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold">Cetak Surat</button>
        </div>
    </div>

    <div class="official-letter">
        @include('partials.kop-surat')

        <div class="text-right mb-3">
            Sampang, {{ $outgoingLetter->tanggal_surat->locale('id')->translatedFormat('d F Y') }}
        </div>

        <table class="border-collapse mb-6" style="width: auto; max-width: 72%;">
            <tbody>
                <tr>
                    <td class="pr-4 py-0.5 align-top whitespace-nowrap">Nomor</td>
                    <td class="pr-2 py-0.5 align-top">:</td>
                    <td class="py-0.5 align-top">{{ $outgoingLetter->nomor_surat }}</td>
                </tr>
                <tr>
                    <td class="pr-4 py-0.5 align-top whitespace-nowrap">Sifat</td>
                    <td class="pr-2 py-0.5 align-top">:</td>
                    <td class="py-0.5 align-top">{{ $outgoingLetter->sifat ?: 'Biasa' }}</td>
                </tr>
                <tr>
                    <td class="pr-4 py-0.5 align-top whitespace-nowrap">Lampiran</td>
                    <td class="pr-2 py-0.5 align-top">:</td>
                    <td class="py-0.5 align-top">{{ $outgoingLetter->lampiran ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="pr-4 py-0.5 align-top whitespace-nowrap">Hal</td>
                    <td class="pr-2 py-0.5 align-top">:</td>
                    <td class="py-0.5 align-top">{!! nl2br(e($outgoingLetter->perihal)) !!}</td>
                </tr>
            </tbody>
        </table>

        @php
            $tujuanRaw = trim((string) $outgoingLetter->tujuan);
            $tujuanText = preg_match('/^yth\b/i', $tujuanRaw) ? $tujuanRaw : 'Yth. ' . $tujuanRaw;
        @endphp
        <div class="mb-7 leading-snug">
            <div>{!! nl2br(e($tujuanText)) !!}</div>
            @if(filled($outgoingLetter->tempat_tujuan))
                <div>di</div>
                <div>{{ $outgoingLetter->tempat_tujuan }}</div>
            @endif
        </div>

        <div class="letter-body mb-10">
            @if(filled($outgoingLetter->isi_surat))
                {!! \App\Services\HtmlSanitizer::sanitize($outgoingLetter->isi_surat) !!}
            @elseif(filled($outgoingLetter->ringkasan))
                <p>{{ $outgoingLetter->ringkasan }}</p>
            @endif
        </div>

        <div class="mt-10 flex justify-end">
            <div class="w-72 text-left leading-snug">
                <div>Sampang, {{ $outgoingLetter->tanggal_surat->locale('id')->translatedFormat('d F Y') }}</div>
                <div class="mb-16">{{ rtrim($outgoingLetter->penandatangan_jabatan ?: 'Kepala Sekolah', ',') }},</div>
                <div class="font-bold underline">{{ $outgoingLetter->penandatangan_nama ?: 'Drs. DIRWANTO' }}</div>
                @if(filled($outgoingLetter->penandatangan_pangkat))
                    <div>{{ $outgoingLetter->penandatangan_pangkat }}</div>
                @endif
                @if(filled($outgoingLetter->penandatangan_nip))
                    <div>NIP. {{ $outgoingLetter->penandatangan_nip }}</div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
