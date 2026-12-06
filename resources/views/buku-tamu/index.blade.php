@extends('layouts.app')

@section('title', 'Daftar Kunjungan Tamu')
@section('header', 'Manajemen Kunjungan Tamu')
@section('subheader', 'Daftar kunjungan harian, pencatatan check-out, dan ekspor rekapitulasi')

@section('content')
    @php
        $tamuHariIni = \App\Models\Guest::whereDate('waktu_masuk', today())->count();
        $tamuAktif = \App\Models\Guest::whereNull('waktu_keluar')->count();
        $tamuSelesaiHariIni = \App\Models\Guest::whereDate('waktu_masuk', today())->whereNotNull('waktu_keluar')->count();
        $totalTamu = \App\Models\Guest::count();
    @endphp
    @include('partials.page-dashboard', [
        'icon' => 'users',
        'title' => 'Dasbor Buku Tamu Digital',
        'subtitle' => 'Pantau arus kunjungan tamu harian, tamu aktif di sekolah, dan riwayat check-out.',
        'badge' => 'Hari Ini: ' . now()->translatedFormat('d M Y'),
        'cards' => [
            ['label' => 'Tamu Hari Ini', 'value' => $tamuHariIni, 'sub' => 'Check-in hari ini', 'icon' => 'user-plus', 'color' => 'blue'],
            ['label' => 'Sedang Berkunjung', 'value' => $tamuAktif, 'sub' => 'Belum check-out', 'icon' => 'clock', 'color' => 'amber'],
            ['label' => 'Selesai Hari Ini', 'value' => $tamuSelesaiHariIni, 'sub' => 'Sudah check-out', 'icon' => 'user-check', 'color' => 'emerald'],
            ['label' => 'Total Kunjungan', 'value' => $totalTamu, 'sub' => 'Seluruh riwayat tercatat', 'icon' => 'book-open', 'color' => 'cyan'],
        ],
    ])

    <div x-data="{ modalImg: null, modalTitle: '', qrModal: false }">
        <div class="glass-card anim-enter rounded-2xl p-4 mb-5">
            <form method="GET" action="{{ route('kunjungan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div class="lg:col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Nama tamu, instansi, pihak dituju..."
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:border-blue-700 focus:ring-2 focus:ring-blue-700/20 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
                    <select name="kategori" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium transition">
                        Filter
                    </button>
                    <a href="{{ route('kunjungan.index') }}" class="px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">
                        Reset
                    </a>
                </div>
            </form>

            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('buku-tamu.kiosk') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold transition">
                        <i data-lucide="tablet" class="w-4 h-4"></i>
                        <span>Buka Mode Kios Tamu</span>
                    </a>
                    <button type="button" @click="qrModal = true"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-semibold transition">
                        <i data-lucide="qr-code" class="w-4 h-4"></i>
                        <span>Barcode 2D Buku Tamu</span>
                    </button>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('kunjungan.cetak', request()->query()) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium transition">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Cetak Rekap</span>
                    </a>
                    <a href="{{ route('kunjungan.export-csv', request()->query()) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium transition">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Ekspor CSV</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="glass-card anim-enter anim-delay-2 rounded-2xl overflow-hidden">
            {{-- Mobile card list (layar HP) --}}
            <div class="md:hidden divide-y divide-sky-100/80">
                @forelse($guests as $guest)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-900 truncate">{{ $guest->nama_lengkap }}</div>
                                <div class="text-xs text-slate-500 truncate">{{ $guest->instansi_alamat }}</div>
                                <div class="text-xs text-blue-700 font-medium">{{ $guest->no_hp }}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sky-100/80 text-blue-800 shrink-0">
                                {{ $guest->kategori }}
                            </span>
                        </div>

                        <div class="bg-sky-50/70 rounded-xl p-2.5 border border-sky-100 text-xs space-y-1">
                            <div class="font-semibold text-slate-800">Tujuan: {{ $guest->pihak_dituju }}</div>
                            <div class="text-slate-600">{{ $guest->keperluan }}</div>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <div>
                                <div class="text-slate-700 font-medium">In: {{ $guest->check_in->format('d/m/Y H:i') }}</div>
                                @if($guest->check_out)
                                    <div class="text-emerald-600">Out: {{ $guest->check_out->format('d/m/Y H:i') }}</div>
                                @else
                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded bg-amber-100 text-amber-700 font-semibold">Masih di lokasi</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-1.5">
                                @if($guest->foto_path)
                                    <button type="button"
                                            @click="modalImg = '{{ route('files.buku-tamu', [$guest, 'foto']) }}'; modalTitle = 'Foto: {{ addslashes($guest->nama_lengkap) }}'"
                                            class="px-2.5 py-1.5 rounded-lg bg-white border border-sky-200 text-xs font-medium text-slate-700">
                                        Foto
                                    </button>
                                @endif
                                @if($guest->ttd_path)
                                    <button type="button"
                                            @click="modalImg = '{{ route('files.buku-tamu', [$guest, 'ttd']) }}'; modalTitle = 'Tanda Tangan: {{ addslashes($guest->nama_lengkap) }}'"
                                            class="px-2.5 py-1.5 rounded-lg bg-white border border-sky-200 text-xs font-medium text-slate-700">
                                        TTD
                                    </button>
                                @endif
                                @if(!$guest->check_out)
                                    @can('checkout', $guest)
                                        <form method="POST" action="{{ route('kunjungan.checkout', $guest) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold">
                                                Out
                                            </button>
                                        </form>
                                    @endcan
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-sm">Belum ada data kunjungan tamu.</div>
                @endforelse
            </div>

            {{-- Desktop table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Tamu & Instansi</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Tujuan & Keperluan</th>
                            <th class="px-4 py-3 text-center">Foto / TTD</th>
                            <th class="px-4 py-3">Check-In / Out</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($guests as $guest)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">{{ $guest->nama_lengkap }}</div>
                                    <div class="text-xs text-slate-500">{{ $guest->instansi_alamat }}</div>
                                    <div class="text-xs text-blue-700">{{ $guest->no_hp }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-800">
                                        {{ $guest->kategori }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 max-w-xs">
                                    <div class="font-medium text-slate-800 text-xs">{{ $guest->pihak_dituju }}</div>
                                    <div class="text-xs text-slate-500 line-clamp-2">{{ $guest->keperluan }}</div>
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($guest->foto_path)
                                            <button type="button"
                                                    @click="modalImg = '{{ route('files.buku-tamu', [$guest, 'foto']) }}'; modalTitle = 'Foto: {{ addslashes($guest->nama_lengkap) }}'"
                                                    class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs text-slate-700">
                                                Foto
                                            </button>
                                        @endif
                                        @if($guest->ttd_path)
                                            <button type="button"
                                                    @click="modalImg = '{{ route('files.buku-tamu', [$guest, 'ttd']) }}'; modalTitle = 'Tanda Tangan: {{ addslashes($guest->nama_lengkap) }}'"
                                                    class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs text-slate-700">
                                                TTD
                                            </button>
                                        @endif
                                        @if(!$guest->foto_path && !$guest->ttd_path)
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-xs">
                                    <div class="text-slate-700 font-medium">In: {{ $guest->check_in->format('d/m/Y H:i') }}</div>
                                    @if($guest->check_out)
                                        <div class="text-emerald-600">Out: {{ $guest->check_out->format('d/m/Y H:i') }}</div>
                                    @else
                                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded bg-amber-100 text-amber-700 font-medium">Masih di lokasi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if(!$guest->check_out)
                                            @can('checkout', $guest)
                                                <form method="POST" action="{{ route('kunjungan.checkout', $guest) }}">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-3 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium transition">
                                                        Check-Out
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif
                                        @can('update', $guest)
                                            <a href="{{ route('kunjungan.edit', $guest) }}" class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50" title="Edit">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $guest)
                                            <form method="POST" action="{{ route('kunjungan.destroy', $guest) }}"
                                                  onsubmit="return confirm('Hapus data tamu ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-sm">Belum ada data kunjungan tamu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($guests->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">
                    {{ $guests->links() }}
                </div>
            @endif
        </div>

        <div x-show="modalImg" x-cloak @click.self="modalImg = null"
             class="fixed inset-0 z-50 bg-slate-900/70 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-semibold text-sm text-slate-800" x-text="modalTitle"></h3>
                    <button @click="modalImg = null" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-4 bg-slate-50 flex justify-center">
                    <img :src="modalImg" class="max-h-80 rounded-lg border border-slate-200 bg-white" alt="Preview">
                </div>
            </div>
        </div>

        {{-- Modal Barcode 2D (QR Code) Buku Tamu Digital --}}
        <div x-show="qrModal" x-cloak @click.self="qrModal = false"
             class="fixed inset-0 z-50 bg-slate-900/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-sm w-full overflow-hidden shadow-2xl border border-sky-200 text-center">
                <div class="px-5 py-3.5 bg-gradient-to-r from-blue-800 to-cyan-600 text-white flex items-center justify-between">
                    <h3 class="font-bold text-sm flex items-center gap-2">
                        <i data-lucide="qr-code" class="w-4 h-4"></i>
                        <span>Barcode 2D Buku Tamu Digital</span>
                    </h3>
                    <button @click="qrModal = false" class="text-white/80 hover:text-white">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <p class="text-xs text-slate-600">
                        Scan QR Code ini menggunakan kamera HP tamu untuk langsung membuka formulir Buku Tamu Digital.
                    </p>
                    <div class="inline-block p-3 rounded-2xl border-2 border-dashed border-sky-300 bg-white">
                        {!! \App\Services\QrCodeService::svg(route('buku-tamu.kiosk'), 210) !!}
                    </div>
                    <div class="text-[11px] text-slate-500 break-all bg-slate-50 px-3 py-2 rounded-xl border border-slate-200">
                        {{ route('buku-tamu.kiosk') }}
                    </div>
                    <div class="flex items-center justify-center gap-2 pt-1">
                        <a href="{{ route('kunjungan.qr-cetak') }}"
                           class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition inline-flex items-center gap-1.5">
                            <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                            <span>Cetak Poster QR</span>
                        </a>
                        <button type="button" @click="qrModal = false"
                                class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

