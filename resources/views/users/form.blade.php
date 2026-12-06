@extends('layouts.app')

@section('title', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('header', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru')

@section('content')
    <div class="max-w-2xl glass-card anim-enter rounded-2xl p-6">
        <form method="POST" action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}" class="space-y-4">
            @csrf
            @if(isset($user)) @method('PUT') @endif

            @if(isset($employees) && $employees->isNotEmpty())
                <div class="p-3.5 rounded-xl bg-sky-50/80 border border-sky-200/90">
                    <label for="user_employee_picker" class="block text-xs font-bold text-blue-900 mb-1.5">
                        Ambil Nama dari Data Guru &amp; Karyawan (Isi Otomatis)
                    </label>
                    <select id="user_employee_picker"
                            onchange="
                                const opt = this.options[this.selectedIndex];
                                if (!opt.value) return;
                                const f = this.form;
                                const nama = opt.dataset.nama || '';
                                f.querySelector('[name=name]').value = nama;
                                f.querySelector('[name=nip]').value = opt.dataset.nip || '';
                                f.querySelector('[name=jabatan]').value = opt.dataset.jabatan || '';
                                const emailEl = f.querySelector('[name=email]');
                                if (emailEl && !emailEl.value.trim()) {
                                    const slug = nama.toLowerCase().replace(/^(drs\.?|hj\.?|h\.?|prof\.?)\s+/i, '').split(',')[0].replace(/[^a-z0-9]+/g, '.').replace(/^\.+|\.+$/g, '');
                                    if (slug) emailEl.value = slug + '@smpn1sampang.sch.id';
                                }
                                const roleEl = f.querySelector('[name=role]');
                                if (roleEl && opt.dataset.peran === 'pimpinan') {
                                    roleEl.value = 'kepala_sekolah';
                                }
                            "
                            class="w-full px-3.5 py-2 rounded-xl border border-sky-200 bg-white text-sm text-slate-800">
                        <option value="">-- Pilih guru / karyawan (atau ketik manual di bawah) --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}"
                                    data-nama="{{ $emp->nama_lengkap }}"
                                    data-nip="{{ $emp->nip ?? '' }}"
                                    data-jabatan="{{ $emp->jabatan }}"
                                    data-peran="{{ $emp->peran }}">
                                {{ $emp->nama_lengkap }}{{ $emp->nip ? ' — NIP. ' . $emp->nip : '' }} ({{ $emp->jabatan }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip', $user->nip ?? '') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan ?? '') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Peran (Role) <span class="text-red-500">*</span></label>
                    <select name="role" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                        @foreach($roles as $key => $label)
                            <option value="{{ $key }}" @selected(old('role', $user->role ?? 'staf_tu') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="rounded border-slate-300 text-blue-700">
                        <span>Akun Aktif</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi {{ isset($user) ? '(Opsional)' : '*' }}</label>
                    <input type="password" name="password" {{ isset($user) ? '' : 'required' }} class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <p class="text-[11px] text-slate-400 mt-1">Min. 8 karakter, kombinasi huruf besar, kecil, dan angka.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" {{ isset($user) ? '' : 'required' }} class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold">Simpan</button>
                <a href="{{ route('users.index') }}" class="px-5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">Batal</a>
            </div>
        </form>
    </div>
@endsection

