<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOutgoingLetterRequest;
use App\Models\Employee;
use App\Models\LetterClassification;
use App\Models\OutgoingLetter;
use App\Services\HtmlSanitizer;
use App\Services\ScannerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OutgoingLetterController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', OutgoingLetter::class);

        $query = OutgoingLetter::with(['classification', 'creator']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('tujuan', 'like', "%{$search}%")
                    ->orWhere('perihal', 'like', "%{$search}%");
            });
        }

        if ($request->filled('classification_id')) {
            $query->where('classification_id', $request->classification_id);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_surat', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_surat', '<=', $request->tanggal_sampai);
        }

        $letters = $query->orderByDesc('tanggal_surat')->orderByDesc('id')->paginate(15)->withQueryString();
        $classifications = LetterClassification::orderBy('kode')->get();

        return view('surat-keluar.index', compact('letters', 'classifications'));
    }

    public function create(): View
    {
        Gate::authorize('create', OutgoingLetter::class);

        $classifications = LetterClassification::orderBy('kode')->get();
        $nextUrutan = str_pad((string) (OutgoingLetter::withTrashed()->whereYear('tanggal_surat', now()->year)->count() + 1), 3, '0', STR_PAD_LEFT);
        $sifatList = OutgoingLetter::SIFAT;
        $employees = Employee::orderBy('nama_lengkap')->get();

        return view('surat-keluar.form', compact('classifications', 'nextUrutan', 'sifatList', 'employees'));
    }

    public function store(StoreOutgoingLetterRequest $request): RedirectResponse
    {
        Gate::authorize('create', OutgoingLetter::class);

        $data = $this->prepareOfficialFields($request->validated());
        $data['created_by'] = Auth::id();

        $uploadedPath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = Str::uuid()->toString().'.'.$file->extension();
            $uploadedPath = $file->storeAs('surat-keluar', $filename, 'private');
            $data['file_path'] = $uploadedPath;
        } elseif ($request->filled('scanned_temp_file')) {
            $uploadedPath = app(ScannerService::class)->moveTempScanTo($request->input('scanned_temp_file'), 'surat-keluar');
            if ($uploadedPath) {
                $data['file_path'] = $uploadedPath;
            }
        }

        try {
            $letter = DB::transaction(fn () => OutgoingLetter::create($data));
        } catch (\Throwable $e) {
            if ($uploadedPath) {
                Storage::disk('private')->delete($uploadedPath);
            }
            throw $e;
        }

        return redirect()->route('surat-keluar.show', $letter)
            ->with('success', 'Surat keluar berhasil diarsipkan.');
    }

    public function show(OutgoingLetter $outgoingLetter): View
    {
        Gate::authorize('view', $outgoingLetter);

        $outgoingLetter->load(['classification', 'creator']);

        return view('surat-keluar.show', compact('outgoingLetter'));
    }

    public function edit(OutgoingLetter $outgoingLetter): View
    {
        Gate::authorize('update', $outgoingLetter);

        $classifications = LetterClassification::orderBy('kode')->get();
        $nextUrutan = str_pad((string) (OutgoingLetter::withTrashed()->whereYear('tanggal_surat', now()->year)->count() + 1), 3, '0', STR_PAD_LEFT);
        $sifatList = OutgoingLetter::SIFAT;
        $employees = Employee::orderBy('nama_lengkap')->get();

        return view('surat-keluar.form', compact('outgoingLetter', 'classifications', 'nextUrutan', 'sifatList', 'employees'));
    }

    public function update(StoreOutgoingLetterRequest $request, OutgoingLetter $outgoingLetter): RedirectResponse
    {
        Gate::authorize('update', $outgoingLetter);

        $data = $this->prepareOfficialFields($request->validated());
        $oldPath = $outgoingLetter->file_path;
        $newPath = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = Str::uuid()->toString().'.'.$file->extension();
            $newPath = $file->storeAs('surat-keluar', $filename, 'private');
            $data['file_path'] = $newPath;
        } elseif ($request->filled('scanned_temp_file')) {
            $newPath = app(ScannerService::class)->moveTempScanTo($request->input('scanned_temp_file'), 'surat-keluar');
            if ($newPath) {
                $data['file_path'] = $newPath;
            }
        }

        try {
            DB::transaction(fn () => $outgoingLetter->update($data));
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('private')->delete($newPath);
            }
            throw $e;
        }

        if ($newPath && $oldPath) {
            Storage::disk('private')->delete($oldPath);
        }

        return redirect()->route('surat-keluar.show', $outgoingLetter)
            ->with('success', 'Data surat keluar berhasil diperbarui.');
    }

    public function cetak(OutgoingLetter $outgoingLetter): View
    {
        Gate::authorize('view', $outgoingLetter);

        $outgoingLetter->load(['classification', 'creator']);

        return view('surat-keluar.cetak', compact('outgoingLetter'));
    }

    public function destroy(OutgoingLetter $outgoingLetter): RedirectResponse
    {
        Gate::authorize('delete', $outgoingLetter);

        $outgoingLetter->delete();

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Arsip surat keluar berhasil dihapus.');
    }

    /**
     * Normalisasi dan sanitasi field surat resmi keluar.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepareOfficialFields(array $data): array
    {
        $data['sifat'] = filled($data['sifat'] ?? null) ? $data['sifat'] : 'Biasa';
        $data['lampiran'] = filled($data['lampiran'] ?? null) ? $data['lampiran'] : '-';
        $data['isi_surat'] = filled($data['isi_surat'] ?? null) ? HtmlSanitizer::sanitize($data['isi_surat']) : null;
        $data['penandatangan_jabatan'] = filled($data['penandatangan_jabatan'] ?? null) ? $data['penandatangan_jabatan'] : 'Kepala Sekolah';
        $data['penandatangan_nama'] = filled($data['penandatangan_nama'] ?? null) ? $data['penandatangan_nama'] : 'Drs. DIRWANTO';
        $data['penandatangan_pangkat'] = array_key_exists('penandatangan_pangkat', $data) ? $data['penandatangan_pangkat'] : 'Pembina Utama Muda';
        $data['penandatangan_nip'] = array_key_exists('penandatangan_nip', $data) ? $data['penandatangan_nip'] : '196705121995121002';

        return $data;
    }
}
