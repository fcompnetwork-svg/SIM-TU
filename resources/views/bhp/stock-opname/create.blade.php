@extends('layouts.app')

@section('title', 'Input Stock Opname')
@section('header', 'Input Hasil Stock Opname')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 shadow-sm p-6"
         x-data="{
            itemId: '{{ old('bhp_item_id', '') }}',
            stokMap: @js($items->pluck('stok_saat_ini', 'id')),
            stokFisik: {{ old('stok_fisik', 0) }},
            get stokSistem() { return this.stokMap[this.itemId] ?? 0; }
         }">
        <form method="POST" action="{{ route('bhp.stock-opname.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Barang <span class="text-red-500">*</span></label>
                <select name="bhp_item_id" x-model="itemId" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->kode_barang }} - {{ $item->nama_barang }} (Sistem: {{ $item->stok_saat_ini }} {{ $item->satuan }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Opname <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_opname" value="{{ old('tanggal_opname', now()->format('Y-m-d')) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Stok Sistem</label>
                    <div class="px-3.5 py-2 rounded-lg border border-slate-200 bg-slate-50 text-sm font-bold text-slate-700" x-text="stokSistem">0</div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Stok Fisik <span class="text-red-500">*</span></label>
                    <input type="number" name="stok_fisik" x-model.number="stokFisik" min="0" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Selisih</label>
                    <div class="px-3.5 py-2 rounded-lg border border-slate-200 bg-slate-50 text-sm font-bold"
                         :class="(stokFisik - stokSistem) < 0 ? 'text-red-600' : 'text-emerald-600'"
                         x-text="(stokFisik - stokSistem) > 0 ? '+' + (stokFisik - stokSistem) : (stokFisik - stokSistem)">0</div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Selisih / Keterangan</label>
                <textarea name="catatan" rows="3" placeholder="Jelaskan alasan selisih jika ada..."
                          class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('catatan') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold">Simpan Draft Opname</button>
                <a href="{{ route('bhp.stock-opname.index') }}" class="px-5 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection

