<?php

namespace App\Http\Controllers;

use App\Models\BhpItem;
use App\Models\BhpRequest;
use App\Models\Disposition;
use App\Models\Guest;
use App\Models\OfficialTravel;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function summary(): JsonResponse
    {
        $user = Auth::user();
        $alerts = [];

        if ($user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu')) {
            $pendingBhp = BhpRequest::with('item')
                ->where('status', 'Menunggu')
                ->orderByDesc('id')
                ->get();

            if ($pendingBhp->isNotEmpty()) {
                $latest = $pendingBhp->first();
                $alerts[] = [
                    'key' => 'bhp_req_' . $latest->id . '_' . $pendingBhp->count(),
                    'category' => 'Permintaan BHP',
                    'title' => $pendingBhp->count() . ' Permintaan Barang Menunggu',
                    'message' => "{$latest->nama_pemohon} meminta {$latest->jumlah} " . ($latest->item->satuan ?? 'unit') . ' ' . ($latest->item->nama_barang ?? 'Barang BHP'),
                    'time' => $latest->created_at?->diffForHumans() ?? 'Baru saja',
                    'url' => route('bhp.permintaan.index'),
                    'icon' => 'package-plus',
                    'color' => 'cyan',
                ];
            }

            $pendingDisp = Disposition::with('incomingLetter')
                ->where('status', 'Menunggu')
                ->orderByDesc('id')
                ->get();

            if ($pendingDisp->isNotEmpty()) {
                $latestDisp = $pendingDisp->first();
                $alerts[] = [
                    'key' => 'disp_' . $latestDisp->id . '_' . $pendingDisp->count(),
                    'category' => 'Disposisi',
                    'title' => $pendingDisp->count() . ' Disposisi Belum Diproses',
                    'message' => 'Surat: ' . ($latestDisp->incomingLetter->perihal ?? 'Surat Masuk'),
                    'time' => $latestDisp->created_at?->diffForHumans() ?? 'Baru saja',
                    'url' => route('surat-masuk.index'),
                    'icon' => 'mail-open',
                    'color' => 'amber',
                ];
            }

            $pendingSppd = OfficialTravel::where('status', 'Diajukan')
                ->orderByDesc('id')
                ->get();

            if ($pendingSppd->isNotEmpty()) {
                $latestSppd = $pendingSppd->first();
                $alerts[] = [
                    'key' => 'sppd_' . $latestSppd->id . '_' . $pendingSppd->count(),
                    'category' => 'SPT / SPPD',
                    'title' => $pendingSppd->count() . ' Pengajuan SPPD Menunggu',
                    'message' => "{$latestSppd->pegawai_nama} — {$latestSppd->tempat_tujuan}",
                    'time' => $latestSppd->created_at?->diffForHumans() ?? 'Baru saja',
                    'url' => route('sppd.index'),
                    'icon' => 'briefcase',
                    'color' => 'blue',
                ];
            }

            $lowStockCount = BhpItem::whereColumn('stok_saat_ini', '<=', 'stok_minimum')->count();
            if ($lowStockCount > 0) {
                $alerts[] = [
                    'key' => 'low_stock_' . $lowStockCount,
                    'category' => 'Stok BHP',
                    'title' => $lowStockCount . ' Barang Stok Menipis',
                    'message' => 'Segera lakukan pengecekan atau pengadaan stok barang.',
                    'time' => 'Saat ini',
                    'url' => route('bhp.items.index', ['menipis' => 1]),
                    'icon' => 'alert-triangle',
                    'color' => 'red',
                ];
            }
        }

        if ($user->hasRole('admin_tu', 'staf_tu', 'piket')) {
            $activeGuests = Guest::whereDate('check_in', today())
                ->whereNull('check_out')
                ->orderByDesc('id')
                ->get();

            if ($activeGuests->isNotEmpty()) {
                $latestGuest = $activeGuests->first();
                $alerts[] = [
                    'key' => 'guest_' . $latestGuest->id . '_' . $activeGuests->count(),
                    'category' => 'Buku Tamu',
                    'title' => $activeGuests->count() . ' Tamu Sedang Berkunjung',
                    'message' => "{$latestGuest->nama_lengkap} ({$latestGuest->instansi_alamat}) → {$latestGuest->pihak_dituju}",
                    'time' => $latestGuest->check_in?->diffForHumans() ?? 'Baru saja',
                    'url' => route('kunjungan.index'),
                    'icon' => 'users',
                    'color' => 'emerald',
                ];
            }
        }

        return response()->json([
            'total' => count($alerts),
            'alerts' => $alerts,
        ]);
    }
}

