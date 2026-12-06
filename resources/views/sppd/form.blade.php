@extends('layouts.app')

@section('title', isset($officialTravel) ? 'Edit SPPD' : 'Buat SPPD Baru')
@section('header', isset($officialTravel) ? 'Edit Surat Perjalanan Dinas' : 'Buat Surat Perjalanan Dinas (SPPD)')

@section('content')
    <form method="POST" enctype="multipart/form-data"
          action="{{ isset($officialTravel) ? route('sppd.update', $officialTravel) : route('sppd.store') }}"
          class="space-y-6">
        @csrf
        @if(isset($officialTravel)) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Kolom Kiri: Data Pegawai & Perjalanan --}}
            <div class="lg:col-span-6 glass-card anim-enter rounded-2xl p-6 space-y-4">
                <div class="flex items-center gap-2 pb-2 border-b border-sky-100">
                    <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Data Pegawai &amp; Jadwal Perjalanan</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor SPPD <span class="text-red-500">*</span></label>
                        <input type="text" name="nomor_sppd" value="{{ old('nomor_sppd', $officialTravel->nomor_sppd ?? $nomorSppd) }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-slate-50 font-semibold text-blue-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Surat Tugas</label>
                        <input type="text" name="nomor_surat_tugas" value="{{ old('nomor_surat_tugas', $officialTravel->nomor_surat_tugas ?? '') }}"
                               placeholder="Contoh: 800/025/434.202.1/{{ now()->year }}"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>

                @if(isset($employees) && $employees->isNotEmpty())
                    <div class="p-3.5 rounded-xl bg-emerald-50/75 border border-emerald-200">
                        <label for="sppd_employee_picker" class="block text-xs font-semibold text-emerald-900 mb-1.5">
                            Pilih Otomatis dari Data Guru &amp; Karyawan
                        </label>
                        <select id="sppd_employee_picker"
                                onchange="const opt = this.options[this.selectedIndex]; if (!opt.value) return; const f = this.form; f.querySelector('[name=pegawai_nama]').value = opt.dataset.nama || ''; f.querySelector('[name=pegawai_nip]').value = opt.dataset.nip || ''; f.querySelector('[name=pangkat_gol]').value = opt.dataset.pangkat || ''; f.querySelector('[name=jabatan]').value = opt.dataset.jabatan || '';"
                                class="w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm text-slate-800">
                            <option value="">-- Pilih guru / karyawan untuk mengisi data otomatis --</option>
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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pegawai <span class="text-red-500">*</span></label>
                        <input type="text" name="pegawai_nama" value="{{ old('pegawai_nama', $officialTravel->pegawai_nama ?? '') }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">NIP</label>
                        <input type="text" name="pegawai_nip" value="{{ old('pegawai_nip', $officialTravel->pegawai_nip ?? '') }}"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Pangkat / Golongan</label>
                        <input type="text" name="pangkat_gol" value="{{ old('pangkat_gol', $officialTravel->pangkat_gol ?? '') }}"
                               placeholder="Contoh: PPPK / V atau Penata / III-c"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $officialTravel->jabatan ?? '') }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tempat Berangkat <span class="text-red-500">*</span></label>
                        <input type="text" name="tempat_berangkat" value="{{ old('tempat_berangkat', $officialTravel->tempat_berangkat ?? 'SMP Negeri 1 Sampang') }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tempat Tujuan <span class="text-red-500">*</span></label>
                        <input type="text" name="tempat_tujuan" value="{{ old('tempat_tujuan', $officialTravel->tempat_tujuan ?? '') }}" required
                               placeholder="Contoh: Dinas Pendidikan Kab. Sampang"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Berangkat <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat', isset($officialTravel) ? $officialTravel->tanggal_berangkat->format('Y-m-d') : now()->format('Y-m-d')) }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Kembali <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', isset($officialTravel) ? $officialTravel->tanggal_kembali->format('Y-m-d') : now()->format('Y-m-d')) }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Waktu Pelaksanaan (SPT)</label>
                        <input type="text" name="waktu_tugas" value="{{ old('waktu_tugas', $officialTravel->waktu_tugas ?? 'Pukul 08.00 WIB s/d Selesai') }}"
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alat Angkut <span class="text-red-500">*</span></label>
                        <input type="text" name="alat_angkut" value="{{ old('alat_angkut', $officialTravel->alat_angkut ?? 'Kendaraan Pribadi') }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Sumber Dana <span class="text-red-500">*</span></label>
                        <select name="sumber_dana" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                            @foreach($sumberDanaList as $sd)
                                <option value="{{ $sd }}" @selected(old('sumber_dana', $officialTravel->sumber_dana ?? 'BOS Reguler') === $sd)>{{ $sd }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Biaya (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="estimasi_biaya" min="0" value="{{ old('estimasi_biaya', $officialTravel->estimasi_biaya ?? 0) }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Dasar Surat Tugas, Maksud Perjalanan & Lampiran --}}
            <div class="lg:col-span-6 space-y-6">
                @php
                    $existingDasar = old('dasar_surat', $officialTravel->dasar_surat ?? '');
                    $parsedDari = '';
                    $parsedNomor = '';
                    $parsedTgl = '';
                    $parsedPerihal = '';
                    if (preg_match('/Surat dari\s+(.*?)\s+Nomor\s*:\s*(.*?)\s+Tanggal\s*:\s*(.*?)\s+Perihal\s*:\s*(.*?)\s+dengan ini Kepala/i', $existingDasar, $m)) {
                        $parsedDari = trim($m[1]) === '............' ? '' : trim($m[1]);
                        $parsedNomor = trim($m[2]) === '............' ? '' : trim($m[2]);
                        $parsedPerihal = trim($m[4]) === '............' ? '' : trim($m[4]);
                    }
                @endphp
                <div class="glass-card anim-enter anim-delay-1 rounded-2xl p-6 space-y-4">
                    <div class="flex items-center gap-2 pb-2 border-b border-sky-100">
                        <span class="w-6 h-6 rounded-lg bg-sky-100 text-blue-700 text-xs font-bold flex items-center justify-center">2</span>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Dasar Surat &amp; Maksud Perjalanan</h2>
                    </div>

                    <div class="rounded-xl border border-blue-200 bg-white/90 p-4 space-y-3"
                         x-data="{
                            dari: @js($parsedDari),
                            nomor: @js($parsedNomor),
                            tanggal: @js($parsedTgl),
                            perihal: @js($parsedPerihal),
                            existingRaw: @js($existingDasar),
                            formatTanggal(val) {
                                if (!val) return '............';
                                const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                                const parts = val.split('-');
                                if (parts.length !== 3) return val;
                                return `${parseInt(parts[2], 10)} ${bulan[parseInt(parts[1], 10) - 1]} ${parts[0]}`;
                            },
                            get hasilKalimat() {
                                if (!this.dari && !this.nomor && !this.tanggal && !this.perihal && this.existingRaw) {
                                    return this.existingRaw;
                                }
                                const d = this.dari || '............';
                                const n = this.nomor || '............';
                                const t = this.formatTanggal(this.tanggal);
                                const p = this.perihal || '............';
                                return `Surat dari ${d} Nomor : ${n} Tanggal : ${t} Perihal : ${p} dengan ini Kepala SMP Negeri 1 Sampang Kabupaten Cilacap.`;
                            }
                         }">
                        <input type="hidden" name="dasar_surat" :value="(dari || nomor || tanggal || perihal) ? hasilKalimat : existingRaw">

                        <div class="flex items-center justify-between gap-2">
                            <div class="text-sm font-bold text-blue-800 flex items-center gap-1.5">
                                <i data-lucide="file-text" class="w-4 h-4"></i>
                                <span>Dasar Surat Tugas</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded bg-blue-50 text-blue-700 text-[11px] font-semibold">Disatukan Otomatis ke Format Resmi</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                            <div class="sm:col-span-6">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Surat dari</label>
                                <input type="text" x-model="dari" placeholder="Contoh: Dinas Pendidikan dan Kebudayaan Kabupaten Cilacap"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor</label>
                                <input type="text" x-model="nomor" placeholder="Contoh: 400.3.5/3168/15"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                                <input type="date" x-model="tanggal"
                                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Perihal</label>
                            <input type="text" x-model="perihal" placeholder="Contoh: Undangan Bimbingan Teknis Pengelolaan Arsip Dinamis"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                        </div>

                        <div class="border-l-4 border-blue-600 bg-slate-50 px-3.5 py-2.5 rounded-r-lg">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-0.5">Pratinjau Hasil Kalimat Dasar Surat:</div>
                            <div class="text-xs italic text-slate-700" x-text="hasilKalimat"></div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Maksud Perjalanan Dinas <span class="text-red-500">*</span></label>
                        <textarea name="maksud_perjalanan" rows="3" required
                                  class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('maksud_perjalanan', $officialTravel->maksud_perjalanan ?? '') }}</textarea>
                    </div>

                    @include('partials.scan-upload', [
                        'inputName' => 'file_laporan',
                        'label' => 'Lampiran Laporan / Bukti Perjalanan (Pilih Berkas / Kamera HP / Scanner Printer)',
                        'hasExisting' => isset($officialTravel) && $officialTravel->file_laporan_path,
                    ])

                    <div class="flex items-center gap-3 pt-3 border-t border-sky-100">
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-700 hover:to-sky-600 text-white text-sm font-semibold shadow-sm transition">
                            Simpan SPPD
                        </button>
                        <a href="{{ route('sppd.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
