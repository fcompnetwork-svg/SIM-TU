@extends('layouts.app')

@section('title', isset($outgoingLetter) ? 'Edit Surat Keluar' : 'Catat Surat Keluar')
@section('header', isset($outgoingLetter) ? 'Edit Surat Keluar' : 'Catat Surat Keluar Baru')

@section('content')
    <div x-data="{
            clsId: '{{ old('classification_id', $outgoingLetter->classification_id ?? '') }}',
            kodeMap: @js($classifications->pluck('kode', 'id')),
            nomorSurat: '{{ old('nomor_surat', $outgoingLetter->nomor_surat ?? '') }}',
            generateNomor() {
                const kode = this.kodeMap[this.clsId] || '000';
                const tahun = new Date().getFullYear();
                this.nomorSurat = `${kode}/{{ $nextUrutan }}/434.202.1/${tahun}`;
            }
         }">
        <form method="POST" enctype="multipart/form-data"
              action="{{ isset($outgoingLetter) ? route('surat-keluar.update', $outgoingLetter) : route('surat-keluar.store') }}">
            @csrf
            @if(isset($outgoingLetter)) @method('PUT') @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Kolom Kiri: Data Surat Keluar --}}
                <div class="lg:col-span-7 glass-card anim-enter rounded-2xl p-6 space-y-4">
                    <div class="flex items-center gap-2 pb-2 border-b border-sky-100">
                        <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Identitas &amp; Tujuan Surat</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Klasifikasi Surat <span class="text-red-500">*</span></label>
                            <select name="classification_id" x-model="clsId" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                                <option value="">-- Pilih Klasifikasi --</option>
                                @foreach($classifications as $cls)
                                    <option value="{{ $cls->id }}">{{ $cls->kode }} - {{ $cls->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Surat <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', isset($outgoingLetter) ? $outgoingLetter->tanggal_surat->format('Y-m-d') : now()->format('Y-m-d')) }}" required
                                   class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-sm font-medium text-slate-700">Nomor Surat <span class="text-red-500">*</span></label>
                            <button type="button" @click="generateNomor()" class="text-xs text-blue-700 hover:underline font-medium">
                                Bantu Format Nomor Otomatis
                            </button>
                        </div>
                        <input type="text" name="nomor_surat" x-model="nomorSurat" required
                               placeholder="Contoh: 421/018/434.202.1/{{ now()->year }}"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-blue-900">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tujuan Surat <span class="text-red-500">*</span></label>
                        <input type="text" name="tujuan" value="{{ old('tujuan', $outgoingLetter->tujuan ?? '') }}" required
                               placeholder="Contoh: Kepala Dinas Pendidikan Kab. Sampang"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Perihal <span class="text-red-500">*</span></label>
                        <input type="text" name="perihal" value="{{ old('perihal', $outgoingLetter->perihal ?? '') }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan Isi Surat</label>
                        <textarea name="ringkasan" rows="3" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('ringkasan', $outgoingLetter->ringkasan ?? '') }}</textarea>
                    </div>
                </div>

                {{-- Kolom Kanan: Berkas Final & Simpan --}}
                <div class="lg:col-span-5 glass-card anim-enter anim-delay-1 rounded-2xl p-6 space-y-5">
                    <div class="flex items-center gap-2 pb-2 border-b border-sky-100">
                        <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">2</span>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Berkas Final</h2>
                    </div>

                    @include('partials.scan-upload', [
                        'inputName' => 'file',
                        'label' => 'Unggah Berkas Final (Pilih Berkas / Kamera HP / Kamera Live / Scanner Printer)',
                        'hasExisting' => isset($outgoingLetter) && $outgoingLetter->file_path,
                    ])

                    <div class="flex items-center gap-3 pt-4 border-t border-sky-100">
                        <button type="submit" class="flex-1 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-700 hover:to-sky-600 text-white text-sm font-semibold shadow-sm transition">
                            Simpan Surat Keluar
                        </button>
                        <a href="{{ route('surat-keluar.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
