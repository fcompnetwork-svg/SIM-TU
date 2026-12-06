@extends('layouts.app')

@section('title', 'Monitoring Pembuatan Surat')
@section('header', 'Monitoring Pembuatan Surat')
@section('subheader', 'Jejak aktivitas pembuatan, perubahan, dan penghapusan surat oleh pengguna')

@section('content')
    @include('partials.page-dashboard', [
        'icon' => 'file-search',
        'title' => 'Dasbor Monitoring Surat',
        'subtitle' => 'Pantau siapa yang membuat, mengubah, atau menyetujui Surat Masuk, Surat Keluar, SPPD/SPT, dan Surat Umum.',
        'cards' => [
            ['label' => 'Total Surat Dibuat', 'value' => $stats['total_dibuat'], 'sub' => 'Seluruh arsip tercatat', 'icon' => 'file-plus', 'color' => 'blue'],
            ['label' => 'Dibuat Hari Ini', 'value' => $stats['hari_ini'], 'sub' => 'Aktivitas hari ini', 'icon' => 'calendar-check', 'color' => 'cyan'],
            ['label' => 'Total Perubahan', 'value' => $stats['diubah'], 'sub' => 'Riwayat edit dokumen', 'icon' => 'pencil', 'color' => 'amber'],
            ['label' => 'Total Dihapus', 'value' => $stats['dihapus'], 'sub' => 'Riwayat penghapusan', 'icon' => 'trash-2', 'color' => 'red'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5">
        <form method="GET" action="{{ route('monitoring.surat') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor surat, perihal..."
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Jenis Surat</label>
                <select name="jenis" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
                    <option value="">Semua Jenis</option>
                    @foreach($letterTypes as $cls => $label)
                        <option value="{{ $cls }}" @selected(request('jenis') === $cls)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Pembuat / Operator</label>
                <select name="user_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected((int) request('user_id') === $u->id)>
                            {{ $u->name }} ({{ $u->role_label }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                    Filter
                </button>
                <a href="{{ route('monitoring.surat') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-sky-50/75 text-sky-900/70 text-xs uppercase border-b border-sky-100">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Jenis Dokumen</th>
                        <th class="px-4 py-3">Aksi</th>
                        <th class="px-4 py-3">Keterangan / Perihal</th>
                        <th class="px-4 py-3">Dibuat / Diubah Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100/80">
                    @forelse($letterLogs as $log)
                        @php
                            $actionLabels = ['created' => 'Dibuat', 'updated' => 'Diubah', 'deleted' => 'Dihapus', 'approved' => 'Disetujui'];
                            $actionColors = [
                                'created' => 'bg-emerald-100 text-emerald-700',
                                'updated' => 'bg-amber-100 text-amber-700',
                                'deleted' => 'bg-red-100 text-red-700',
                                'approved' => 'bg-blue-100 text-blue-700',
                            ];
                        @endphp
                        <tr class="hover:bg-sky-50/50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">
                                {{ $log->created_at?->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-100 text-blue-800">
                                    {{ $letterTypes[$log->subject_type] ?? class_basename($log->subject_type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $actionColors[$log->action] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $actionLabels[$log->action] ?? ucfirst($log->action) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700">
                                {{ $log->description }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($log->user)
                                    <div class="font-semibold text-slate-800 text-xs">{{ $log->user->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $log->user->role_label }}</div>
                                @else
                                    <span class="text-xs text-slate-400">Sistem</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada aktivitas pembuatan surat yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($letterLogs->hasPages())
            <div class="px-4 py-3 border-t border-sky-100">{{ $letterLogs->links() }}</div>
        @endif
    </div>
@endsection

