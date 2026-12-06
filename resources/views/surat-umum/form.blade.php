@extends('layouts.app')

@section('title', isset($generalLetter) ? 'Edit Surat Umum' : 'Buat Surat Umum')
@section('header', isset($generalLetter) ? 'Edit Surat Umum' : 'Buat Surat Umum Baru')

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
        font-family: 'Times New Roman', Times, serif !important;
        font-size: 12pt !important;
        line-height: 1.6 !important;
        color: #0f172a !important;
        padding: 28px 36px !important;
        min-height: 380px;
    }
    .note-editable table {
        width: 100%;
        border-collapse: collapse;
        margin: 12px 0;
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
            clsId: '{{ old('classification_id', $generalLetter->classification_id ?? '') }}',
            kodeMap: @js($classifications->pluck('kode', 'id')),
            nomorSurat: '{{ old('nomor_surat', $generalLetter->nomor_surat ?? '') }}',
            jenisSurat: '{{ old('jenis_surat', $generalLetter->jenis_surat ?? 'Surat Keterangan') }}',
            pihakTerkait: @js(old('pihak_terkait', $generalLetter->pihak_terkait ?? '')),
            perihal: @js(old('perihal', $generalLetter->perihal ?? '')),
            generateNomor() {
                const kode = this.kodeMap[this.clsId] || '421';
                const tahun = new Date().getFullYear();
                this.nomorSurat = `${kode}/{{ $nextUrutan }}/434.202.1/${tahun}`;
            },
            applyTemplate(key) {
                const tpl = {
                    siswa_aktif: {
                        jenis: 'Surat Keterangan',
                        perihal: 'Surat Keterangan Masih Aktif Sekolah',
                        pihak: 'MUHAMMAD RIZKY FIRMANSYAH',
                        isi: `<p>Yang bertanda tangan di bawah ini, Kepala SMP Negeri 1 Sampang, Kabupaten Cilacap menerangkan dengan sebenarnya bahwa:</p>
<table style='width:100%;'><tbody>
<tr><td style='width:200px;'>Nama Siswa</td><td style='width:18px;'>:</td><td><strong>MUHAMMAD RIZKY FIRMANSYAH</strong></td></tr>
<tr><td>NIS / NISN</td><td>:</td><td>8945 / 0098765432</td></tr>
<tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>Sampang, 12 Agustus 2011</td></tr>
<tr><td>Jenis Kelamin</td><td>:</td><td>Laki-laki</td></tr>
<tr><td>Kelas</td><td>:</td><td>IX-A (Sembilan A)</td></tr>
<tr><td>Nama Orang Tua / Wali</td><td>:</td><td>H. Achmad Suhaimi</td></tr>
<tr><td>Alamat</td><td>:</td><td>Jl. Pemuda No. 45, Sampang</td></tr>
</tbody></table>
<p>Adalah benar-benar peserta didik yang saat ini masih aktif mengikuti proses belajar mengajar pada SMP Negeri 1 Sampang pada Tahun Ajaran 2026/2027.</p>
<p>Surat keterangan ini diberikan kepada yang bersangkutan untuk keperluan pengurusan rekening dan pencairan Beasiswa Program Indonesia Pintar (PIP) Tahun 2026.</p>
<p>Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>`
                    },
                    kelakuan_baik: {
                        jenis: 'Surat Keterangan',
                        perihal: 'Surat Keterangan Berkelakuan Baik',
                        pihak: 'Nama Siswa (NISN / Kelas)',
                        isi: `<p>Yang bertanda tangan di bawah ini, Kepala SMP Negeri 1 Sampang menerangkan dengan sesungguhnya bahwa:</p>
<table style='width:100%;'><tbody>
<tr><td style='width:200px;'>Nama Lengkap</td><td style='width:18px;'>:</td><td><strong>[Nama Siswa]</strong></td></tr>
<tr><td>NIS / NISN</td><td>:</td><td>[NIS / NISN]</td></tr>
<tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>[Tempat, Tanggal Lahir]</td></tr>
<tr><td>Kelas</td><td>:</td><td>[Kelas]</td></tr>
</tbody></table>
<p>Selama menjadi peserta didik di SMP Negeri 1 Sampang, yang bersangkutan berkelakuan baik, tidak pernah melanggar tata tertib sekolah, serta tidak terlibat penyalahgunaan narkotika maupun tindak pidana.</p>
<p>Demikian surat keterangan ini kami buat untuk dipergunakan sebagaimana mestinya.</p>`
                    },
                    undangan_rapat: {
                        jenis: 'Surat Edaran',
                        perihal: 'Undangan Rapat Kedinasan / Wali Murid',
                        pihak: 'Bapak/Ibu Orang Tua / Wali Murid',
                        isi: `<p>Dengan hormat,</p>
<p>Mengharap dengan hormat atas kehadiran Bapak/Ibu pada:</p>
<table style='width:100%;'><tbody>
<tr><td style='width:200px;'>Hari, Tanggal</td><td style='width:18px;'>:</td><td><strong>[Hari, Tanggal]</strong></td></tr>
<tr><td>Waktu</td><td>:</td><td>Pukul 08.00 WIB s.d. Selesai</td></tr>
<tr><td>Tempat</td><td>:</td><td>Aula SMP Negeri 1 Sampang</td></tr>
<tr><td>Acara</td><td>:</td><td>[Agenda Rapat]</td></tr>
</tbody></table>
<p>Mengingat pentingnya agenda tersebut, kami mohon kehadiran Bapak/Ibu tepat pada waktunya. Atas perhatian dan kehadirannya kami ucapkan terima kasih.</p>`
                    },
                    keterangan_guru: {
                        jenis: 'Surat Keterangan',
                        perihal: 'Surat Keterangan Pengabdian & Masa Kerja Guru',
                        pihak: 'Nama Guru (NIP)',
                        isi: `<p>Yang bertanda tangan di bawah ini Kepala SMP Negeri 1 Sampang menerangkan bahwa:</p>
<table style='width:100%;'><tbody>
<tr><td style='width:200px;'>Nama Lengkap</td><td style='width:18px;'>:</td><td><strong>[Nama Guru]</strong></td></tr>
<tr><td>NIP</td><td>:</td><td>[NIP]</td></tr>
<tr><td>Pangkat / Golongan</td><td>:</td><td>[Pangkat / Golongan]</td></tr>
<tr><td>Jabatan</td><td>:</td><td>Guru Mata Pelajaran</td></tr>
<tr><td>Unit Kerja</td><td>:</td><td>SMP Negeri 1 Sampang</td></tr>
</tbody></table>
<p>Adalah benar-benar Tenaga Pendidik aktif pada SMP Negeri 1 Sampang yang telah melaksanakan tugas mengajar dengan baik dan penuh tanggung jawab.</p>
<p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>`
                    },
                    rekomendasi: {
                        jenis: 'Surat Pengantar',
                        perihal: 'Surat Rekomendasi Siswa Mengikuti Lomba / Seleksi',
                        pihak: 'Panitia Penyelenggara / Instansi Tujuan',
                        isi: `<p>Yang bertanda tangan di bawah ini Kepala SMP Negeri 1 Sampang memberikan rekomendasi penuh kepada:</p>
<table style='width:100%;'><tbody>
<tr><td style='width:200px;'>Nama Lengkap</td><td style='width:18px;'>:</td><td><strong>[Nama Siswa]</strong></td></tr>
<tr><td>NIS / NISN</td><td>:</td><td>[NIS / NISN]</td></tr>
<tr><td>Kelas</td><td>:</td><td>[Kelas]</td></tr>
<tr><td>Bidang Lomba</td><td>:</td><td>[Bidang Lomba]</td></tr>
</tbody></table>
<p>Untuk mewakili sekolah dalam kegiatan tersebut. Demikian surat rekomendasi ini diberikan untuk dipergunakan sebagaimana mestinya.</p>`
                    },
                    kustom: {
                        jenis: 'Lainnya',
                        perihal: 'Surat Pemberitahuan / Keterangan Dinas',
                        pihak: 'Yth. ........................',
                        isi: `<p>Dengan hormat,</p>
<p>Sehubungan dengan pelaksanaan program kegiatan sekolah pada SMP Negeri 1 Sampang, bersama ini kami sampaikan hal-hal sebagai berikut:</p>
<p>1. ...................................................................................</p>
<p>2. ...................................................................................</p>
<p>Demikian surat ini kami sampaikan untuk menjadi maklum, atas perhatian dan kerja samanya kami ucapkan terima kasih.</p>`
                    }
                };
                const item = tpl[key];
                if (!item) return;
                this.jenisSurat = item.jenis;
                this.perihal = item.perihal;
                this.pihakTerkait = item.pihak;
                if (window.jQuery && jQuery('#isi_surat').data('summernote')) {
                    jQuery('#isi_surat').summernote('code', item.isi);
                } else {
                    document.getElementById('isi_surat').value = item.isi;
                }
            }
         }">

        @if(!isset($generalLetter))
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
                <div class="text-xs font-semibold text-slate-700 mb-2.5 flex items-center gap-1.5">
                    <i data-lucide="zap" class="w-4 h-4 text-blue-700"></i>
                    <span>Pilih Template Cepat (Adaptasi Sistem Persuratan)</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="applyTemplate('siswa_aktif')" class="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-medium">Surat Keterangan Siswa Aktif</button>
                    <button type="button" @click="applyTemplate('kelakuan_baik')" class="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-medium">Surat Keterangan Kelakuan Baik</button>
                    <button type="button" @click="applyTemplate('undangan_rapat')" class="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-medium">Undangan Rapat Wali Murid</button>
                    <button type="button" @click="applyTemplate('keterangan_guru')" class="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-medium">Keterangan Mengajar Guru</button>
                    <button type="button" @click="applyTemplate('rekomendasi')" class="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-medium">Surat Rekomendasi Siswa</button>
                    <button type="button" @click="applyTemplate('kustom')" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-medium">Surat Kustom / Bebas</button>
                </div>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data"
              action="{{ isset($generalLetter) ? route('surat-umum.update', $generalLetter) : route('surat-umum.store') }}">
            @csrf
            @if(isset($generalLetter)) @method('PUT') @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Kolom Kiri: Metadata & Lampiran --}}
                <div class="lg:col-span-5 glass-card anim-enter rounded-2xl p-6 space-y-4">
                    <div class="flex items-center gap-2 pb-2 border-b border-sky-100">
                        <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Identitas &amp; Tujuan Surat</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Surat <span class="text-red-500">*</span></label>
                            <select name="jenis_surat" x-model="jenisSurat" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                                @foreach($jenisList as $jenis)
                                    <option value="{{ $jenis }}">{{ $jenis }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Klasifikasi <span class="text-red-500">*</span></label>
                            <select name="classification_id" x-model="clsId" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                                <option value="">-- Pilih --</option>
                                @foreach($classifications as $cls)
                                    <option value="{{ $cls->id }}">{{ $cls->kode }} - {{ $cls->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Surat <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', isset($generalLetter) ? $generalLetter->tanggal_surat->format('Y-m-d') : now()->format('Y-m-d')) }}" required
                                   class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-sm font-medium text-slate-700">Nomor Surat <span class="text-red-500">*</span></label>
                                <button type="button" @click="generateNomor()" class="text-[11px] text-blue-700 hover:underline font-medium">
                                    Format Otomatis
                                </button>
                            </div>
                            <input type="text" name="nomor_surat" x-model="nomorSurat" required
                                   placeholder="Contoh: 421/020/434.202.1/{{ now()->year }}"
                                   class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-blue-900">
                        </div>
                    </div>

                @if(isset($employees) && $employees->isNotEmpty())
                    <div class="p-3 rounded-lg bg-emerald-50/70 border border-emerald-200 mb-3">
                        <label for="surat_employee_picker" class="block text-xs font-semibold text-emerald-900 mb-1">
                            Isi Otomatis dari Data Guru & Karyawan (Opsional)
                        </label>
                        <select id="surat_employee_picker"
                                onchange="
                                    const opt = this.options[this.selectedIndex];
                                    if (!opt.value) return;
                                    const nama = opt.dataset.nama || '';
                                    const nip = opt.dataset.nip || '-';
                                    const pangkat = opt.dataset.pangkat || '-';
                                    const jabatan = opt.dataset.jabatan || '';
                                    const pihakInput = this.form.querySelector('[name=pihak_terkait]');
                                    if (pihakInput) {
                                        pihakInput.value = jabatan ? (nama + ' (' + jabatan + ')') : nama;
                                        pihakInput.dispatchEvent(new Event('input'));
                                    }
                                    if (window.jQuery && jQuery('#isi_surat').data('summernote')) {
                                        let html = jQuery('#isi_surat').summernote('code') || '';
                                        html = html.replace(/\[Nama Guru\]/g, nama).replace(/\[NIP\]/g, nip).replace(/\[Pangkat \/ Golongan\]/g, pangkat);
                                        jQuery('#isi_surat').summernote('code', html);
                                    } else {
                                        const ta = document.getElementById('isi_surat');
                                        if (ta) ta.value = ta.value.replace(/\[Nama Guru\]/g, nama).replace(/\[NIP\]/g, nip).replace(/\[Pangkat \/ Golongan\]/g, pangkat);
                                    }
                                "
                                class="w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm text-slate-800">
                            <option value="">-- Pilih guru / karyawan untuk mengisi pihak terkait & template --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}"
                                        data-nama="{{ $emp->nama_lengkap }}"
                                        data-nip="{{ $emp->nip ?? '' }}"
                                        data-pangkat="{{ $emp->pangkat_golongan ?? '' }}"
                                        data-jabatan="{{ $emp->jabatan }}">
                                    {{ $emp->nama_lengkap }}{{ $emp->nip ? ' — NIP. ' . $emp->nip : '' }} ({{ $emp->jabatan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Pihak Terkait / Penerima <span class="text-red-500">*</span></label>
                    <input type="text" name="pihak_terkait" x-model="pihakTerkait" required
                           placeholder="Contoh: Ananda Raka Pratama (Kelas VIII-A) / Seluruh Wali Murid"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Perihal <span class="text-red-500">*</span></label>
                        <input type="text" name="perihal" x-model="perihal" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>

                    @include('partials.scan-upload', [
                        'inputName' => 'file',
                        'label' => 'Unggah Salinan Bertanda Tangan (Opsional: Berkas / Kamera HP / Scanner Printer)',
                        'hasExisting' => isset($generalLetter) && $generalLetter->file_path,
                    ])
                </div>

                {{-- Kolom Kanan: Editor Isi Surat --}}
                <div class="lg:col-span-7 glass-card anim-enter anim-delay-1 rounded-2xl p-6 space-y-4">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <label class="block text-sm font-semibold text-slate-800">
                                Isi Surat (Editor Pengetikan Dokumen Resmi / Format Word) <span class="text-red-500">*</span>
                            </label>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200 text-[11px] font-medium">
                                <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                <span>Format Kertas A4 (Times New Roman 12pt)</span>
                            </span>
                        </div>
                        <textarea id="isi_surat" name="isi_surat" required>{{ old('isi_surat', $generalLetter->isi_surat ?? '') }}</textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-3 border-t border-sky-100">
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-700 hover:to-sky-600 text-white text-sm font-semibold shadow-sm transition">Simpan Surat Umum</button>
                        <a href="{{ route('surat-umum.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">Batal</a>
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
                placeholder: 'Ketik isi surat resmi di sini seperti di Microsoft Word...',
                tabsize: 4,
                height: 400,
                fontNames: ['Times New Roman', 'Arial', 'Calibri', 'Georgia', 'Courier New'],
                fontNamesIgnoreCheck: ['Times New Roman', 'Calibri'],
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
