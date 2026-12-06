@extends('layouts.app')

@section('title', 'Edit Barang Keluar BHP')
@section('header', 'Edit Transaksi Barang Keluar')
@section('subheader', $transaction->item->nama_barang ?? '')

@section('content')
    <div class="max-w-2xl glass-card anim-enter rounded-2xl p-6">
        <form method="POST" action="{{ route('bhp.keluar.update', $transaction) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="p-3 rounded-xl bg-sky-50/80 border border-sky-200 text-xs text-slate-700">
                Barang: <strong>{{ $transaction->item->nama_barang ?? '-' }}</strong> (Stok saat ini: {{ $transaction->item->stok_saat_ini ?? 0 }} {{ $transaction->item->satuan ?? '' }})
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $transaction->tanggal?->format('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Keluar <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', $transaction->jumlah) }}" min="1" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Penerima <span class="text-red-500">*</span></label>
                <input type="text" name="penerima" value="{{ old('penerima', $transaction->penerima) }}" required
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Keperluan <span class="text-red-500">*</span></label>
                <textarea name="keperluan" rows="2" required
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">{{ old('keperluan', $transaction->keperluan) }}</textarea>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('bhp.keluar.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

