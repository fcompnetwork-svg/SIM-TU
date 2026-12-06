<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfficialTravelRequest;
use App\Models\Employee;
use App\Models\OfficialTravel;
use App\Services\ScannerService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OfficialTravelController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', OfficialTravel::class);

        $query = OfficialTravel::with(['creator', 'approver']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_sppd', 'like', "%{$search}%")
                    ->orWhere('pegawai_nama', 'like', "%{$search}%")
                    ->orWhere('tempat_tujuan', 'like', "%{$search}%")
                    ->orWhere('maksud_perjalanan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $travels = $query->orderByDesc('tanggal_berangkat')->orderByDesc('id')->paginate(15)->withQueryString();
        $statusList = OfficialTravel::STATUS;

        return view('sppd.index', compact('travels', 'statusList'));
    }

    public function create(): View
    {
        Gate::authorize('create', OfficialTravel::class);

        $nomorSppd = OfficialTravel::generateNomorSppd();
        $sumberDanaList = OfficialTravel::SUMBER_DANA;
        $employees = Employee::orderBy('nama_lengkap')->get();

        return view('sppd.form', compact('nomorSppd', 'sumberDanaList', 'employees'));
    }

    public function store(StoreOfficialTravelRequest $request): RedirectResponse
    {
        Gate::authorize('create', OfficialTravel::class);

        $data = $request->validated();
        $data['created_by'] = Auth::id();
        $data['lama_hari'] = Carbon::parse($data['tanggal_berangkat'])->diffInDays(Carbon::parse($data['tanggal_kembali'])) + 1;
        $data['status'] = 'Draft';

        $uploadedPath = null;
        if ($request->hasFile('file_laporan')) {
            $file = $request->file('file_laporan');
            $filename = Str::uuid()->toString() . '.' . $file->extension();
            $uploadedPath = $file->storeAs('sppd', $filename, 'private');
            $data['file_laporan_path'] = $uploadedPath;
        } elseif ($request->filled('scanned_temp_file')) {
            $uploadedPath = app(ScannerService::class)->moveTempScanTo($request->input('scanned_temp_file'), 'sppd');
            if ($uploadedPath) {
                $data['file_laporan_path'] = $uploadedPath;
            }
        }

        try {
            $sppd = DB::transaction(fn () => OfficialTravel::create($data));
        } catch (\Throwable $e) {
            if ($uploadedPath) {
                Storage::disk('private')->delete($uploadedPath);
            }
            throw $e;
        }

        return redirect()->route('sppd.show', $sppd)
            ->with('success', 'Surat Perjalanan Dinas (SPPD) berhasil dibuat.');
    }

    public function show(OfficialTravel $officialTravel): View
    {
        Gate::authorize('view', $officialTravel);

        $officialTravel->load(['creator', 'approver']);

        return view('sppd.show', compact('officialTravel'));
    }

    public function edit(OfficialTravel $officialTravel): View
    {
        Gate::authorize('update', $officialTravel);

        $sumberDanaList = OfficialTravel::SUMBER_DANA;
        $employees = Employee::orderBy('nama_lengkap')->get();

        return view('sppd.form', compact('officialTravel', 'sumberDanaList', 'employees'));
    }

    public function update(StoreOfficialTravelRequest $request, OfficialTravel $officialTravel): RedirectResponse
    {
        Gate::authorize('update', $officialTravel);

        $data = $request->validated();
        $data['lama_hari'] = Carbon::parse($data['tanggal_berangkat'])->diffInDays(Carbon::parse($data['tanggal_kembali'])) + 1;

        $oldPath = $officialTravel->file_laporan_path;
        $newPath = null;

        if ($request->hasFile('file_laporan')) {
            $file = $request->file('file_laporan');
            $filename = Str::uuid()->toString() . '.' . $file->extension();
            $newPath = $file->storeAs('sppd', $filename, 'private');
            $data['file_laporan_path'] = $newPath;
        } elseif ($request->filled('scanned_temp_file')) {
            $newPath = app(ScannerService::class)->moveTempScanTo($request->input('scanned_temp_file'), 'sppd');
            if ($newPath) {
                $data['file_laporan_path'] = $newPath;
            }
        }

        try {
            DB::transaction(fn () => $officialTravel->update($data));
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('private')->delete($newPath);
            }
            throw $e;
        }

        if ($newPath && $oldPath) {
            Storage::disk('private')->delete($oldPath);
        }

        return redirect()->route('sppd.show', $officialTravel)
            ->with('success', 'Data SPPD berhasil diperbarui.');
    }

    public function approve(OfficialTravel $officialTravel): RedirectResponse
    {
        Gate::authorize('approve', $officialTravel);

        if ($officialTravel->status === 'Draft') {
            $officialTravel->update([
                'status' => 'Disetujui',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            return back()->with('success', "SPPD {$officialTravel->nomor_sppd} telah disetujui.");
        }

        if ($officialTravel->status === 'Disetujui') {
            $officialTravel->update([
                'status' => 'Selesai',
            ]);

            return back()->with('success', "SPPD {$officialTravel->nomor_sppd} ditandai selesai.");
        }

        return back()->with('info', 'SPPD ini sudah berstatus Selesai.');
    }

    public function cetak(OfficialTravel $officialTravel): View
    {
        Gate::authorize('view', $officialTravel);

        $officialTravel->load(['creator', 'approver']);

        return view('sppd.cetak', compact('officialTravel'));
    }

    public function cetakSpt(OfficialTravel $officialTravel): View
    {
        Gate::authorize('view', $officialTravel);

        $officialTravel->load(['creator', 'approver']);

        return view('sppd.cetak-spt', compact('officialTravel'));
    }

    public function destroy(OfficialTravel $officialTravel): RedirectResponse
    {
        Gate::authorize('delete', $officialTravel);

        $officialTravel->delete();

        return redirect()->route('sppd.index')
            ->with('success', 'Data SPPD berhasil dihapus.');
    }
}

