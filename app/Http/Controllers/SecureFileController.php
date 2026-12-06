<?php

namespace App\Http\Controllers;

use App\Models\BhpTransaction;
use App\Models\GeneralLetter;
use App\Models\Guest;
use App\Models\IncomingLetter;
use App\Models\OfficialTravel;
use App\Models\OutgoingLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SecureFileController extends Controller
{
    public function suratMasuk(Request $request, IncomingLetter $incomingLetter): BinaryFileResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu')) {
            abort(403, 'Anda tidak memiliki hak akses ke berkas surat ini.');
        }

        if ($incomingLetter->sifat === 'Rahasia' && ! $user->hasRole('kepala_sekolah', 'admin_tu')) {
            abort(403, 'Surat bersifat Rahasia hanya dapat diakses oleh Kepala Sekolah dan Admin TU.');
        }

        return $this->servePrivateFile($incomingLetter->file_path, $request->boolean('download'));
    }

    public function suratKeluar(Request $request, OutgoingLetter $outgoingLetter): BinaryFileResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu')) {
            abort(403, 'Anda tidak memiliki hak akses ke berkas surat ini.');
        }

        return $this->servePrivateFile($outgoingLetter->file_path, $request->boolean('download'));
    }

    public function sppd(Request $request, OfficialTravel $officialTravel): BinaryFileResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu')) {
            abort(403, 'Anda tidak memiliki hak akses ke lampiran SPPD ini.');
        }

        return $this->servePrivateFile($officialTravel->file_laporan_path, $request->boolean('download'));
    }

    public function suratUmum(Request $request, GeneralLetter $generalLetter): BinaryFileResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu')) {
            abort(403, 'Anda tidak memiliki hak akses ke berkas surat umum ini.');
        }

        return $this->servePrivateFile($generalLetter->file_path, $request->boolean('download'));
    }

    public function bukuTamu(Request $request, Guest $guest, string $type): BinaryFileResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu', 'piket')) {
            abort(403, 'Anda tidak memiliki hak akses ke berkas buku tamu.');
        }

        $path = match ($type) {
            'foto' => $guest->foto_path,
            'ttd' => $guest->ttd_path,
            default => abort(404),
        };

        return $this->servePrivateFile($path, $request->boolean('download'));
    }

    public function bhpNota(Request $request, BhpTransaction $transaction): BinaryFileResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu')) {
            abort(403, 'Anda tidak memiliki hak akses ke nota BHP.');
        }

        return $this->servePrivateFile($transaction->foto_nota, $request->boolean('download'));
    }

    private function servePrivateFile(?string $relativePath, bool $download = false): BinaryFileResponse
    {
        if (empty($relativePath) || str_contains($relativePath, '..') || str_contains($relativePath, "\0")) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        $disk = Storage::disk('private');
        if (! $disk->exists($relativePath)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        $baseDir = realpath($disk->path(''));
        $fullPath = realpath($disk->path($relativePath));

        if ($baseDir === false || $fullPath === false || ! str_starts_with($fullPath, $baseDir . DIRECTORY_SEPARATOR)) {
            abort(403, 'Akses berkas ditolak.');
        }

        $disposition = $download ? 'attachment' : 'inline';

        return response()->file($fullPath, [
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => $disposition . '; filename="' . basename($fullPath) . '"',
        ]);
    }
}

