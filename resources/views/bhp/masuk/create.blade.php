@extends('layouts.app')

@section('title', 'Catat Barang Masuk')
@section('header', 'Catat Barang Masuk BHP')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-sm p-6"
         x-data="{ jumlah: {{ old('jumlah', 1) }}, harga: {{ old('harga_satuan', 0) }} }">
        <form method="POST" enctype="multipart/form-data" action="{{ route('bhp.masuk.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Barang <span class="text-red-500">*</span></label>
                <select name="bhp_item_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" @selected(old('bhp_item_id') == $item->id)>
                            {{ $item->kode_barang }} - {{ $item->nama_barang }} (Stok: {{ $item->stok_saat_ini }} {{ $item->satuan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Masuk <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Sumber Dana <span class="text-red-500">*</span></label>
                    <select name="sumber_dana" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                        @foreach($sumberDanaList as $sd)
                            <option value="{{ $sd }}" @selected(old('sumber_dana') === $sd)>{{ $sd }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pemasok / Toko <span class="text-red-500">*</span></label>
                <input type="text" name="pemasok" value="{{ old('pemasok') }}" required placeholder="Contoh: CV. Karya Mandiri Sampang"
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Masuk <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah" x-model.number="jumlah" min="1" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Satuan (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="harga_satuan" x-model.number="harga" min="0" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Total Harga</label>
                    <div class="px-3.5 py-2 rounded-lg border border-slate-200 bg-slate-50 text-sm font-bold text-blue-900">
                        Rp <span x-text="(jumlah * harga).toLocaleString('id-ID')">0</span>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Foto Nota / Kwitansi (JPG / PNG, maks. 2MB)</label>
                <input type="file" name="foto_nota" accept=".jpg,.jpeg,.png" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-slate-50">
            </div>

            <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan Barang Masuk</button>
                <a href="{{ route('bhp.masuk.index') }}" class="px-5 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection

