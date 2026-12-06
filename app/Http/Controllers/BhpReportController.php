<?php

namespace App\Http\Controllers;

use App\Models\BhpItem;
use App\Models\BhpTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BhpReportController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', BhpItem::class);

        [$bulan, $tahun, $rekapItems, $transaksiBulanan] = $this->buildReportData($request);

        return view('bhp.laporan.index', compact('bulan', 'tahun', 'rekapItems', 'transaksiBulanan'));
    }

    public function cetak(Request $request): View
    {
        Gate::authorize('viewAny', BhpItem::class);

        [$bulan, $tahun, $rekapItems, $transaksiBulanan] = $this->buildReportData($request);

        return view('bhp.laporan.cetak', compact('bulan', 'tahun', 'rekapItems', 'transaksiBulanan'));
    }

    private function buildReportData(Request $request): array
    {
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        $startDate = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $items = BhpItem::orderBy('kategori')->orderBy('nama_barang')->get();

        $rekapItems = $items->map(function (BhpItem $item) use ($startDate, $endDate) {
            $masuk = (int) BhpTransaction::where('bhp_item_id', $item->id)
                ->where('tipe', 'masuk')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->sum('jumlah');

            $keluar = (int) BhpTransaction::where('bhp_item_id', $item->id)
                ->where('tipe', 'keluar')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->sum('jumlah');

            $nilaiMasuk = (float) BhpTransaction::where('bhp_item_id', $item->id)
                ->where('tipe', 'masuk')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->sum('total_harga');

            return [
                'item' => $item,
                'masuk' => $masuk,
                'keluar' => $keluar,
                'nilai_masuk' => $nilaiMasuk,
            ];
        });

        $transaksiBulanan = BhpTransaction::with(['item', 'user'])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        return [$bulan, $tahun, $rekapItems, $transaksiBulanan];
    }
}

