@extends('layouts.app')

@section('title', 'Edit Kunjungan Tamu')
@section('header', 'Edit Data Kunjungan Tamu')
@section('subheader', 'Perbarui informasi kunjungan tamu')

@section('content')
    <div class="max-w-3xl glass-card anim-enter rounded-2xl p-6">
        <form method="POST" action="{{ route('kunjungan.update', $guest) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $guest->nama_lengkap) }}" required maxlength="100"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $guest->kategori) === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Instansi / Alamat <span class="text-red-500">*</span></label>
                    <input type="text" name="instansi_alamat" value="{{ old('instansi_alamat', $guest->instansi_alamat) }}" required maxlength="150"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">No. HP / WhatsApp <span class="text-red-500">*</span></label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $guest->no_hp) }}" required maxlength="16"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pihak yang Dituju <span class="text-red-500">*</span></label>
                <input type="text" name="pihak_dituju" value="{{ old('pihak_dituju', $guest->pihak_dituju) }}" required maxlength="150"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Keperluan <span class="text-red-500">*</span></label>
                <textarea name="keperluan" rows="3" required maxlength="500"
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">{{ old('keperluan', $guest->keperluan) }}</textarea>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('kunjungan.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

