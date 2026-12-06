<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BhpRequest;
use App\Models\BhpTransaction;
use App\Models\Disposition;
use App\Models\GeneralLetter;
use App\Models\IncomingLetter;
use App\Models\OfficialTravel;
use App\Models\OutgoingLetter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    private const LETTER_TYPES = [
        IncomingLetter::class => 'Surat Masuk',
        OutgoingLetter::class => 'Surat Keluar',
        OfficialTravel::class => 'SPT / SPPD',
        GeneralLetter::class => 'Surat Umum',
        Disposition::class => 'Disposisi',
    ];

    public function surat(Request $request): View
    {
        $userId = $request->input('user_id');
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');
        $jenis = $request->input('jenis');
        $search = trim((string) $request->input('search', ''));

        $letterQuery = ActivityLog::with('user')
            ->whereIn('subject_type', array_keys(self::LETTER_TYPES));

        if ($jenis && array_key_exists($jenis, self::LETTER_TYPES)) {
            $letterQuery->where('subject_type', $jenis);
        }
        if ($userId) {
            $letterQuery->where('user_id', $userId);
        }
        if ($dari) {
            $letterQuery->whereDate('created_at', '>=', $dari);
        }
        if ($sampai) {
            $letterQuery->whereDate('created_at', '<=', $sampai);
        }
        if ($search !== '') {
            $letterQuery->where('description', 'like', "%{$search}%");
        }

        $letterLogs = $letterQuery->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $users = User::orderBy('name')->get();
        $letterTypes = self::LETTER_TYPES;

        $stats = [
            'total_dibuat' => ActivityLog::whereIn('subject_type', array_keys(self::LETTER_TYPES))->where('action', 'created')->count(),
            'hari_ini' => ActivityLog::whereIn('subject_type', array_keys(self::LETTER_TYPES))->where('action', 'created')->whereDate('created_at', today())->count(),
            'diubah' => ActivityLog::whereIn('subject_type', array_keys(self::LETTER_TYPES))->where('action', 'updated')->count(),
            'dihapus' => ActivityLog::whereIn('subject_type', array_keys(self::LETTER_TYPES))->where('action', 'deleted')->count(),
        ];

        return view('monitoring.surat', compact('letterLogs', 'letterTypes', 'users', 'stats'));
    }

    public function bhp(Request $request): View
    {
        $userId = $request->input('user_id');
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');
        $search = trim((string) $request->input('search', ''));

        $reqQuery = BhpRequest::with(['item', 'processor']);
        if ($userId) {
            $reqQuery->where('processed_by', $userId);
        }
        if ($dari) {
            $reqQuery->whereDate('tanggal_permintaan', '>=', $dari);
        }
        if ($sampai) {
            $reqQuery->whereDate('tanggal_permintaan', '<=', $sampai);
        }
        if ($search !== '') {
            $reqQuery->where(function ($q) use ($search) {
                $q->where('kode_permintaan', 'like', "%{$search}%")
                    ->orWhere('nama_pemohon', 'like', "%{$search}%")
                    ->orWhereHas('item', fn ($iq) => $iq->where('nama_barang', 'like', "%{$search}%"));
            });
        }

        $bhpRequests = $reqQuery->orderByRaw("CASE WHEN status = 'Menunggu' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(12, ['*'], 'req_page')
            ->withQueryString();

        $keluarQuery = BhpTransaction::with(['item', 'user'])
            ->where('tipe', 'keluar');

        if ($userId) {
            $keluarQuery->where('user_id', $userId);
        }
        if ($dari) {
            $keluarQuery->whereDate('tanggal', '>=', $dari);
        }
        if ($sampai) {
            $keluarQuery->whereDate('tanggal', '<=', $sampai);
        }
        if ($search !== '') {
            $keluarQuery->where(function ($q) use ($search) {
                $q->where('penerima', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%")
                    ->orWhereHas('item', fn ($iq) => $iq->where('nama_barang', 'like', "%{$search}%"));
            });
        }

        $bhpKeluarLogs = $keluarQuery->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(12, ['*'], 'keluar_page')
            ->withQueryString();

        $users = User::orderBy('name')->get();

        $stats = [
            'menunggu' => BhpRequest::where('status', 'Menunggu')->count(),
            'disetujui' => BhpRequest::where('status', 'Disetujui')->count(),
            'ditolak' => BhpRequest::where('status', 'Ditolak')->count(),
            'keluar_total' => BhpTransaction::where('tipe', 'keluar')->count(),
        ];

        return view('monitoring.bhp', compact('bhpRequests', 'bhpKeluarLogs', 'users', 'stats'));
    }
}
