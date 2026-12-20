@extends('layouts.app')

@section('title', 'Detail SPPD: ' . $officialTravel->nomor_sppd)
@section('header', 'Detail SPPD: ' . $officialTravel->nomor_sppd)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('sppd.index') }}" class="text-sm text-blue-700 hover:underline flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar SPPD</span>
        </a>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('sppd.cetak-spt', $officialTravel) }}"
               class="px-3.5 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold flex items-center gap-1.5">
                <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                <span>Cetak SPT</span>
            </a>
            <a href="{{ route('sppd.cetak', $officialTravel) }}"
               class="px-3.5 py-1.5 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold flex items-center gap-1.5">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Cetak SPPD</span>
            </a>
            @if($officialTravel->status !== 'Selesai')
                @can('approve', $officialTravel)
                    <form method="POST" action="{{ route('sppd.approve', $officialTravel) }}">
                        @csrf
                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                            {{ $officialTravel->status === 'Draft' ? 'Setujui SPPD' : 'Tandai Selesai' }}
                        </button>
                    </form>
                @endcan
            @endif
            @can('update', $officialTravel)
                <a href="{{ route('sppd.edit', $officialTravel) }}" class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit</a>
            @endcan
            @can('delete', $officialTravel)
                <form method="POST" action="{{ route('sppd.destroy', $officialTravel) }}" onsubmit="return confirm('Hapus data SPPD ini?')">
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
            <div class="flex items-center justify-between mb-4 pb-4 border-b border-slate-100">
                <div>
                    <div class="text-xs text-slate-500">Nomor Surat Tugas: {{ $officialTravel->nomor_surat_tugas ?? '-' }}</div>
                    <h2 class="text-lg font-bold text-slate-900">{{ $officialTravel->pegawai_nama }}</h2>
                    <div class="text-xs text-slate-600">{{ $officialTravel->jabatan }} &bull; NIP: {{ $officialTravel->pegawai_nip ?? '-' }}</div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ $officialTravel->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : ($officialTravel->status === 'Disetujui' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                    {{ $officialTravel->status }}
                </span>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500">Maksud Perjalanan Dinas</dt>
                    <dd class="text-slate-800 mt-0.5">{{ $officialTravel->maksud_perjalanan }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tempat Berangkat</dt>
                    <dd class="font-medium text-slate-800">{{ $officialTravel->tempat_berangkat }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tempat Tujuan</dt>
                    <dd class="font-medium text-slate-800">{{ $officialTravel->tempat_tujuan }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Berangkat / Kembali</dt>
                    <dd class="text-slate-800">{{ $officialTravel->tanggal_berangkat->format('d/m/Y') }} s.d. {{ $officialTravel->tanggal_kembali->format('d/m/Y') }} ({{ $officialTravel->lama_hari }} hari)</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Alat Angkut</dt>
                    <dd class="text-slate-800">{{ $officialTravel->alat_angkut }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Sumber Dana & Estimasi</dt>
                    <dd class="font-semibold text-blue-900">{{ $officialTravel->sumber_dana }} &bull; Rp {{ number_format($officialTravel->estimasi_biaya, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Disetujui Oleh</dt>
                    <dd class="text-slate-700">{{ $officialTravel->approver?->name ?? 'Menunggu Persetujuan' }}</dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            @php $fileUrl = route('files.sppd', $officialTravel); @endphp
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-slate-800">Lampiran Laporan / Bukti Perjalanan</h3>
                @if($officialTravel->file_laporan_path)
                    <a href="{{ $fileUrl }}" class="text-xs font-medium text-blue-700 hover:underline">Buka Berkas Penuh</a>
                @endif
            </div>
            @if($officialTravel->file_laporan_path)
                @php $ext = strtolower(pathinfo($officialTravel->file_laporan_path, PATHINFO_EXTENSION)); @endphp
                @if($ext === 'pdf')
                    <iframe src="{{ $fileUrl }}" class="w-full h-[460px] rounded-lg border border-slate-200"></iframe>
                @else
                    <img src="{{ $fileUrl }}" class="w-full rounded-lg border border-slate-200" alt="Lampiran SPPD">
                @endif
            @else
                <div class="py-16 text-center bg-slate-50 rounded-lg border border-dashed border-slate-300 text-slate-400 text-xs">
                    Belum ada lampiran laporan perjalanan dinas yang diunggah.
                </div>
            @endif
        </div>
    </div>
@endsection

