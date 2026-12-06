@extends('layouts.kiosk')

@section('title', 'Formulir Permintaan Barang Habis Pakai (BHP)')

@section('content')
    @if(session('success'))
        <div class="kiosk-enter mb-5 bg-gradient-to-r from-emerald-500 to-teal-500 text-white px-4 sm:px-6 py-4 rounded-2xl shadow-xl shadow-emerald-500/20 flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="font-bold text-sm sm:text-base">Permintaan Barang Terkirim!</div>
                    <div class="text-xs sm:text-sm text-emerald-50 mt-0.5">{{ session('success') }}</div>
                    @if(session('kode_permintaan'))
                        <div class="mt-2 inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-white/20 text-xs font-bold tracking-wide">
                            <span>Kode Permintaan: {{ session('kode_permintaan') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="kiosk-enter mb-5 bg-red-50/90 backdrop-blur border border-red-200 text-red-800 px-4 sm:px-5 py-4 rounded-2xl shadow-sm">
            <div class="font-semibold text-sm mb-1 flex items-center gap-1.5">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                <span>Mohon periksa kembali isian Anda:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header Banner --}}
    <div class="kiosk-enter mb-5 rounded-2xl bg-white/70 backdrop-blur-2xl border border-white/90 shadow-[0_12px_36px_-12px_rgba(14,165,233,0.22)] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center shadow-[0_8px_20px_-6px_rgba(14,165,233,0.55)] shrink-0">
                <i data-lucide="package-plus" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-extrabold text-slate-800">Formulir Permintaan Barang Habis Pakai (BHP)</h1>
                <p class="text-xs text-slate-500">Khusus Guru &amp; Karyawan SMP Negeri 1 Sampang — dapat diajukan langsung tanpa login.</p>
            </div>
        </div>
        <a href="{{ route('buku-tamu.kiosk') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 border border-sky-200/80 text-xs font-semibold text-blue-700 self-start sm:self-center transition shrink-0">
            <i data-lucide="users" class="w-3.5 h-3.5"></i>
            <span>Kios Buku Tamu</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Main Request Form --}}
        <div class="lg:col-span-8 kiosk-enter rounded-3xl bg-white/75 backdrop-blur-2xl shadow-[0_20px_55px_-15px_rgba(37,99,235,0.20)] overflow-hidden border border-white/95">
            <div class="h-1.5 w-full bg-gradient-to-r from-cyan-400 via-blue-500 to-sky-400"></div>

            <form method="POST" action="{{ route('bhp.permintaan.store') }}" class="p-4 sm:p-7 space-y-5"
                  x-data="{
                      selectedStock: null,
                      selectedSatuan: '',
                      updateItemInfo(sel) {
                          const opt = sel.options[sel.selectedIndex];
                          if (!opt || !opt.value) { this.selectedStock = null; this.selectedSatuan = ''; return; }
                          this.selectedStock = opt.dataset.stok;
                          this.selectedSatuan = opt.dataset.satuan || '';
                      },
                      fillEmployee(sel) {
                          const opt = sel.options[sel.selectedIndex];
                          if (!opt || !opt.value) {
                              this.$refs.employeeId.value = '';
                              return;
                          }
                          this.$refs.employeeId.value = opt.value;
                          this.$refs.namaPemohon.value = opt.dataset.nama || '';
                          this.$refs.jabatanUnit.value = opt.dataset.jabatan || '';
                          this.$refs.noHp.value = opt.dataset.hp || '';
                      }
                  }">
                @csrf
                <div style="display:none;" aria-hidden="true">
                    <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                </div>
                <input type="hidden" name="employee_id" x-ref="employeeId" value="{{ old('employee_id') }}">

                {{-- Auto-fill from Data Guru & Karyawan --}}
                @if($employees->isNotEmpty())
                    <div class="p-3.5 rounded-2xl bg-sky-50/80 border border-sky-200/80">
                        <label for="public_employee_picker" class="block text-xs font-bold text-blue-900 mb-1.5">
                            Pilih Nama Anda dari Data Guru &amp; Karyawan (Isi Otomatis)
                        </label>
                        <select id="public_employee_picker"
                                @change="fillEmployee($event.target)"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-sky-200 text-base sm:text-sm text-slate-800 outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20">
                            <option value="">-- Pilih nama guru / karyawan (atau ketik manual di bawah) --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}"
                                        data-nama="{{ $emp->nama_lengkap }}"
                                        data-jabatan="{{ $emp->jabatan }}"
                                        data-hp="{{ $emp->no_hp ?? '' }}">
                                    {{ $emp->nama_lengkap }} — {{ $emp->jabatan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Nama Pemohon <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_pemohon" x-ref="namaPemohon" value="{{ old('nama_pemohon') }}" required maxlength="150"
                               placeholder="Nama lengkap guru / karyawan"
                               class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/90 border border-sky-200 focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Jabatan / Unit Kerja <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="jabatan_unit" x-ref="jabatanUnit" value="{{ old('jabatan_unit') }}" required maxlength="150"
                               placeholder="Contoh: Guru IPA / Wali Kelas VIII-A / TU"
                               class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/90 border border-sky-200 focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            No. HP / WhatsApp
                        </label>
                        <input type="tel" name="no_hp" x-ref="noHp" value="{{ old('no_hp') }}" maxlength="30"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/90 border border-sky-200 focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Barang yang Diminta <span class="text-red-500">*</span>
                        </label>
                        <select name="bhp_item_id" required @change="updateItemInfo($event.target)"
                                class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/90 border border-sky-200 focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                            <option value="">-- Pilih Barang BHP --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}"
                                        data-stok="{{ $item->stok_saat_ini }}"
                                        data-satuan="{{ $item->satuan }}"
                                        @selected((int) old('bhp_item_id') === $item->id)>
                                    {{ $item->nama_barang }} (Tersedia: {{ $item->stok_saat_ini }} {{ $item->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                            Jumlah Diminta <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required
                               class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/90 border border-sky-200 focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">
                    </div>
                    <div class="sm:col-span-2" x-show="selectedStock !== null" x-cloak>
                        <div class="px-3.5 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-center gap-2">
                            <i data-lucide="package-check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                            <span>Stok gudang tersedia: <strong x-text="selectedStock + ' ' + selectedSatuan"></strong></span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Keperluan / Penggunaan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="keperluan" rows="3" required maxlength="1000"
                              placeholder="Contoh: Kebutuhan ujian tengah semester kelas VIII / ATK ruang guru..."
                              class="w-full px-3.5 py-3 sm:py-2.5 rounded-xl bg-white/90 border border-sky-200 focus:border-cyan-400 focus:ring-4 focus:ring-cyan-400/20 outline-none text-base sm:text-sm transition">{{ old('keperluan') }}</textarea>
                </div>

                <div class="pt-3 border-t border-sky-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-slate-500 text-center sm:text-left">
                        Permintaan akan diteruskan ke Tata Usaha untuk diproses dan disiapkan.
                    </p>
                    <button type="submit"
                            class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-gradient-to-r from-cyan-500 via-blue-600 to-sky-500 hover:from-cyan-400 hover:via-blue-500 hover:to-sky-400 text-white font-bold text-sm shadow-[0_10px_28px_-6px_rgba(14,165,233,0.65)] transition flex items-center justify-center gap-2">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Kirim Permintaan Barang</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Right: Status Checker --}}
        <div class="lg:col-span-4 space-y-5">
            <div class="kiosk-enter rounded-3xl bg-white/75 backdrop-blur-2xl shadow-[0_14px_40px_-12px_rgba(37,99,235,0.16)] border border-white/95 p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-100 text-blue-700 flex items-center justify-center">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-800">Cek Status Permintaan</h2>
                        <p class="text-[11px] text-slate-500">Masukkan kode permintaan Anda</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('bhp.permintaan.public') }}" class="flex gap-2">
                    <input type="text" name="kode" value="{{ request('kode') }}" placeholder="REQ-20261206-001"
                           class="flex-1 px-3 py-2.5 rounded-xl bg-white border border-sky-200 text-sm outline-none focus:border-cyan-400">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                        Cek
                    </button>
                </form>

                @if(request()->filled('kode'))
                    <div class="mt-4 pt-4 border-t border-sky-100">
                        @if($trackedRequest)
                            <div class="rounded-2xl bg-sky-50/80 border border-sky-200/80 p-3.5 space-y-2 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-blue-800">{{ $trackedRequest->kode_permintaan }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full font-semibold
                                        {{ $trackedRequest->status === 'Disetujui' ? 'bg-emerald-100 text-emerald-700' : ($trackedRequest->status === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $trackedRequest->status }}
                                    </span>
                                </div>
                                <div class="text-slate-700 font-semibold">{{ $trackedRequest->item->nama_barang ?? '-' }} ({{ $trackedRequest->jumlah }} {{ $trackedRequest->item->satuan ?? '' }})</div>
                                <div class="text-slate-500">Pemohon: {{ $trackedRequest->nama_pemohon }}</div>
                                @if($trackedRequest->catatan_admin)
                                    <div class="p-2 rounded-lg bg-white border border-sky-100 text-slate-600">
                                        Catatan TU: {{ $trackedRequest->catatan_admin }}
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="text-xs text-red-600 font-medium">
                                Kode permintaan "{{ request('kode') }}" tidak ditemukan.
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
