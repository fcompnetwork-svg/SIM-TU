@extends('layouts.app')

@section('title', 'Edit Stock Opname BHP')
@section('header', 'Edit Data Stock Opname')
@section('subheader', $stockOpname->item->nama_barang ?? '')

@section('content')
    <div class="max-w-xl glass-card anim-enter rounded-2xl p-6">
        <form method="POST" action="{{ route('bhp.stock-opname.update', $stockOpname) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="p-3 rounded-xl bg-sky-50/80 border border-sky-200 text-xs text-slate-700">
                Barang: <strong>{{ $stockOpname->item->nama_barang ?? '-' }}</strong> &bull; Stok Sistem Tercatat: <strong>{{ $stockOpname->stok_sistem }} {{ $stockOpname->item->satuan ?? '' }}</strong>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Opname <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_opname" value="{{ old('tanggal_opname', $stockOpname->tanggal_opname?->format('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Stok Fisik <span class="text-red-500">*</span></label>
                    <input type="number" name="stok_fisik" value="{{ old('stok_fisik', $stockOpname->stok_fisik) }}" min="0" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
                <textarea name="catatan" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">{{ old('catatan', $stockOpname->catatan) }}</textarea>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('bhp.stock-opname.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

