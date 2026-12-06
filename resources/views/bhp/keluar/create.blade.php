@extends('layouts.app')

@section('title', 'Catat Barang Keluar')
@section('header', 'Catat Barang Keluar BHP')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <form method="POST" action="{{ route('bhp.keluar.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Barang <span class="text-red-500">*</span></label>
                <select name="bhp_item_id" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                    <option value="">-- Pilih Barang (Stok Tersedia) --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" @selected(old('bhp_item_id') == $item->id)>
                            {{ $item->kode_barang }} - {{ $item->nama_barang }} (Tersedia: {{ $item->stok_saat_ini }} {{ $item->satuan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Keluar <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Keluar <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            @if(isset($employees) && $employees->isNotEmpty())
                <div>
                    <label for="bhp_employee_picker" class="block text-xs font-medium text-emerald-800 mb-1">Pilih Cepat dari Data Guru & Karyawan (Opsional)</label>
                    <select id="bhp_employee_picker"
                            onchange="const opt = this.options[this.selectedIndex]; if (!opt.value) return; this.form.querySelector('[name=penerima]').value = opt.dataset.label;"
                            class="w-full px-3.5 py-2 rounded-lg border border-emerald-300 bg-emerald-50/50 text-sm text-slate-800">
                        <option value="">-- Pilih guru / karyawan untuk mengisi nama penerima otomatis --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" data-label="{{ $emp->nama_lengkap }} ({{ $emp->jabatan }})">
                                {{ $emp->nama_lengkap }} — {{ $emp->jabatan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Penerima (Guru / Staf / Unit) <span class="text-red-500">*</span></label>
                <input type="text" name="penerima" value="{{ old('penerima') }}" list="bhpPegawaiList" required placeholder="Contoh: Wali Kelas VIII-A / Lab IPA"
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                @if(isset($employees) && $employees->isNotEmpty())
                    <datalist id="bhpPegawaiList">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->nama_lengkap }} ({{ $emp->jabatan }})"></option>
                        @endforeach
                    </datalist>
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Keperluan <span class="text-red-500">*</span></label>
                <textarea name="keperluan" rows="3" required placeholder="Jelaskan keperluan pengambilan barang..."
                          class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">{{ old('keperluan') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold">Simpan Barang Keluar</button>
                <a href="{{ route('bhp.keluar.index') }}" class="px-5 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection

