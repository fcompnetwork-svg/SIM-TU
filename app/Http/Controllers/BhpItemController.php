<?php

namespace App\Http\Controllers;

use App\Models\BhpItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BhpItemController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', BhpItem::class);

        $query = BhpItem::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%")
                    ->orWhere('lokasi_penyimpanan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->boolean('menipis')) {
            $query->whereColumn('stok_saat_ini', '<=', 'stok_minimum');
        }

        $items = $query->orderBy('kode_barang')->paginate(15)->withQueryString();
        $kategoriList = BhpItem::KATEGORI;

        return view('bhp.items.index', compact('items', 'kategoriList'));
    }

    public function create(): View
    {
        Gate::authorize('createTransaction', BhpItem::class);

        $kategoriList = BhpItem::KATEGORI;
        $satuanList = BhpItem::SATUAN;

        return view('bhp.items.form', compact('kategoriList', 'satuanList'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('createTransaction', BhpItem::class);

        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:30', 'unique:bhp_items,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(BhpItem::KATEGORI)],
            'satuan' => ['required', 'string', 'max:30'],
            'lokasi_penyimpanan' => ['nullable', 'string', 'max:255'],
            'stok_saat_ini' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ], [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah terdaftar.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
        ]);

        BhpItem::create($validated);

        return redirect()->route('bhp.items.index')
            ->with('success', 'Master barang BHP berhasil ditambahkan.');
    }

    public function edit(BhpItem $item): View
    {
        Gate::authorize('createTransaction', BhpItem::class);

        $kategoriList = BhpItem::KATEGORI;
        $satuanList = BhpItem::SATUAN;

        return view('bhp.items.form', compact('item', 'kategoriList', 'satuanList'));
    }

    public function update(Request $request, BhpItem $item): RedirectResponse
    {
        Gate::authorize('createTransaction', BhpItem::class);

        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:30', Rule::unique('bhp_items', 'kode_barang')->ignore($item->id)],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(BhpItem::KATEGORI)],
            'satuan' => ['required', 'string', 'max:30'],
            'lokasi_penyimpanan' => ['nullable', 'string', 'max:255'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ]);

        $item->update($validated);

        return redirect()->route('bhp.items.index')
            ->with('success', 'Data barang BHP berhasil diperbarui.');
    }

    public function destroy(BhpItem $item): RedirectResponse
    {
        Gate::authorize('delete', $item);

        if ($item->transactions()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $item->delete();

        return redirect()->route('bhp.items.index')
            ->with('success', 'Data barang BHP berhasil dihapus.');
    }

    public function kartuStok(BhpItem $item): View
    {
        Gate::authorize('view', $item);

        $transactions = $item->transactions()->with('user')->get();
        $opnames = $item->stockOpnames()->with(['user', 'validator'])->get();

        return view('bhp.items.kartu-stok', compact('item', 'transactions', 'opnames'));
    }
}

