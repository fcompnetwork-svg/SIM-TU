@extends('layouts.app')

@section('title', 'Permintaan Barang BHP (Guru & Staf)')
@section('header', 'Permintaan Barang Habis Pakai')
@section('subheader', 'Daftar permintaan barang dari guru & karyawan yang diajukan tanpa login')

@section('content')
    @php
        $totalReq = \App\Models\BhpRequest::count();
        $menungguReq = \App\Models\BhpRequest::where('status', 'Menunggu')->count();
        $disetujuiReq = \App\Models\BhpRequest::where('status', 'Disetujui')->count();
        $ditolakReq = \App\Models\BhpRequest::where('status', 'Ditolak')->count();
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'inbox',
        'title' => 'Dasbor Permintaan Barang BHP',
        'subtitle' => 'Proses permintaan barang habis pakai dari guru & karyawan; stok otomatis berkurang saat disetujui.',
        'badge' => $menungguReq > 0 ? $menungguReq . ' Permintaan Menunggu' : 'Semua Terproses',
        'cards' => [
            ['label' => 'Total Permintaan', 'value' => $totalReq, 'sub' => 'Seluruh pengajuan masuk', 'icon' => 'clipboard-list', 'color' => 'blue'],
            ['label' => 'Menunggu Proses', 'value' => $menungguReq, 'sub' => 'Perlu persetujuan TU', 'icon' => 'clock', 'color' => 'amber'],
            ['label' => 'Disetujui & Keluar', 'value' => $disetujuiReq, 'sub' => 'Stok otomatis terpotong', 'icon' => 'check-circle-2', 'color' => 'emerald'],
            ['label' => 'Ditolak', 'value' => $ditolakReq, 'sub' => 'Tidak disetujui', 'icon' => 'x-circle', 'color' => 'red'],
        ],
    ])

    <div class="glass-card anim-enter rounded-2xl p-4 mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('bhp.permintaan.index') }}" class="flex flex-wrap gap-2 items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode, pemohon, barang..."
                   class="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
            <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white/90">
                <option value="">Semua Status</option>
                @foreach(\App\Models\BhpRequest::STATUS as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('bhp.permintaan.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 text-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route('bhp.permintaan.public') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 border border-sky-200 text-blue-700 text-xs font-semibold transition">
            <i data-lucide="external-link" class="w-4 h-4"></i>
            <span>Buka Form Publik (/permintaan-bhp)</span>
        </a>
    </div>

    <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-sky-50/75 text-sky-900/70 text-xs uppercase border-b border-sky-100">
                    <tr>
                        <th class="px-4 py-3">Kode &amp; Tanggal</th>
                        <th class="px-4 py-3">Pemohon</th>
                        <th class="px-4 py-3">Barang &amp; Jumlah</th>
                        <th class="px-4 py-3">Keperluan</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Aksi TU</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100/80">
                    @forelse($requests as $req)
                        <tr class="hover:bg-sky-50/50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-blue-700">{{ $req->kode_permintaan }}</div>
                                <div class="text-xs text-slate-500">{{ $req->tanggal_permintaan?->format('d/m/Y') ?? $req->created_at?->format('d/m/Y') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $req->nama_pemohon }}</div>
                                <div class="text-xs text-slate-500">{{ $req->jabatan_unit }}</div>
                                @if($req->no_hp)
                                    <div class="text-[11px] text-blue-600">{{ $req->no_hp }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $req->item->nama_barang ?? '-' }}</div>
                                <div class="text-xs text-slate-600">
                                    Diminta: <strong>{{ $req->jumlah }} {{ $req->item->satuan ?? '' }}</strong>
                                    &bull; Stok: {{ $req->item->stok_saat_ini ?? 0 }}
                                </div>
                            </td>
                            <td class="px-4 py-3 max-w-xs text-xs text-slate-600">
                                {{ $req->keperluan }}
                                @if($req->catatan_admin)
                                    <div class="mt-1 text-[11px] text-slate-500 italic">Catatan: {{ $req->catatan_admin }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $req->status === 'Disetujui' ? 'bg-emerald-100 text-emerald-700' : ($req->status === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $req->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    @if($req->status === 'Menunggu' && auth()->user()->hasRole('admin_tu', 'staf_tu'))
                                        <form method="POST" action="{{ route('bhp.permintaan.approve', $req) }}"
                                              onsubmit="return confirm('Setujui permintaan ini dan keluarkan {{ $req->jumlah }} {{ $req->item->satuan ?? '' }} dari stok?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                                Setujui
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('bhp.permintaan.reject', $req) }}"
                                              onsubmit="return confirm('Tolak permintaan ini?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">
                                            {{ $req->processor ? 'Oleh ' . $req->processor->name : '-' }}
                                        </span>
                                    @endif

                                    @if(auth()->user()->hasRole('admin_tu'))
                                        <a href="{{ route('bhp.permintaan.edit', $req) }}" class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50" title="Edit">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                        <form method="POST" action="{{ route('bhp.permintaan.destroy', $req) }}"
                                              onsubmit="return confirm('Hapus permintaan barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50" title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-sm">
                                Belum ada permintaan barang habis pakai dari guru atau karyawan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($requests->hasPages())
            <div class="px-4 py-3 border-t border-sky-100">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
@endsection
