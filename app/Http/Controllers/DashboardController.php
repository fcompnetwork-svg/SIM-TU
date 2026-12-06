<?php

namespace App\Http\Controllers;

use App\Models\BhpItem;
use App\Models\BhpTransaction;
use App\Models\Disposition;
use App\Models\GeneralLetter;
use App\Models\Guest;
use App\Models\IncomingLetter;
use App\Models\OfficialTravel;
use App\Models\OutgoingLetter;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $tamuHariIni = Guest::whereDate('check_in', $today)->count();
        $tamuAktif = Guest::whereDate('check_in', $today)->whereNull('check_out')->count();

        $suratMasukBulanIni = IncomingLetter::whereBetween('tanggal_diterima', [$startOfMonth, $endOfMonth])->count();
        $suratKeluarBulanIni = OutgoingLetter::whereBetween('tanggal_surat', [$startOfMonth, $endOfMonth])->count();
        $sppdBulanIni = OfficialTravel::whereBetween('tanggal_berangkat', [$startOfMonth, $endOfMonth])->count();
        $suratUmumBulanIni = GeneralLetter::whereBetween('tanggal_surat', [$startOfMonth, $endOfMonth])->count();

        $disposisiBelumSelesai = Disposition::whereIn('status', ['Belum Diproses', 'Diproses'])->count();

        $stokMenipisItems = BhpItem::whereColumn('stok_saat_ini', '<=', 'stok_minimum')
            ->orderBy('stok_saat_ini')
            ->get();
        $jumlahStokMenipis = $stokMenipisItems->count();

        $suratMasukTerbaru = IncomingLetter::with(['classification', 'dispositions'])
            ->orderByDesc('tanggal_diterima')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $labels = [];
        $guestChartData = [];
        $bhpMasukData = [];
        $bhpKeluarData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->translatedFormat('d M');

            $guestChartData[] = Guest::whereDate('check_in', $date)->count();
            $bhpMasukData[] = (int) BhpTransaction::where('tipe', 'masuk')
                ->whereDate('tanggal', $date)
                ->sum('jumlah');
            $bhpKeluarData[] = (int) BhpTransaction::where('tipe', 'keluar')
                ->whereDate('tanggal', $date)
                ->sum('jumlah');
        }

        return view('dashboard', compact(
            'tamuHariIni',
            'tamuAktif',
            'suratMasukBulanIni',
            'suratKeluarBulanIni',
            'sppdBulanIni',
            'suratUmumBulanIni',
            'disposisiBelumSelesai',
            'stokMenipisItems',
            'jumlahStokMenipis',
            'suratMasukTerbaru',
            'labels',
            'guestChartData',
            'bhpMasukData',
            'bhpKeluarData'
        ));
    }
}

