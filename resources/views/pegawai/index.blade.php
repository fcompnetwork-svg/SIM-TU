@extends('layouts.app')

@section('title', 'Data Guru & Karyawan')
@section('header', 'Data Guru & Karyawan')
@section('subheader', 'Master kepegawaian untuk pengisian otomatis SPPD, Surat Umum, dan Penerima BHP')

@section('content')
    @php
        $totalPegawai = \App\Models\Employee::count();
        $totalGuru = \App\Models\Employee::where('peran', 'guru')->count();
        $totalStafPimpinan = \App\Models\Employee::whereIn('peran', ['staf', 'pimpinan'])->count();
        $totalAsn = \App\Models\Employee::whereIn('status_kepegawaian', ['PNS', 'PPPK'])->count();
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'id-card',
        'title' => 'Dasbor Data Guru & Karyawan',
        'subtitle' => 'Direktori pegawai terpadu untuk pengisian otomatis SPPD, Surat Umum, dan BHP.',
        'cards' => [
            ['label' => 'Total Pegawai', 'value' => $totalPegawai, 'sub' => 'Guru, Staf & Pimpinan', 'icon' => 'users', 'color' => 'blue'],
            ['label' => 'Tenaga Pendidik (Guru)', 'value' => $totalGuru, 'sub' => 'Aktif mengajar', 'icon' => 'graduation-cap', 'color' => 'cyan'],
            ['label' => 'Staf & Pimpinan', 'value' => $totalStafPimpinan, 'sub' => 'Manajemen & TU', 'icon' => 'briefcase', 'color' => 'indigo'],
            ['label' => 'ASN (PNS / PPPK)', 'value' => $totalAsn, 'sub' => 'Status kepegawaian ASN', 'icon' => 'badge-check', 'color' => 'emerald'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5 space-y-4">
        <form method="GET" action="{{ route('pegawai.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Nama, NIP, jabatan..."
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Peran</label>
                <select name="peran" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                    <option value="">Semua Peran</option>
                    @foreach($peranList as $p)
                        <option value="{{ $p }}" @selected(request('peran') === $p)>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select name="status_kepegawaian" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                    <option value="">Semua Status</option>
                    @foreach($statusList as $st)
                        <option value="{{ $st }}" @selected(request('status_kepegawaian') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">Filter</button>
                <a href="{{ route('pegawai.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm">Reset</a>
            </div>
        </form>

        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pegawai.template') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-blue-200 bg-blue-50/80 hover:bg-blue-100 text-blue-800 text-xs font-semibold transition">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-blue-700"></i>
                    <span>Unduh Template Excel (.xlsx)</span>
                </a>

                @can('create', \App\Models\Employee::class)
                    <form method="POST" action="{{ route('pegawai.import') }}" enctype="multipart/form-data" class="inline-flex items-center gap-2">
                        @csrf
                        <input type="file" name="file_import" accept=".csv,.xlsx" required
                               class="text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                            Impor CSV / XLSX
                        </button>
                    </form>
                @endcan
            </div>

            @can('create', \App\Models\Employee::class)
                <a href="{{ route('pegawai.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Tambah Pegawai</span>
                </a>
            @endcan
        </div>
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Nama &amp; NIP</th>
                        <th class="px-4 py-3">Pangkat / Jabatan</th>
                        <th class="px-4 py-3">Peran &amp; Status</th>
                        <th class="px-4 py-3">TTL &amp; No. HP</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($employees as $emp)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $emp->nama_lengkap }}</div>
                                <div class="text-xs text-blue-700">NIP. {{ $emp->nip ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-medium text-slate-800">{{ $emp->jabatan }}</div>
                                <div class="text-slate-500">{{ $emp->pangkat_golongan ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs">
                                <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-800 font-medium">{{ ucfirst($emp->peran) }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-medium ml-1">{{ $emp->status_kepegawaian }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                <div>{{ $emp->tempat_lahir ?? '-' }}, {{ $emp->tanggal_lahir ? $emp->tanggal_lahir->format('d/m/Y') : '-' }}</div>
                                <div class="text-slate-500">{{ $emp->no_hp ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    @can('update', $emp)
                                        <a href="{{ route('pegawai.edit', $emp) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">Edit</a>
                                    @endcan
                                    @can('delete', $emp)
                                        <form method="POST" action="{{ route('pegawai.destroy', $emp) }}" onsubmit="return confirm('Hapus data pegawai ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada data guru &amp; karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($employees->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">{{ $employees->links() }}</div>
        @endif
    </div>
@endsection

