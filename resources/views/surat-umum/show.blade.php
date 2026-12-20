@extends('layouts.app')

@section('title', 'Detail Surat Umum')
@section('header', 'Detail Surat Umum: ' . $generalLetter->nomor_surat)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('surat-umum.index') }}" class="text-sm text-blue-700 hover:underline flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar Surat Umum</span>
        </a>
        <div class="flex gap-2">
            <a href="{{ route('surat-umum.cetak', $generalLetter) }}"
               class="px-3.5 py-1.5 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold flex items-center gap-1.5">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Cetak Surat Resmi</span>
            </a>
            @can('update', $generalLetter)
                <a href="{{ route('surat-umum.edit', $generalLetter) }}" class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit</a>
            @endcan
            @can('delete', $generalLetter)
                <form method="POST" action="{{ route('surat-umum.destroy', $generalLetter) }}" onsubmit="return confirm('Hapus surat umum ini?')">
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
        <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-800">{{ $generalLetter->jenis_surat }}</span>
            <h2 class="text-lg font-bold text-slate-900 mt-2 mb-4 pb-4 border-b border-slate-100">{{ $generalLetter->perihal }}</h2>

            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Nomor Surat</dt>
                    <dd class="font-semibold text-slate-900">{{ $generalLetter->nomor_surat }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Surat</dt>
                    <dd class="text-slate-800">{{ $generalLetter->tanggal_surat->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Pihak Terkait / Penerima</dt>
                    <dd class="font-medium text-slate-800">{{ $generalLetter->pihak_terkait }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Isi / Redaksi Surat</dt>
                    <dd class="text-slate-800 text-xs bg-slate-50 p-4 rounded-lg border border-slate-200/70 mt-1 leading-relaxed overflow-x-auto [&_table]:w-full [&_table]:border-collapse [&_table]:my-2 [&_td]:py-1 [&_td]:px-2 [&_td]:border [&_td]:border-slate-200">
                        {!! \App\Services\HtmlSanitizer::sanitize($generalLetter->isi_surat) !!}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            @php $fileUrl = route('files.surat-umum', $generalLetter); @endphp
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-slate-800">Salinan Berkas Bertanda Tangan</h3>
                @if($generalLetter->file_path)
                    <a href="{{ $fileUrl }}" class="text-xs font-medium text-blue-700 hover:underline">Buka Berkas Penuh</a>
                @endif
            </div>
            @if($generalLetter->file_path)
                @php $ext = strtolower(pathinfo($generalLetter->file_path, PATHINFO_EXTENSION)); @endphp
                @if($ext === 'pdf')
                    <iframe src="{{ $fileUrl }}" class="w-full h-[460px] rounded-lg border border-slate-200"></iframe>
                @else
                    <img src="{{ $fileUrl }}" class="w-full rounded-lg border border-slate-200" alt="Salinan Surat Umum">
                @endif
            @else
                <div class="py-16 text-center bg-slate-50 rounded-lg border border-dashed border-slate-300 text-slate-400 text-xs">
                    Belum ada salinan bertanda tangan. Gunakan tombol "Cetak Surat Resmi" untuk mencetak draft surat.
                </div>
            @endif
        </div>
    </div>
@endsection

