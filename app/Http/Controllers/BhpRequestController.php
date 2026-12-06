<?php

namespace App\Http\Controllers;

use App\Models\BhpItem;
use App\Models\BhpRequest;
use App\Models\BhpTransaction;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BhpRequestController extends Controller
{
    public function createPublic(Request $request): View
    {
        $items = BhpItem::where('stok_saat_ini', '>', 0)->orderBy('nama_barang')->get();
        $employees = Employee::orderBy('nama_lengkap')->get();
        $trackedRequest = null;

        if ($request->filled('kode')) {
            $trackedRequest = BhpRequest::with('item')
                ->where('kode_permintaan', trim((string) $request->kode))
                ->first();
        }

        return view('bhp.permintaan.public', compact('items', 'employees', 'trackedRequest'));
    }

    public function storePublic(Request $request): RedirectResponse
    {
        if ($request->filled('website_url')) {
            return redirect()->route('bhp.permintaan.public');
        }

        $validated = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'nama_pemohon' => ['required', 'string', 'max:150'],
            'jabatan_unit' => ['required', 'string', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'bhp_item_id' => ['required', 'exists:bhp_items,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keperluan' => ['required', 'string', 'max:1000'],
        ], [
            'nama_pemohon.required' => 'Nama pemohon wajib diisi.',
            'jabatan_unit.required' => 'Jabatan / unit kerja wajib diisi.',
            'bhp_item_id.required' => 'Pilih barang yang diminta.',
            'jumlah.min' => 'Jumlah permintaan minimal 1.',
            'keperluan.required' => 'Keperluan penggunaan barang wajib diisi.',
        ]);

        $item = BhpItem::findOrFail($validated['bhp_item_id']);
        if ((int) $validated['jumlah'] > (int) $item->stok_saat_ini) {
            throw ValidationException::withMessages([
                'jumlah' => "Jumlah diminta melebihi stok tersedia ({$item->stok_saat_ini} {$item->satuan}).",
            ]);
        }

        $todayPrefix = 'REQ-' . now()->format('Ymd') . '-';
        $lastToday = BhpRequest::where('kode_permintaan', 'like', $todayPrefix . '%')
            ->orderByDesc('id')
            ->value('kode_permintaan');
        $seq = $lastToday ? ((int) substr($lastToday, -3)) + 1 : 1;
        $kode = $todayPrefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);

        $bhpRequest = BhpRequest::create([
            'kode_permintaan' => $kode,
            'employee_id' => $validated['employee_id'] ?? null,
            'nama_pemohon' => $validated['nama_pemohon'],
            'jabatan_unit' => $validated['jabatan_unit'],
            'no_hp' => $validated['no_hp'] ?? null,
            'bhp_item_id' => $item->id,
            'jumlah' => (int) $validated['jumlah'],
            'keperluan' => $validated['keperluan'],
            'tanggal_permintaan' => today()->toDateString(),
            'status' => 'Menunggu',
        ]);

        return redirect()->route('bhp.permintaan.public')
            ->with('success', "Permintaan barang berhasil dikirim dengan kode {$bhpRequest->kode_permintaan}.")
            ->with('kode_permintaan', $bhpRequest->kode_permintaan);
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', BhpTransaction::class);

        $query = BhpRequest::with(['item', 'employee', 'processor']);

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('kode_permintaan', 'like', "%{$s}%")
                    ->orWhere('nama_pemohon', 'like', "%{$s}%")
                    ->orWhere('jabatan_unit', 'like', "%{$s}%")
                    ->orWhereHas('item', fn ($iq) => $iq->where('nama_barang', 'like', "%{$s}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->orderByRaw("CASE WHEN status = 'Menunggu' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('bhp.permintaan.index', compact('requests'));
    }

    public function approve(Request $request, BhpRequest $bhpRequest): RedirectResponse
    {
        Gate::authorize('createTransaction', BhpTransaction::class);

        if ($bhpRequest->status !== 'Menunggu') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $catatan = trim((string) $request->input('catatan_admin', ''));

        DB::transaction(function () use ($bhpRequest, $catatan) {
            $item = BhpItem::where('id', $bhpRequest->bhp_item_id)->lockForUpdate()->firstOrFail();

            if ((int) $item->stok_saat_ini < (int) $bhpRequest->jumlah) {
                throw ValidationException::withMessages([
                    'stok' => "Stok {$item->nama_barang} tidak mencukupi (tersedia: {$item->stok_saat_ini} {$item->satuan}, diminta: {$bhpRequest->jumlah}).",
                ]);
            }

            BhpTransaction::create([
                'bhp_item_id' => $item->id,
                'user_id' => Auth::id(),
                'tipe' => 'keluar',
                'jumlah' => $bhpRequest->jumlah,
                'tanggal' => today()->toDateString(),
                'penerima' => "{$bhpRequest->nama_pemohon} ({$bhpRequest->jabatan_unit})",
                'keperluan' => "[{$bhpRequest->kode_permintaan}] {$bhpRequest->keperluan}",
            ]);

            $item->decrement('stok_saat_ini', (int) $bhpRequest->jumlah);

            $bhpRequest->update([
                'status' => 'Disetujui',
                'catatan_admin' => $catatan !== '' ? $catatan : 'Disetujui dan barang telah dikeluarkan.',
                'processed_by' => Auth::id(),
                'processed_at' => now(),
            ]);
        });

        return back()->with('success', "Permintaan {$bhpRequest->kode_permintaan} disetujui dan stok barang otomatis berkurang.");
    }

    public function reject(Request $request, BhpRequest $bhpRequest): RedirectResponse
    {
        Gate::authorize('createTransaction', BhpTransaction::class);

        if ($bhpRequest->status !== 'Menunggu') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $catatan = trim((string) $request->input('catatan_admin', ''));

        $bhpRequest->update([
            'status' => 'Ditolak',
            'catatan_admin' => $catatan !== '' ? $catatan : 'Permintaan ditolak oleh Tata Usaha.',
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        return back()->with('success', "Permintaan {$bhpRequest->kode_permintaan} telah ditolak.");
    }

    public function edit(BhpRequest $bhpRequest): View
    {
        Gate::authorize('delete', BhpTransaction::class);
        $items = BhpItem::orderBy('nama_barang')->get();

        return view('bhp.permintaan.edit', compact('bhpRequest', 'items'));
    }

    public function update(Request $request, BhpRequest $bhpRequest): RedirectResponse
    {
        Gate::authorize('delete', BhpTransaction::class);

        $validated = $request->validate([
            'nama_pemohon' => ['required', 'string', 'max:150'],
            'jabatan_unit' => ['required', 'string', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'bhp_item_id' => ['required', 'exists:bhp_items,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keperluan' => ['required', 'string', 'max:1000'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $bhpRequest->update($validated);

        return redirect()->route('bhp.permintaan.index')
            ->with('success', "Permintaan {$bhpRequest->kode_permintaan} berhasil diperbarui.");
    }

    public function destroy(BhpRequest $bhpRequest): RedirectResponse
    {
        Gate::authorize('delete', BhpTransaction::class);

        $kode = $bhpRequest->kode_permintaan;
        $bhpRequest->delete();

        return redirect()->route('bhp.permintaan.index')
            ->with('success', "Permintaan {$kode} berhasil dihapus.");
    }
}
