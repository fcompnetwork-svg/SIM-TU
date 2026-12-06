<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBhpKeluarRequest;
use App\Http\Requests\StoreBhpMasukRequest;
use App\Models\BhpItem;
use App\Models\BhpTransaction;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BhpTransactionController extends Controller
{
    public function indexMasuk(Request $request): View
    {
        Gate::authorize('viewAny', BhpTransaction::class);

        $query = BhpTransaction::with(['item', 'user'])->where('tipe', 'masuk');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('pemasok', 'like', "%{$search}%")
                    ->orWhereHas('item', fn ($iq) => $iq->where('nama_barang', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('sumber_dana')) {
            $query->where('sumber_dana', $request->sumber_dana);
        }

        $transactions = $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(15)->withQueryString();
        $sumberDanaList = BhpTransaction::SUMBER_DANA;

        return view('bhp.masuk.index', compact('transactions', 'sumberDanaList'));
    }

    public function createMasuk(): View
    {
        Gate::authorize('createTransaction', BhpTransaction::class);

        $items = BhpItem::orderBy('nama_barang')->get();
        $sumberDanaList = BhpTransaction::SUMBER_DANA;

        return view('bhp.masuk.create', compact('items', 'sumberDanaList'));
    }

    public function storeMasuk(StoreBhpMasukRequest $request): RedirectResponse
    {
        Gate::authorize('createTransaction', BhpTransaction::class);

        $data = $request->validated();
        $fotoNotaPath = null;

        if ($request->hasFile('foto_nota')) {
            $file = $request->file('foto_nota');
            $filename = Str::uuid()->toString() . '.' . $file->extension();
            $fotoNotaPath = $file->storeAs('bhp/nota', $filename, 'private');
        }

        try {
            DB::transaction(function () use ($data, $fotoNotaPath) {
                $item = BhpItem::where('id', $data['bhp_item_id'])->lockForUpdate()->firstOrFail();
                $totalHarga = (float) $data['jumlah'] * (float) $data['harga_satuan'];

                BhpTransaction::create([
                    'bhp_item_id' => $item->id,
                    'user_id' => Auth::id(),
                    'tipe' => 'masuk',
                    'jumlah' => $data['jumlah'],
                    'tanggal' => $data['tanggal'],
                    'pemasok' => $data['pemasok'],
                    'sumber_dana' => $data['sumber_dana'],
                    'harga_satuan' => $data['harga_satuan'],
                    'total_harga' => $totalHarga,
                    'foto_nota' => $fotoNotaPath,
                ]);

                $item->increment('stok_saat_ini', (int) $data['jumlah']);
            });
        } catch (\Throwable $e) {
            if ($fotoNotaPath) {
                Storage::disk('private')->delete($fotoNotaPath);
            }
            throw $e;
        }

        return redirect()->route('bhp.masuk.index')
            ->with('success', 'Transaksi barang masuk berhasil dicatat dan stok diperbarui.');
    }

    public function indexKeluar(Request $request): View
    {
        Gate::authorize('viewAny', BhpTransaction::class);

        $query = BhpTransaction::with(['item', 'user'])->where('tipe', 'keluar');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('penerima', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%")
                    ->orWhereHas('item', fn ($iq) => $iq->where('nama_barang', 'like', "%{$search}%"));
            });
        }

        $transactions = $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('bhp.keluar.index', compact('transactions'));
    }

    public function createKeluar(): View
    {
        Gate::authorize('createTransaction', BhpTransaction::class);

        $items = BhpItem::where('stok_saat_ini', '>', 0)->orderBy('nama_barang')->get();
        $employees = Employee::orderBy('nama_lengkap')->get();

        return view('bhp.keluar.create', compact('items', 'employees'));
    }

    public function storeKeluar(StoreBhpKeluarRequest $request): RedirectResponse
    {
        Gate::authorize('createTransaction', BhpTransaction::class);

        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $lockedItem = BhpItem::where('id', $data['bhp_item_id'])->lockForUpdate()->firstOrFail();

            if ((int) $data['jumlah'] > $lockedItem->stok_saat_ini) {
                throw ValidationException::withMessages([
                    'jumlah' => "Jumlah keluar ({$data['jumlah']} {$lockedItem->satuan}) melebihi stok tersedia ({$lockedItem->stok_saat_ini} {$lockedItem->satuan}).",
                ]);
            }

            BhpTransaction::create([
                'bhp_item_id' => $lockedItem->id,
                'user_id' => Auth::id(),
                'tipe' => 'keluar',
                'jumlah' => $data['jumlah'],
                'tanggal' => $data['tanggal'],
                'penerima' => $data['penerima'],
                'keperluan' => $data['keperluan'],
            ]);

            $lockedItem->decrement('stok_saat_ini', (int) $data['jumlah']);
        });

        return redirect()->route('bhp.keluar.index')
            ->with('success', 'Transaksi barang keluar berhasil dicatat dan stok diperbarui.');
    }

    public function editMasuk(BhpTransaction $transaction): View
    {
        Gate::authorize('delete', $transaction);
        abort_unless($transaction->tipe === 'masuk', 404);

        $sumberDanaList = BhpTransaction::SUMBER_DANA;

        return view('bhp.masuk.edit', compact('transaction', 'sumberDanaList'));
    }

    public function updateMasuk(Request $request, BhpTransaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);
        abort_unless($transaction->tipe === 'masuk', 404);

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'pemasok' => ['required', 'string', 'max:150'],
            'sumber_dana' => ['required', 'in:' . implode(',', BhpTransaction::SUMBER_DANA)],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($transaction, $data) {
            $item = BhpItem::where('id', $transaction->bhp_item_id)->lockForUpdate()->firstOrFail();
            $diff = (int) $data['jumlah'] - (int) $transaction->jumlah;

            if ($diff < 0 && $item->stok_saat_ini < abs($diff)) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok saat ini ({$item->stok_saat_ini}) tidak cukup untuk mengurangi jumlah masuk.",
                ]);
            }

            if ($diff !== 0) {
                $item->stok_saat_ini += $diff;
                $item->save();
            }

            $transaction->update([
                'jumlah' => $data['jumlah'],
                'tanggal' => $data['tanggal'],
                'pemasok' => $data['pemasok'],
                'sumber_dana' => $data['sumber_dana'],
                'harga_satuan' => $data['harga_satuan'],
                'total_harga' => (float) $data['jumlah'] * (float) $data['harga_satuan'],
            ]);
        });

        return redirect()->route('bhp.masuk.index')->with('success', 'Transaksi barang masuk berhasil diperbarui.');
    }

    public function destroyMasuk(BhpTransaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);
        abort_unless($transaction->tipe === 'masuk', 404);

        DB::transaction(function () use ($transaction) {
            $item = BhpItem::where('id', $transaction->bhp_item_id)->lockForUpdate()->firstOrFail();

            if ($item->stok_saat_ini < $transaction->jumlah) {
                throw ValidationException::withMessages([
                    'stok' => "Tidak dapat menghapus transaksi ini karena stok tersisa ({$item->stok_saat_ini}) lebih kecil dari jumlah masuk ({$transaction->jumlah}).",
                ]);
            }

            $item->decrement('stok_saat_ini', (int) $transaction->jumlah);
            if ($transaction->foto_nota) {
                Storage::disk('private')->delete($transaction->foto_nota);
            }
            $transaction->delete();
        });

        return redirect()->route('bhp.masuk.index')->with('success', 'Transaksi barang masuk berhasil dihapus dan stok disesuaikan.');
    }

    public function editKeluar(BhpTransaction $transaction): View
    {
        Gate::authorize('delete', $transaction);
        abort_unless($transaction->tipe === 'keluar', 404);

        return view('bhp.keluar.edit', compact('transaction'));
    }

    public function updateKeluar(Request $request, BhpTransaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);
        abort_unless($transaction->tipe === 'keluar', 404);

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'penerima' => ['required', 'string', 'max:150'],
            'keperluan' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($transaction, $data) {
            $item = BhpItem::where('id', $transaction->bhp_item_id)->lockForUpdate()->firstOrFail();
            $diff = (int) $data['jumlah'] - (int) $transaction->jumlah;

            if ($diff > 0 && $item->stok_saat_ini < $diff) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok saat ini ({$item->stok_saat_ini}) tidak cukup untuk menambah jumlah keluar.",
                ]);
            }

            if ($diff !== 0) {
                $item->stok_saat_ini -= $diff;
                $item->save();
            }

            $transaction->update($data);
        });

        return redirect()->route('bhp.keluar.index')->with('success', 'Transaksi barang keluar berhasil diperbarui.');
    }

    public function destroyKeluar(BhpTransaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);
        abort_unless($transaction->tipe === 'keluar', 404);

        DB::transaction(function () use ($transaction) {
            $item = BhpItem::where('id', $transaction->bhp_item_id)->lockForUpdate()->firstOrFail();
            $item->increment('stok_saat_ini', (int) $transaction->jumlah);
            $transaction->delete();
        });

        return redirect()->route('bhp.keluar.index')->with('success', 'Transaksi barang keluar berhasil dihapus dan stok dikembalikan.');
    }
}

