@extends('layouts.app')

@section('title', isset($outgoingLetter) ? 'Edit Surat Keluar' : 'Buat Surat Keluar')
@section('header', isset($outgoingLetter) ? 'Edit Surat Keluar' : 'Buat Surat Keluar Baru')

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/summernote/summernote-lite.min.css') }}">
<style>
    .note-editor.note-frame {
        border: 1px solid #cbd5e1;
        border-radius: 0.75rem;
        overflow: hidden;
        background: #f8fafc;
    }
    .note-toolbar {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 8px 12px !important;
    }
    .note-editable {
        background: #ffffff !important;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 11pt !important;
        line-height: 1.6 !important;
        color: #0f172a !important;
        padding: 24px 32px !important;
        min-height: 320px;
    }
    .note-editable p {
        text-indent: 1.25cm;
        text-align: justify;
        margin-bottom: 0.65rem;
    }
    .note-editable table {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
    }
    .note-editable table td,
    .note-editable table th {
        border: 1px solid #e2e8f0;
        padding: 6px 10px;
    }
</style>
@endpush

@section('content')
    <div class="w-full space-y-5"
         x-data="{
            clsId: '{{ old('classification_id', $outgoingLetter->classification_id ?? '') }}',
            kodeMap: @js($classifications->pluck('kode', 'id')),
            nomorSurat: @js(old('nomor_surat', $outgoingLetter->nomor_surat ?? '')),
            sifat: @js(old('sifat', $outgoingLetter->sifat ?? 'Biasa')),
            lampiran: @js(old('lampiran', $outgoingLetter->lampiran ?? '-')),
            tujuan: @js(old('tujuan', $outgoingLetter->tujuan ?? '')),
            tempatTujuan: @js(old('tempat_tujuan', $outgoingLetter->tempat_tujuan ?? '')),
            perihal: @js(old('perihal', $outgoingLetter->perihal ?? '')),
            generateNomor() {
                const kode = this.kodeMap[this.clsId] || '400.3.5.6';
                this.nomorSurat = `${kode}/{{ $nextUrutan }}/15.4.76`;
            },
            applyTemplateDinas() {
                if (!this.sifat) this.sifat = 'Biasa';
                if (!this.lampiran) this.lampiran = '-';
                if (!this.tujuan) this.tujuan = 'Kepala Dinas P dan K\nKabupaten Cilacap';
                if (!this.tempatTujuan) this.tempatTujuan = 'CILACAP';
                if (!this.perihal) this.perihal = 'Penyampaian Laporan / Usulan Data Sekolah Tahun {{ now()->year }}';
                const html = `<p>Dengan hormat, kami sampaikan bahwa berdasarkan ketentuan yang berlaku pada SMP Negeri 1 Sampang Kecamatan Sampang Kabupaten Cilacap, bersama ini kami ajukan permohonan/usulan sebagaimana tersebut pada pokok surat.</p>
<p>Data dimaksud bersumber dari data resmi satuan pendidikan dan telah diverifikasi oleh tim terkait di SMP Negeri 1 Sampang. Demikian surat ini kami sampaikan, atas perhatian dan kerja samanya kami ucapkan terima kasih.</p>`;
                if (window.jQuery && jQuery('#isi_surat').data('summernote')) {
                    jQuery('#isi_surat').summernote('code', html);
                } else {
                    document.getElementById('isi_surat').value = html;
                }
            }
         }">

        @if(!isset($outgoingLetter))
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 flex flex-wrap items-center justify-between gap-3">
                <div class="text-xs font-semibold text-slate-700 flex items-center gap-1.5">
                    <i data-lucide="file-badge" class="w-4 h-4 text-blue-700"></i>
                    <span>Format Surat Dinas Resmi (Kop Sekolah, Nomor, Sifat, Lampiran, Hal, Yth., Paragraf Menjorok, TTD Kepala Sekolah)</span>
                </div>
                <button type="button" @click="applyTemplateDinas()"
                        class="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-medium">
                    Isi Contoh Format Surat Dinas
                </button>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data"
              action="{{ isset($outgoingLetter) ? route('surat-keluar.update', $outgoingLetter) : route('surat-keluar.store') }}">
            @csrf
            @if(isset($outgoingLetter)) @method('PUT') @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Kolom Kiri: Identitas, Sifat, Lampiran, Hal & Tujuan --}}
                <div class="lg:col-span-5 glass-card anim-enter rounded-2xl p-6 space-y-4">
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
                               placeholder="Contoh: 400.3.5.6/361/15.4.76"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-blue-900">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Sifat</label>
                            <select name="sifat" x-model="sifat" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                                @foreach($sifatList ?? \App\Models\OutgoingLetter::SIFAT as $s)
                                    <option value="{{ $s }}">{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Lampiran</label>
                            <input type="text" name="lampiran" x-model="lampiran"
                                   placeholder="Contoh: - atau 1 (satu) berkas"
                                   class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Hal / Perihal <span class="text-red-500">*</span></label>
                        <input type="text" name="perihal" x-model="perihal" required
                               placeholder="Contoh: Usulan Data Prioritas Calon Penerima PIP SMP Fase 2 Tahun {{ now()->year }}"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tujuan Surat (Yth.) <span class="text-red-500">*</span></label>
                        <textarea name="tujuan" x-model="tujuan" rows="2" required
                                  placeholder="Kepala Dinas P dan K&#10;Kabupaten Cilacap"
                                  class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm"></textarea>
                        <p class="text-[11px] text-slate-400 mt-1">Bisa multi-baris; awalan "Yth." otomatis ditambahkan saat dicetak jika belum ditulis.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tempat Tujuan (di ...)</label>
                        <input type="text" name="tempat_tujuan" x-model="tempatTujuan"
                               placeholder="Contoh: CILACAP"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>

                    <div class="pt-3 border-t border-sky-100 space-y-3">
                        <div class="text-xs font-bold text-slate-700 uppercase tracking-wide">Penandatangan Surat</div>
                        @if(isset($employees) && $employees->isNotEmpty())
                            <select onchange="
                                const opt = this.options[this.selectedIndex];
                                if (!opt.value) return;
                                this.form.querySelector('[name=penandatangan_nama]').value = opt.dataset.nama || '';
                                this.form.querySelector('[name=penandatangan_jabatan]').value = opt.dataset.jabatan || '';
                                this.form.querySelector('[name=penandatangan_pangkat]').value = opt.dataset.pangkat || '';
                                this.form.querySelector('[name=penandatangan_nip]').value = opt.dataset.nip || '';
                            " class="w-full px-3 py-1.5 rounded-lg border border-emerald-300 bg-emerald-50/50 text-xs text-slate-700">
                                <option value="">-- Pilih dari Data Pegawai (Opsional) --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}"
                                            data-nama="{{ $emp->nama_lengkap }}"
                                            data-jabatan="{{ $emp->jabatan }}"
                                            data-pangkat="{{ $emp->pangkat_golongan ? explode('/', $emp->pangkat_golongan)[0] : '' }}"
                                            data-nip="{{ str_replace(' ', '', (string) $emp->nip) }}">
                                        {{ $emp->nama_lengkap }} ({{ $emp->jabatan }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Jabatan Penandatangan</label>
                                <input type="text" name="penandatangan_jabatan"
                                       value="{{ old('penandatangan_jabatan', $outgoingLetter->penandatangan_jabatan ?? 'Kepala Sekolah') }}"
                                       class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Nama Penandatangan</label>
                                <input type="text" name="penandatangan_nama"
                                       value="{{ old('penandatangan_nama', $outgoingLetter->penandatangan_nama ?? 'Drs. DIRWANTO') }}"
                                       class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Pangkat / Golongan</label>
                                <input type="text" name="penandatangan_pangkat"
                                       value="{{ old('penandatangan_pangkat', $outgoingLetter->penandatangan_pangkat ?? 'Pembina Utama Muda') }}"
                                       class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">NIP</label>
                                <input type="text" name="penandatangan_nip"
                                       value="{{ old('penandatangan_nip', $outgoingLetter->penandatangan_nip ?? '196705121995121002') }}"
                                       class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Isi Surat Resmi, Ringkasan & Berkas Final --}}
                <div class="lg:col-span-7 glass-card anim-enter anim-delay-1 rounded-2xl p-6 space-y-5">
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-sky-100">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">2</span>
                            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Isi Surat &amp; Berkas Final</h2>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium">
                            <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                            <span>Siap Cetak Format Resmi A4</span>
                        </span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Isi Surat Resmi (Opsional jika langsung unggah berkas)</label>
                        <textarea id="isi_surat" name="isi_surat">{{ old('isi_surat', $outgoingLetter->isi_surat ?? '') }}</textarea>
                        <p class="text-[11px] text-slate-400 mt-1">Setiap paragraf otomatis diberi indentasi awal baris dan rata kanan-kiri (justify) saat dicetak.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan Arsip (Opsional)</label>
                        <textarea name="ringkasan" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('ringkasan', $outgoingLetter->ringkasan ?? '') }}</textarea>
                    </div>

                    @include('partials.scan-upload', [
                        'inputName' => 'file',
                        'label' => 'Unggah Berkas Final / Pindaian Bertanda Tangan (Opsional)',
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

@push('scripts')
<script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('vendor/summernote/summernote-lite.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.jQuery && jQuery.fn.summernote) {
            jQuery('#isi_surat').summernote({
                placeholder: 'Ketik isi surat keluar resmi di sini (misal: Dengan hormat, kami sampaikan bahwa...)...',
                tabsize: 4,
                height: 300,
                fontNames: ['Arial', 'Times New Roman', 'Calibri', 'Georgia', 'Courier New'],
                fontNamesIgnoreCheck: ['Arial', 'Times New Roman', 'Calibri'],
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['table', ['table']],
                    ['insert', ['link', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'undo', 'redo']]
                ]
            });
        }
    });
</script>
@endpush
