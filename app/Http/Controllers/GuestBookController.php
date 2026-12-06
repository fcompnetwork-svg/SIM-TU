<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuestRequest;
use App\Models\Guest;
use App\Services\Base64ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestBookController extends Controller
{
    public function __construct(private readonly Base64ImageService $imageService)
    {
    }

    public function kiosk(): View
    {
        $pin = config('app.kiosk_pin');
        if (! empty($pin) && ! session('kiosk_unlocked')) {
            return view('buku-tamu.unlock');
        }

        $kategoriList = Guest::KATEGORI;

        return view('buku-tamu.kiosk', compact('kategoriList'));
    }

    public function unlockKiosk(Request $request): RedirectResponse
    {
        $request->validate([
            'pin' => ['required', 'string'],
        ], [
            'pin.required' => 'PIN Kios wajib diisi.',
        ]);

        $expectedPin = (string) config('app.kiosk_pin');
        if (empty($expectedPin) || hash_equals($expectedPin, (string) $request->input('pin'))) {
            session(['kiosk_unlocked' => true]);

            return redirect()->route('buku-tamu.kiosk');
        }

        return back()->withErrors([
            'pin' => 'PIN Kios tidak sesuai.',
        ]);
    }

    public function storeKiosk(StoreGuestRequest $request): RedirectResponse
    {
        $pin = config('app.kiosk_pin');
        if (! empty($pin) && ! session('kiosk_unlocked')) {
            abort(403, 'Akses kios terkunci. Masukkan PIN Kios terlebih dahulu.');
        }

        $fotoPath = $request->filled('foto_base64')
            ? $this->imageService->store($request->input('foto_base64'), 'buku-tamu/foto', 2 * 1024 * 1024, 'foto_base64')
            : null;

        $ttdPath = $this->imageService->store(
            $request->input('ttd_base64'),
            'buku-tamu/ttd',
            500 * 1024,
            'ttd_base64'
        );

        Guest::create([
            'nama_lengkap' => $request->nama_lengkap,
            'kategori' => $request->kategori,
            'instansi_alamat' => $request->instansi_alamat,
            'no_hp' => $request->no_hp,
            'pihak_dituju' => $request->pihak_dituju,
            'keperluan' => $request->keperluan,
            'foto_path' => $fotoPath,
            'ttd_path' => $ttdPath,
            'check_in' => now(),
        ]);

        return redirect()->route('buku-tamu.kiosk')
            ->with('success', 'Terima kasih! Data kunjungan Anda telah berhasil dicatat.');
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Guest::class);

        $guests = $this->filteredQuery($request)
            ->orderByDesc('check_in')
            ->paginate(15)
            ->withQueryString();

        $kategoriList = Guest::KATEGORI;

        return view('buku-tamu.index', compact('guests', 'kategoriList'));
    }

    public function checkout(Guest $guest): RedirectResponse
    {
        Gate::authorize('checkout', $guest);

        if ($guest->check_out) {
            return back()->with('info', 'Tamu ini sudah melakukan check-out sebelumnya.');
        }

        $guest->update([
            'check_out' => now(),
            'checked_out_by' => Auth::id(),
        ]);

        return back()->with('success', "Check-out tamu {$guest->nama_lengkap} berhasil dicatat.");
    }

    public function cetak(Request $request): View
    {
        Gate::authorize('viewAny', Guest::class);

        $guests = $this->filteredQuery($request)->orderByDesc('check_in')->get();

        return view('buku-tamu.cetak', compact('guests'));
    }

    public function qrCetak(): View
    {
        Gate::authorize('viewAny', Guest::class);

        $kioskUrl = route('buku-tamu.kiosk');
        $qrSvg = \App\Services\QrCodeService::svg($kioskUrl, 280);

        return view('buku-tamu.qr-cetak', compact('kioskUrl', 'qrSvg'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        Gate::authorize('viewAny', Guest::class);

        $guests = $this->filteredQuery($request)->orderByDesc('check_in')->get();
        $filename = 'rekap-buku-tamu-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($guests) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, [
                'No',
                'Nama Lengkap',
                'Kategori',
                'Instansi/Alamat',
                'No. HP',
                'Pihak Dituju',
                'Keperluan',
                'Waktu Check-In',
                'Waktu Check-Out',
            ]);

            $sanitizeCsv = static function (?string $value): string {
                $val = (string) $value;
                if ($val !== '' && in_array($val[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                    return "'" . $val;
                }

                return $val;
            };

            foreach ($guests as $index => $guest) {
                fputcsv($handle, [
                    $index + 1,
                    $sanitizeCsv($guest->nama_lengkap),
                    $sanitizeCsv($guest->kategori),
                    $sanitizeCsv($guest->instansi_alamat),
                    $sanitizeCsv($guest->no_hp),
                    $sanitizeCsv($guest->pihak_dituju),
                    $sanitizeCsv($guest->keperluan),
                    $guest->check_in->format('d/m/Y H:i'),
                    $guest->check_out ? $guest->check_out->format('d/m/Y H:i') : 'Belum Check-Out',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function edit(Guest $guest): View
    {
        Gate::authorize('update', $guest);

        $kategoriList = Guest::KATEGORI;

        return view('buku-tamu.edit', compact('guest', 'kategoriList'));
    }

    public function update(Request $request, Guest $guest): RedirectResponse
    {
        Gate::authorize('update', $guest);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'in:' . implode(',', Guest::KATEGORI)],
            'instansi_alamat' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:16'],
            'pihak_dituju' => ['required', 'string', 'max:150'],
            'keperluan' => ['required', 'string', 'max:500'],
        ]);

        $guest->update($validated);

        return redirect()->route('kunjungan.index')
            ->with('success', "Data kunjungan {$guest->nama_lengkap} berhasil diperbarui.");
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        Gate::authorize('delete', $guest);

        $guest->delete();

        return back()->with('success', 'Data kunjungan tamu berhasil dihapus.');
    }

    private function filteredQuery(Request $request)
    {
        $query = Guest::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('instansi_alamat', 'like', "%{$search}%")
                    ->orWhere('pihak_dituju', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('check_in', $request->tanggal);
        }

        return $query;
    }
}

