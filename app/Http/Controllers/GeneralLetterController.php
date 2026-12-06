<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGeneralLetterRequest;
use App\Models\Employee;
use App\Models\GeneralLetter;
use App\Models\LetterClassification;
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

class GeneralLetterController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', GeneralLetter::class);

        $query = GeneralLetter::with(['classification', 'creator']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('pihak_terkait', 'like', "%{$search}%")
                    ->orWhere('perihal', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis_surat')) {
            $query->where('jenis_surat', $request->jenis_surat);
        }

        $letters = $query->orderByDesc('tanggal_surat')->orderByDesc('id')->paginate(15)->withQueryString();
        $jenisList = GeneralLetter::JENIS;

        return view('surat-umum.index', compact('letters', 'jenisList'));
    }

    public function create(): View
    {
        Gate::authorize('create', GeneralLetter::class);

        $classifications = LetterClassification::orderBy('kode')->get();
        $jenisList = GeneralLetter::JENIS;
        $nextUrutan = str_pad((string) (GeneralLetter::withTrashed()->whereYear('tanggal_surat', now()->year)->count() + 1), 3, '0', STR_PAD_LEFT);
        $employees = Employee::orderBy('nama_lengkap')->get();

        return view('surat-umum.form', compact('classifications', 'jenisList', 'nextUrutan', 'employees'));
    }

    public function store(StoreGeneralLetterRequest $request): RedirectResponse
    {
        Gate::authorize('create', GeneralLetter::class);

        $data = $request->validated();
        $data['isi_surat'] = HtmlSanitizer::sanitize($data['isi_surat']);
        $data['created_by'] = Auth::id();

        $uploadedPath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = Str::uuid()->toString() . '.' . $file->extension();
            $uploadedPath = $file->storeAs('surat-umum', $filename, 'private');
            $data['file_path'] = $uploadedPath;
        } elseif ($request->filled('scanned_temp_file')) {
            $uploadedPath = app(ScannerService::class)->moveTempScanTo($request->input('scanned_temp_file'), 'surat-umum');
            if ($uploadedPath) {
                $data['file_path'] = $uploadedPath;
            }
        }

        try {
            $letter = DB::transaction(fn () => GeneralLetter::create($data));
        } catch (\Throwable $e) {
            if ($uploadedPath) {
                Storage::disk('private')->delete($uploadedPath);
            }
            throw $e;
        }

        return redirect()->route('surat-umum.show', $letter)
            ->with('success', 'Surat umum berhasil dibuat dan diarsipkan.');
    }

    public function show(GeneralLetter $generalLetter): View
    {
        Gate::authorize('view', $generalLetter);

        $generalLetter->load(['classification', 'creator']);

        return view('surat-umum.show', compact('generalLetter'));
    }

    public function edit(GeneralLetter $generalLetter): View
    {
        Gate::authorize('update', $generalLetter);

        $classifications = LetterClassification::orderBy('kode')->get();
        $jenisList = GeneralLetter::JENIS;
        $nextUrutan = str_pad((string) (GeneralLetter::withTrashed()->whereYear('tanggal_surat', now()->year)->count() + 1), 3, '0', STR_PAD_LEFT);
        $employees = Employee::orderBy('nama_lengkap')->get();

        return view('surat-umum.form', compact('generalLetter', 'classifications', 'jenisList', 'nextUrutan', 'employees'));
    }

    public function update(StoreGeneralLetterRequest $request, GeneralLetter $generalLetter): RedirectResponse
    {
        Gate::authorize('update', $generalLetter);

        $data = $request->validated();
        $data['isi_surat'] = HtmlSanitizer::sanitize($data['isi_surat']);
        $oldPath = $generalLetter->file_path;
        $newPath = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = Str::uuid()->toString() . '.' . $file->extension();
            $newPath = $file->storeAs('surat-umum', $filename, 'private');
            $data['file_path'] = $newPath;
        } elseif ($request->filled('scanned_temp_file')) {
            $newPath = app(ScannerService::class)->moveTempScanTo($request->input('scanned_temp_file'), 'surat-umum');
            if ($newPath) {
                $data['file_path'] = $newPath;
            }
        }

        try {
            DB::transaction(fn () => $generalLetter->update($data));
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('private')->delete($newPath);
            }
            throw $e;
        }

        if ($newPath && $oldPath) {
            Storage::disk('private')->delete($oldPath);
        }

        return redirect()->route('surat-umum.show', $generalLetter)
            ->with('success', 'Data surat umum berhasil diperbarui.');
    }

    public function cetak(GeneralLetter $generalLetter): View
    {
        Gate::authorize('view', $generalLetter);

        $generalLetter->load(['classification', 'creator']);

        return view('surat-umum.cetak', compact('generalLetter'));
    }

    public function destroy(GeneralLetter $generalLetter): RedirectResponse
    {
        Gate::authorize('delete', $generalLetter);

        $generalLetter->delete();

        return redirect()->route('surat-umum.index')
            ->with('success', 'Arsip surat umum berhasil dihapus.');
    }
}

