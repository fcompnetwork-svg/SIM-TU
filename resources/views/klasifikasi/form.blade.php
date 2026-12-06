@extends('layouts.app')

@section('title', isset($classification) ? 'Edit Klasifikasi Surat' : 'Tambah Klasifikasi Surat')
@section('header', isset($classification) ? 'Edit Klasifikasi Surat' : 'Tambah Klasifikasi Surat')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <form method="POST" action="{{ isset($classification) ? route('klasifikasi-surat.update', $classification) : route('klasifikasi-surat.store') }}" class="space-y-4">
            @csrf
            @if(isset($classification)) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode Klasifikasi <span class="text-red-500">*</span></label>
                <input type="text" name="kode" value="{{ old('kode', $classification->kode ?? '') }}" required
                       placeholder="Contoh: 421"
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-blue-700 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Klasifikasi <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $classification->nama ?? '') }}" required
                       placeholder="Contoh: Pendidikan"
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-blue-700 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan</label>
                <textarea name="keterangan" rows="3"
                          class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-blue-700 outline-none">{{ old('keterangan', $classification->keterangan ?? '') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold">Simpan</button>
                <a href="{{ route('klasifikasi-surat.index') }}" class="px-5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection

