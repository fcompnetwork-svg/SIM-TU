@extends('layouts.app')

@section('title', isset($employee) ? 'Edit Data Pegawai' : 'Tambah Data Pegawai')
@section('header', isset($employee) ? 'Edit Data Guru & Karyawan' : 'Tambah Data Guru & Karyawan')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <form method="POST" action="{{ isset($employee) ? route('pegawai.update', $employee) : route('pegawai.store') }}" class="space-y-4">
            @csrf
            @if(isset($employee)) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap &amp; Gelar <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $employee->nama_lengkap ?? '') }}" required
                           placeholder="Contoh: SUHARIYADI, S.Pd., M.M."
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip', $employee->nip ?? '') }}"
                           placeholder="Contoh: 19710314 199802 1 003"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Pangkat / Golongan</label>
                    <input type="text" name="pangkat_golongan" value="{{ old('pangkat_golongan', $employee->pangkat_golongan ?? '') }}"
                           placeholder="Contoh: Pembina Tk. I / IV-b"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan Kedinasan <span class="text-red-500">*</span></label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $employee->jabatan ?? '') }}" required
                           placeholder="Contoh: Waka Kurikulum & Guru Matematika"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Peran <span class="text-red-500">*</span></label>
                    <select name="peran" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                        @foreach($peranList as $p)
                            <option value="{{ $p }}" @selected(old('peran', $employee->peran ?? 'guru') === $p)>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status Kepegawaian <span class="text-red-500">*</span></label>
                    <select name="status_kepegawaian" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                        @foreach($statusList as $st)
                            <option value="{{ $st }}" @selected(old('status_kepegawaian', $employee->status_kepegawaian ?? 'PNS') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $employee->tempat_lahir ?? '') }}"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($employee) && $employee->tanggal_lahir ? $employee->tanggal_lahir->format('Y-m-d') : '') }}"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $employee->no_hp ?? '') }}"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold">Simpan Data Pegawai</button>
                <a href="{{ route('pegawai.index') }}" class="px-5 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection

