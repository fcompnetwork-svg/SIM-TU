<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIncomingLetterRequest;
use App\Models\Disposition;
use App\Models\IncomingLetter;
use App\Models\LetterClassification;
use App\Services\ScannerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IncomingLetterController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', IncomingLetter::class);

        $query = IncomingLetter::with(['classification', 'dispositions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_agenda', 'like', "%{$search}%")
                    ->orWhere('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('pengirim', 'like', "%{$search}%")
                    ->orWhere('perihal', 'like', "%{$search}%");
            });
        }

        if ($request->filled('classification_id')) {
            $query->where('classification_id', $request->classification_id);
        }

        if ($request->filled('sifat')) {
            $query->where('sifat', $request->sifat);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_diterima', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_diterima', '<=', $request->tanggal_sampai);
        }

        $letters = $query->orderByDesc('tanggal_diterima')->orderByDesc('id')->paginate(15)->withQueryString();
        $classifications = LetterClassification::orderBy('kode')->get();
        $sifatList = IncomingLetter::SIFAT;

        return view('surat-masuk.index', compact('letters', 'classifications', 'sifatList'));
    }

    public function create(): View
    {
        Gate::authorize('create', IncomingLetter::class);

        $nomorAgenda = IncomingLetter::generateNomorAgenda();
        $classifications = LetterClassification::orderBy('kode')->get();
        $sifatList = IncomingLetter::SIFAT;

        return view('surat-masuk.form', compact('nomorAgenda', 'classifications', 'sifatList'));
    }

    public function store(StoreIncomingLetterRequest $request): RedirectResponse
    {
        Gate::authorize('create', IncomingLetter::class);

        $data = $request->validated();
        $data['created_by'] = Auth::id();

        $uploadedPath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = Str::uuid()->toString() . '.' . $file->extension();
            $uploadedPath = $file->storeAs('surat-masuk', $filename, 'private');
            $data['file_path'] = $uploadedPath;
        } elseif ($request->filled('scanned_temp_file')) {
            $uploadedPath = app(ScannerService::class)->moveTempScanTo($request->input('scanned_temp_file'), 'surat-masuk');
            if ($uploadedPath) {
                $data['file_path'] = $uploadedPath;
            }
        }

        try {
            $letter = DB::transaction(fn () => IncomingLetter::create($data));
        } catch (\Throwable $e) {
            if ($uploadedPath) {
                Storage::disk('private')->delete($uploadedPath);
            }
            throw $e;
        }

        return redirect()->route('surat-masuk.show', $letter)
            ->with('success', 'Surat masuk berhasil diarsipkan.');
    }

    public function show(IncomingLetter $incomingLetter): View
    {
        Gate::authorize('view', $incomingLetter);

        $incomingLetter->load(['classification', 'creator', 'dispositions.user']);
        $statusList = Disposition::STATUS;

        return view('surat-masuk.show', compact('incomingLetter', 'statusList'));
    }

    public function cetakDisposisi(IncomingLetter $incomingLetter): View
    {
        Gate::authorize('view', $incomingLetter);

        $incomingLetter->load(['classification', 'dispositions.user']);

        return view('surat-masuk.cetak-disposisi', compact('incomingLetter'));
    }

    public function edit(IncomingLetter $incomingLetter): View
    {
        Gate::authorize('update', $incomingLetter);

        $classifications = LetterClassification::orderBy('kode')->get();
        $sifatList = IncomingLetter::SIFAT;

        return view('surat-masuk.form', compact('incomingLetter', 'classifications', 'sifatList'));
    }

    public function update(StoreIncomingLetterRequest $request, IncomingLetter $incomingLetter): RedirectResponse
    {
        Gate::authorize('update', $incomingLetter);

        $data = $request->validated();
        $oldPath = $incomingLetter->file_path;
        $newPath = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = Str::uuid()->toString() . '.' . $file->extension();
            $newPath = $file->storeAs('surat-masuk', $filename, 'private');
            $data['file_path'] = $newPath;
        } elseif ($request->filled('scanned_temp_file')) {
            $newPath = app(ScannerService::class)->moveTempScanTo($request->input('scanned_temp_file'), 'surat-masuk');
            if ($newPath) {
                $data['file_path'] = $newPath;
            }
        }

        try {
            DB::transaction(fn () => $incomingLetter->update($data));
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('private')->delete($newPath);
            }
            throw $e;
        }

        if ($newPath && $oldPath) {
            Storage::disk('private')->delete($oldPath);
        }

        return redirect()->route('surat-masuk.show', $incomingLetter)
            ->with('success', 'Data surat masuk berhasil diperbarui.');
    }

    public function destroy(IncomingLetter $incomingLetter): RedirectResponse
    {
        Gate::authorize('delete', $incomingLetter);

        $incomingLetter->delete();

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Arsip surat masuk berhasil dihapus.');
    }

    public function storeDisposition(Request $request, IncomingLetter $incomingLetter): RedirectResponse
    {
        Gate::authorize('create', Disposition::class);

        $validated = $request->validate([
            'tujuan_disposisi' => ['required', 'string', 'max:255'],
            'isi_instruksi' => ['required', 'string', 'max:2000'],
            'batas_waktu' => ['nullable', 'date'],
            'status' => ['required', Rule::in(Disposition::STATUS)],
        ], [
            'tujuan_disposisi.required' => 'Tujuan disposisi wajib diisi.',
            'isi_instruksi.required' => 'Isi instruksi disposisi wajib diisi.',
        ]);

        $incomingLetter->dispositions()->create([
            'user_id' => Auth::id(),
            'tujuan_disposisi' => $validated['tujuan_disposisi'],
            'isi_instruksi' => $validated['isi_instruksi'],
            'batas_waktu' => $validated['batas_waktu'] ?? null,
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Disposisi digital berhasil dikirim.');
    }

    public function updateDisposition(Request $request, Disposition $disposition): RedirectResponse
    {
        Gate::authorize('updateStatus', $disposition);

        $validated = $request->validate([
            'status' => ['required', Rule::in(Disposition::STATUS)],
            'catatan_tindak_lanjut' => ['nullable', 'string', 'max:1000'],
        ]);

        $disposition->update($validated);

        return back()->with('success', 'Status tindak lanjut disposisi berhasil diperbarui.');
    }
}

