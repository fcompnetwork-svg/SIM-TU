@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('header', 'Manajemen Pengguna')
@section('subheader', 'Pengaturan akun dan hak akses pengguna SIM-TU')

@section('content')
    @php
        $totalUsers = \App\Models\User::count();
        $adminKepsek = \App\Models\User::whereIn('role', ['kepala_sekolah', 'admin_tu'])->count();
        $stafPiket = \App\Models\User::whereIn('role', ['staf_tu', 'piket'])->count();
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'user-cog',
        'title' => 'Dasbor Manajemen Pengguna',
        'subtitle' => 'Kelola akun operator, pimpinan, staf tata usaha, dan petugas piket.',
        'cards' => [
            ['label' => 'Total Akun Terdaftar', 'value' => $totalUsers, 'sub' => 'Pengguna aktif SIM-TU', 'icon' => 'users', 'color' => 'blue'],
            ['label' => 'Pimpinan & Admin TU', 'value' => $adminKepsek, 'sub' => 'Akses penuh & validasi', 'icon' => 'shield', 'color' => 'indigo'],
            ['label' => 'Staf TU & Piket', 'value' => $stafPiket, 'sub' => 'Operasional & layanan', 'icon' => 'user-check', 'color' => 'cyan'],
        ],
    ])

    <div class="mb-4 flex justify-end">
        <a href="{{ route('users.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium transition">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Nama & Email</th>
                        <th class="px-4 py-3">NIP / Jabatan</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $u->name }}</div>
                                <div class="text-xs text-slate-500">{{ $u->email }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="text-slate-800">{{ $u->jabatan ?? '-' }}</div>
                                <div class="text-slate-500">NIP: {{ $u->nip ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-800">{{ $u->role_label }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $u->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('users.edit', $u) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit</a>
                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $users->links() }}</div>
        @endif
    </div>
@endsection

