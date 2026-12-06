<?php

namespace App\Http\Controllers;

use App\Models\LetterClassification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LetterClassificationController extends Controller
{
    public function index(): View
    {
        $classifications = LetterClassification::withCount(['incomingLetters', 'outgoingLetters', 'generalLetters'])
            ->orderBy('kode')
            ->paginate(15);

        return view('klasifikasi.index', compact('classifications'));
    }

    public function create(): View
    {
        return view('klasifikasi.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:letter_classifications,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'kode.required' => 'Kode klasifikasi wajib diisi.',
            'kode.unique' => 'Kode klasifikasi sudah terdaftar.',
            'nama.required' => 'Nama klasifikasi wajib diisi.',
        ]);

        LetterClassification::create($validated);

        return redirect()->route('klasifikasi-surat.index')
            ->with('success', 'Klasifikasi surat berhasil ditambahkan.');
    }

    public function edit(LetterClassification $classification): View
    {
        return view('klasifikasi.form', compact('classification'));
    }

    public function update(Request $request, LetterClassification $classification): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('letter_classifications', 'kode')->ignore($classification->id)],
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $classification->update($validated);

        return redirect()->route('klasifikasi-surat.index')
            ->with('success', 'Klasifikasi surat berhasil diperbarui.');
    }

    public function destroy(LetterClassification $classification): RedirectResponse
    {
        if ($classification->incomingLetters()->exists() || $classification->outgoingLetters()->exists() || $classification->generalLetters()->exists()) {
            return back()->with('error', 'Klasifikasi tidak dapat dihapus karena masih digunakan pada arsip surat.');
        }

        $classification->delete();

        return redirect()->route('klasifikasi-surat.index')
            ->with('success', 'Klasifikasi surat berhasil dihapus.');
    }
}

