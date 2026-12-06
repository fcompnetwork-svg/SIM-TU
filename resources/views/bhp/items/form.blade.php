@extends('layouts.app')

@section('title', isset($item) ? 'Edit Barang BHP' : 'Tambah Barang BHP')
@section('header', isset($item) ? 'Edit Barang BHP' : 'Tambah Barang BHP Baru')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <form method="POST" action="{{ isset($item) ? route('bhp.items.update', $item) : route('bhp.items.store') }}" class="space-y-4">
            @csrf
            @if(isset($item)) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', $item->kode_barang ?? '') }}" required
                           placeholder="Contoh: ATK-007"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $item->kategori ?? 'ATK') === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Barang <span class="text-red-500">*</span></label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang ?? '') }}" required
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Satuan <span class="text-red-500">*</span></label>
                    <select name="satuan" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                        @foreach($satuanList as $sat)
                            <option value="{{ $sat }}" @selected(old('satuan', $item->satuan ?? 'Pcs') === $sat)>{{ $sat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi Penyimpanan</label>
                    <input type="text" name="lokasi_penyimpanan" value="{{ old('lokasi_penyimpanan', $item->lokasi_penyimpanan ?? '') }}"
                           placeholder="Contoh: Lemari TU Rak A1"
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if(!isset($item))
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal <span class="text-red-500">*</span></label>
                        <input type="number" name="stok_saat_ini" min="0" value="{{ old('stok_saat_ini', 0) }}" required
                               class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                @endif
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Stok Minimum (Reorder Point) <span class="text-red-500">*</span></label>
                    <input type="number" name="stok_minimum" min="0" value="{{ old('stok_minimum', $item->stok_minimum ?? 5) }}" required
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold">Simpan</button>
                <a href="{{ route('bhp.items.index') }}" class="px-5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection

