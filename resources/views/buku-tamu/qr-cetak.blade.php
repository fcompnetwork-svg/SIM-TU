<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poster QR Code 2D Buku Tamu Digital — SMP Negeri 1 Sampang</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-sky-50 flex flex-col items-center justify-center p-6 antialiased text-slate-900">
    <div class="no-print mb-5 flex items-center gap-3">
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold shadow-sm">
            Cetak Poster QR (A4 / A5)
        </button>
        <a href="{{ route('kunjungan.index') }}" class="px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-700 text-sm font-medium">
            Kembali
        </a>
    </div>

    <div class="w-full max-w-md bg-white rounded-3xl border-2 border-blue-700 shadow-xl overflow-hidden text-center">
        <div class="bg-gradient-to-r from-blue-800 to-cyan-600 px-6 py-6 text-white">
            <img src="{{ asset('images/logo_smpn1sampang.png') }}" alt="Logo SMPN 1 Sampang"
                 class="w-16 h-16 mx-auto bg-white rounded-2xl p-1.5 shadow mb-3 object-contain">
            <h1 class="text-xl font-extrabold tracking-wide">BUKU TAMU DIGITAL</h1>
            <p class="text-xs text-sky-100 mt-0.5">SMP Negeri 1 Sampang • Kabupaten Cilacap</p>
        </div>

        <div class="p-8 space-y-4">
            <p class="text-sm font-semibold text-slate-700">
                Silakan scan Barcode 2D (QR Code) di bawah ini menggunakan kamera HP Anda untuk mengisi Buku Tamu:
            </p>

            <div class="inline-block p-4 rounded-2xl border-2 border-dashed border-blue-300 bg-white shadow-inner">
                {!! $qrSvg !!}
            </div>

            <div class="text-xs text-slate-500 break-all bg-slate-50 px-3 py-2 rounded-xl border border-slate-200">
                {{ $kioskUrl }}
            </div>

            <p class="text-[11px] text-slate-400">
                Atau hubungi petugas piket / Tata Usaha apabila memerlukan bantuan.
            </p>
        </div>
    </div>
</body>
</html>

