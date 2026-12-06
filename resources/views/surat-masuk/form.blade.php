@extends('layouts.app')

@section('title', isset($incomingLetter) ? 'Edit Surat Masuk' : 'Catat Surat Masuk')
@section('header', isset($incomingLetter) ? 'Edit Surat Masuk' : 'Catat Surat Masuk Baru')

@section('content')
    <form method="POST" enctype="multipart/form-data"
          action="{{ isset($incomingLetter) ? route('surat-masuk.update', $incomingLetter) : route('surat-masuk.store') }}">
        @csrf
        @if(isset($incomingLetter)) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Kolom Kiri: Identitas Surat Masuk --}}
            <div class="lg:col-span-7 glass-card anim-enter rounded-2xl p-6 space-y-4">
                <div class="flex items-center gap-2 pb-2 border-b border-sky-100">
                    <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Identitas &amp; Asal Surat</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Agenda <span class="text-red-500">*</span></label>
                        <input type="text" name="nomor_agenda" value="{{ old('nomor_agenda', $incomingLetter->nomor_agenda ?? $nomorAgenda) }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-slate-50 font-semibold text-blue-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Surat Asal <span class="text-red-500">*</span></label>
                        <input type="text" name="nomor_surat" value="{{ old('nomor_surat', $incomingLetter->nomor_surat ?? '') }}" required
                               placeholder="Contoh: 421/112/434.202/2026"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Surat <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', isset($incomingLetter) ? $incomingLetter->tanggal_surat->format('Y-m-d') : now()->format('Y-m-d')) }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Diterima <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_diterima" value="{{ old('tanggal_diterima', isset($incomingLetter) ? $incomingLetter->tanggal_diterima->format('Y-m-d') : now()->format('Y-m-d')) }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Klasifikasi Surat <span class="text-red-500">*</span></label>
                        <select name="classification_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                            <option value="">-- Pilih Klasifikasi --</option>
                            @foreach($classifications as $cls)
                                <option value="{{ $cls->id }}" @selected(old('classification_id', $incomingLetter->classification_id ?? '') == $cls->id)>
                                    {{ $cls->kode }} - {{ $cls->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Sifat Surat <span class="text-red-500">*</span></label>
                        <select name="sifat" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                            @foreach($sifatList as $sifat)
                                <option value="{{ $sifat }}" @selected(old('sifat', $incomingLetter->sifat ?? 'Biasa') === $sifat)>{{ $sifat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Pengirim <span class="text-red-500">*</span></label>
                    <input type="text" name="pengirim" value="{{ old('pengirim', $incomingLetter->pengirim ?? '') }}" required
                           placeholder="Contoh: Dinas Pendidikan Kabupaten Sampang"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Perihal <span class="text-red-500">*</span></label>
                    <input type="text" name="perihal" value="{{ old('perihal', $incomingLetter->perihal ?? '') }}" required
                           placeholder="Ringkasan isi / perihal surat"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            {{-- Kolom Kanan: Berkas Pindaian & Simpan --}}
            <div class="lg:col-span-5 glass-card anim-enter anim-delay-1 rounded-2xl p-6 space-y-5">
                <div class="flex items-center gap-2 pb-2 border-b border-sky-100">
                    <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">2</span>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Berkas Pindaian</h2>
                </div>

                @include('partials.scan-upload', [
                    'inputName' => 'file',
                    'label' => 'Unggah Berkas Pindaian (Pilih Berkas / Kamera HP / Kamera Live / Scanner Printer)',
                    'hasExisting' => isset($incomingLetter) && $incomingLetter->file_path,
                ])

                <div class="flex items-center gap-3 pt-4 border-t border-sky-100">
                    <button type="submit" class="flex-1 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-700 hover:to-sky-600 text-white text-sm font-semibold shadow-sm transition">
                        Simpan Surat Masuk
                    </button>
                    <a href="{{ route('surat-masuk.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
