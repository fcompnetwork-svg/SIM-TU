@extends('layouts.app')

@section('title', 'Edit Permintaan Barang BHP')
@section('header', 'Edit Permintaan Barang BHP')
@section('subheader', $bhpRequest->kode_permintaan)

@section('content')
    <div class="max-w-2xl glass-card anim-enter rounded-2xl p-6">
        <form method="POST" action="{{ route('bhp.permintaan.update', $bhpRequest) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pemohon <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pemohon" value="{{ old('nama_pemohon', $bhpRequest->nama_pemohon) }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan / Unit <span class="text-red-500">*</span></label>
                    <input type="text" name="jabatan_unit" value="{{ old('jabatan_unit', $bhpRequest->jabatan_unit) }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $bhpRequest->no_hp) }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Barang BHP <span class="text-red-500">*</span></label>
                    <select name="bhp_item_id" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" @selected((int) old('bhp_item_id', $bhpRequest->bhp_item_id) === $item->id)>
                                {{ $item->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', $bhpRequest->jumlah) }}" min="1" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Keperluan <span class="text-red-500">*</span></label>
                <textarea name="keperluan" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">{{ old('keperluan', $bhpRequest->keperluan) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Admin TU</label>
                <textarea name="catatan_admin" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">{{ old('catatan_admin', $bhpRequest->catatan_admin) }}</textarea>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('bhp.permintaan.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

