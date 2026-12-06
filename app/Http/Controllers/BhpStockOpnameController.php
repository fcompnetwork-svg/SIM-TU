<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BhpItem;
use App\Models\BhpStockOpname;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BhpStockOpnameController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', BhpStockOpname::class);

        $opnames = BhpStockOpname::with(['item', 'user', 'validator'])
            ->orderByDesc('tanggal_opname')
            ->orderByDesc('id')
            ->paginate(15);

        return view('bhp.stock-opname.index', compact('opnames'));
    }

    public function create(): View
    {
        Gate::authorize('createTransaction', BhpStockOpname::class);

        $items = BhpItem::orderBy('nama_barang')->get();

        return view('bhp.stock-opname.create', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('createTransaction', BhpStockOpname::class);

        $validated = $request->validate([
            'bhp_item_id' => ['required', 'exists:bhp_items,id'],
            'tanggal_opname' => ['required', 'date'],
            'stok_fisik' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'bhp_item_id.required' => 'Pilih barang terlebih dahulu.',
            'tanggal_opname.required' => 'Tanggal stock opname wajib diisi.',
            'stok_fisik.required' => 'Jumlah stok fisik wajib diisi.',
        ]);

        $item = BhpItem::findOrFail($validated['bhp_item_id']);
        $selisih = (int) $validated['stok_fisik'] - $item->stok_saat_ini;

        BhpStockOpname::create([
            'bhp_item_id' => $item->id,
            'user_id' => Auth::id(),
            'tanggal_opname' => $validated['tanggal_opname'],
            'stok_sistem' => $item->stok_saat_ini,
            'stok_fisik' => $validated['stok_fisik'],
            'selisih' => $selisih,
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'Draft',
        ]);

        return redirect()->route('bhp.stock-opname.index')
            ->with('success', 'Data stock opname berhasil disimpan (menunggu validasi Kepala TU).');
    }

    public function validateOpname(BhpStockOpname $stockOpname): RedirectResponse
    {
        Gate::authorize('stockOpname', BhpStockOpname::class);

        if ($stockOpname->status === 'Divalidasi') {
            return back()->with('info', 'Stock opname ini sudah divalidasi sebelumnya.');
        }

        DB::transaction(function () use ($stockOpname) {
            $item = BhpItem::where('id', $stockOpname->bhp_item_id)->lockForUpdate()->firstOrFail();
            $oldStok = $item->stok_saat_ini;

            $item->update([
                'stok_saat_ini' => $stockOpname->stok_fisik,
            ]);

            $stockOpname->update([
                'status' => 'Divalidasi',
                'validated_by' => Auth::id(),
                'validated_at' => now(),
            ]);

            ActivityLog::record(
                'stock_opname',
                $stockOpname,
                "Validasi stock opname {$item->nama_barang}: sistem {$oldStok} -> fisik {$stockOpname->stok_fisik} {$item->satuan}",
                ['stok_saat_ini' => $oldStok],
                ['stok_saat_ini' => $stockOpname->stok_fisik]
            );
        });

        return back()->with('success', 'Stock opname berhasil divalidasi dan saldo stok barang telah disesuaikan.');
    }

    public function edit(BhpStockOpname $stockOpname): View
    {
        Gate::authorize('delete', $stockOpname);

        return view('bhp.stock-opname.edit', compact('stockOpname'));
    }

    public function update(Request $request, BhpStockOpname $stockOpname): RedirectResponse
    {
        Gate::authorize('delete', $stockOpname);

        $validated = $request->validate([
            'tanggal_opname' => ['required', 'date'],
            'stok_fisik' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $stockOpname->update([
            'tanggal_opname' => $validated['tanggal_opname'],
            'stok_fisik' => (int) $validated['stok_fisik'],
            'selisih' => (int) $validated['stok_fisik'] - (int) $stockOpname->stok_sistem,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('bhp.stock-opname.index')->with('success', 'Data stock opname berhasil diperbarui.');
    }

    public function destroy(BhpStockOpname $stockOpname): RedirectResponse
    {
        Gate::authorize('delete', $stockOpname);

        $stockOpname->delete();

        return redirect()->route('bhp.stock-opname.index')->with('success', 'Data stock opname berhasil dihapus.');
    }
}

