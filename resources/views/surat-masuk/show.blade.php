@extends('layouts.app')

@section('title', 'Detail Surat Masuk & Disposisi')
@section('header', 'Detail Surat Masuk: ' . $incomingLetter->nomor_agenda)

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('surat-masuk.index') }}" class="text-sm text-blue-700 hover:underline flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar Surat Masuk</span>
        </a>
        <div class="flex gap-2">
            <a href="{{ route('surat-masuk.cetak-disposisi', $incomingLetter) }}"
               class="px-3.5 py-1.5 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold flex items-center gap-1.5">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Cetak Lembar Disposisi</span>
            </a>
            @can('update', $incomingLetter)
                <a href="{{ route('surat-masuk.edit', $incomingLetter) }}" class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit Surat</a>
            @endcan
            @can('delete', $incomingLetter)
                <form method="POST" action="{{ route('surat-masuk.destroy', $incomingLetter) }}" onsubmit="return confirm('Hapus arsip surat masuk ini?')">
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
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-start justify-between gap-4 mb-4 pb-4 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-semibold text-blue-700 uppercase tracking-wider">{{ $incomingLetter->classification->kode }} - {{ $incomingLetter->classification->nama }}</span>
                        <h2 class="text-lg font-bold text-slate-900 mt-1">{{ $incomingLetter->perihal }}</h2>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                        {{ $incomingLetter->sifat === 'Rahasia' ? 'bg-red-100 text-red-700' : ($incomingLetter->sifat === 'Penting' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                        {{ $incomingLetter->sifat }}
                    </span>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="text-xs text-slate-500">Nomor Agenda</dt>
                        <dd class="font-semibold text-slate-800">{{ $incomingLetter->nomor_agenda }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Nomor Surat Asal</dt>
                        <dd class="font-semibold text-slate-800">{{ $incomingLetter->nomor_surat }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Pengirim</dt>
                        <dd class="font-medium text-slate-800">{{ $incomingLetter->pengirim }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Dicatat Oleh</dt>
                        <dd class="text-slate-700">{{ $incomingLetter->creator->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Tanggal Surat</dt>
                        <dd class="text-slate-700">{{ $incomingLetter->tanggal_surat->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Tanggal Diterima</dt>
                        <dd class="text-slate-700">{{ $incomingLetter->tanggal_diterima->translatedFormat('d F Y') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                @php
                    $canViewFile = $incomingLetter->sifat !== 'Rahasia' || auth()->user()->hasRole('kepala_sekolah', 'admin_tu');
                    $fileUrl = route('files.surat-masuk', $incomingLetter);
                @endphp
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-semibold text-slate-800">Pratinjau Berkas Pindaian</h3>
                    @if($incomingLetter->file_path && $canViewFile)
                        <div class="flex items-center gap-3">
                            <a href="{{ $fileUrl }}"
                               class="text-xs font-medium text-blue-700 hover:underline flex items-center gap-1">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                <span>Buka Berkas Penuh</span>
                            </a>
                            <a href="{{ route('files.surat-masuk', [$incomingLetter, 'download' => 1]) }}"
                               class="text-xs font-medium text-slate-600 hover:underline flex items-center gap-1">
                                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                <span>Unduh</span>
                            </a>
                        </div>
                    @endif
                </div>

                @if($incomingLetter->file_path)
                    @if(!$canViewFile)
                        <div class="py-12 text-center bg-red-50 rounded-lg border border-dashed border-red-200 text-red-700 text-xs">
                            Berkas surat bersifat <strong>Rahasia</strong> hanya dapat diakses oleh Kepala Sekolah dan Admin TU.
                        </div>
                    @else
                        @php $ext = strtolower(pathinfo($incomingLetter->file_path, PATHINFO_EXTENSION)); @endphp
                        @if($ext === 'pdf')
                            <iframe src="{{ $fileUrl }}" class="w-full h-[500px] rounded-lg border border-slate-200"></iframe>
                        @else
                            <img src="{{ $fileUrl }}" class="w-full rounded-lg border border-slate-200" alt="Pindaian Surat">
                        @endif
                    @endif
                @else
                    <div class="py-12 text-center bg-slate-50 rounded-lg border border-dashed border-slate-300 text-slate-400 text-xs">
                        Belum ada berkas pindaian yang diunggah untuk surat ini.
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            @can('create', \App\Models\Disposition::class)
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h3 class="text-sm font-bold text-blue-900 mb-3 flex items-center gap-2">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Berikan Disposisi Digital</span>
                    </h3>
                    <form method="POST" action="{{ route('surat-masuk.disposisi.store', $incomingLetter) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Tujuan Disposisi (Staf / Guru) <span class="text-red-500">*</span></label>
                            <input type="text" name="tujuan_disposisi" required
                                   placeholder="Contoh: Waka Kurikulum / Kepala TU"
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Isi Instruksi <span class="text-red-500">*</span></label>
                            <textarea name="isi_instruksi" rows="3" required
                                      placeholder="Tuliskan instruksi tindak lanjut..."
                                      class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Batas Waktu</label>
                                <input type="date" name="batas_waktu" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Status Awal</label>
                                <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                                    @foreach($statusList as $st)
                                        <option value="{{ $st }}">{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold transition">
                            Kirim Disposisi
                        </button>
                    </form>
                </div>
            @endcan

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Riwayat & Tindak Lanjut Disposisi</h3>
                <div class="space-y-4">
                    @forelse($incomingLetter->dispositions as $disp)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="text-xs font-bold text-slate-900">Kepada: {{ $disp->tujuan_disposisi }}</div>
                                    <div class="text-[11px] text-slate-500">Oleh: {{ $disp->user->name }} &bull; {{ $disp->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold
                                    {{ $disp->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : ($disp->status === 'Diproses' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $disp->status }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-700 bg-white p-2.5 rounded border border-slate-200/70">{{ $disp->isi_instruksi }}</p>
                            @if($disp->batas_waktu)
                                <div class="text-[11px] text-red-600 font-medium">Batas Waktu: {{ $disp->batas_waktu->format('d/m/Y') }}</div>
                            @endif

                            <form method="POST" action="{{ route('disposisi.update', $disp) }}" class="pt-2 border-t border-slate-200/80 space-y-2">
                                @csrf @method('PATCH')
                                <div class="flex gap-2">
                                    <select name="status" class="px-2.5 py-1.5 rounded border border-slate-300 text-xs bg-white">
                                        @foreach($statusList as $st)
                                            <option value="{{ $st }}" @selected($disp->status === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="catatan_tindak_lanjut" value="{{ $disp->catatan_tindak_lanjut }}"
                                           placeholder="Catatan tindak lanjut..."
                                           class="flex-1 px-2.5 py-1.5 rounded border border-slate-300 text-xs bg-white">
                                    <button type="submit" class="px-3 py-1.5 rounded bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada disposisi untuk surat ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

