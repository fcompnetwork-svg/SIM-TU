@extends('layouts.app')

@section('title', 'Detail Surat Keluar')
@section('header', 'Detail Surat Keluar: ' . $outgoingLetter->nomor_surat)

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('surat-keluar.index') }}" class="text-sm text-blue-700 hover:underline flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar Surat Keluar</span>
        </a>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('surat-keluar.cetak', $outgoingLetter) }}"
               class="px-3.5 py-1.5 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold inline-flex items-center gap-1.5">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Cetak Surat Resmi</span>
            </a>
            @can('update', $outgoingLetter)
                <a href="{{ route('surat-keluar.edit', $outgoingLetter) }}" class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit Surat</a>
            @endcan
            @can('delete', $outgoingLetter)
                <form method="POST" action="{{ route('surat-keluar.destroy', $outgoingLetter) }}" onsubmit="return confirm('Hapus arsip surat keluar ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium inline-flex items-center gap-1.5">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        <span>Hapus</span>
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 shadow-sm p-6 h-fit">
            <span class="text-xs font-semibold text-blue-700 uppercase tracking-wider">{{ $outgoingLetter->classification->kode }} - {{ $outgoingLetter->classification->nama }}</span>
            <h2 class="text-lg font-bold text-slate-900 mt-1 mb-4 pb-4 border-b border-slate-100">{{ $outgoingLetter->perihal }}</h2>

            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Nomor Surat</dt>
                    <dd class="font-semibold text-slate-900">{{ $outgoingLetter->nomor_surat }}</dd>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <dt class="text-xs text-slate-500">Sifat</dt>
                        <dd class="font-medium text-slate-800">{{ $outgoingLetter->sifat ?: 'Biasa' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Lampiran</dt>
                        <dd class="font-medium text-slate-800">{{ $outgoingLetter->lampiran ?: '-' }}</dd>
                    </div>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Surat</dt>
                    <dd class="text-slate-800">{{ $outgoingLetter->tanggal_surat->locale('id')->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tujuan</dt>
                    <dd class="font-medium text-slate-800">
                        {!! nl2br(e($outgoingLetter->tujuan)) !!}
                        @if(filled($outgoingLetter->tempat_tujuan))
                            <div class="text-xs text-slate-600">di {{ $outgoingLetter->tempat_tujuan }}</div>
                        @endif
                    </dd>
                </div>
                @if(filled($outgoingLetter->isi_surat))
                    <div>
                        <dt class="text-xs text-slate-500">Isi Surat</dt>
                        <dd class="text-slate-800 text-xs bg-slate-50 p-3 rounded-lg border border-slate-200/70 mt-1 leading-relaxed overflow-x-auto">
                            {!! \App\Services\HtmlSanitizer::sanitize($outgoingLetter->isi_surat) !!}
                        </dd>
                    </div>
                @endif
                <div>
                    <dt class="text-xs text-slate-500">Ringkasan</dt>
                    <dd class="text-slate-700 text-xs leading-relaxed">{{ $outgoingLetter->ringkasan ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Penandatangan</dt>
                    <dd class="text-slate-700 text-xs">
                        {{ $outgoingLetter->penandatangan_nama ?: 'Drs. DIRWANTO' }}
                        ({{ $outgoingLetter->penandatangan_jabatan ?: 'Kepala Sekolah' }})
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Dicatat Oleh</dt>
                    <dd class="text-slate-700">{{ $outgoingLetter->creator->name }}</dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            @php $fileUrl = route('files.surat-keluar', $outgoingLetter); @endphp
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-slate-800">Pratinjau Berkas Final</h3>
                @if($outgoingLetter->file_path)
                    <div class="flex items-center gap-3">
                        <a href="{{ $fileUrl }}" class="text-xs font-medium text-blue-700 hover:underline">Buka Berkas Penuh</a>
                        <a href="{{ route('files.surat-keluar', [$outgoingLetter, 'download' => 1]) }}" class="text-xs font-medium text-slate-600 hover:underline">Unduh</a>
                    </div>
                @endif
            </div>
            @if($outgoingLetter->file_path)
                @php $ext = strtolower(pathinfo($outgoingLetter->file_path, PATHINFO_EXTENSION)); @endphp
                @if($ext === 'pdf')
                    <iframe src="{{ $fileUrl }}" class="w-full h-[520px] rounded-lg border border-slate-200"></iframe>
                @else
                    <img src="{{ $fileUrl }}" class="w-full rounded-lg border border-slate-200" alt="Berkas Surat Keluar">
                @endif
            @else
                <div class="py-16 text-center bg-slate-50 rounded-lg border border-dashed border-slate-300 text-slate-400 text-xs">
                    Belum ada berkas final yang diunggah.
                </div>
            @endif
        </div>
    </div>
@endsection

