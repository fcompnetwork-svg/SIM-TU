<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class ScannerService
{
    /**
     * Deteksi perangkat scanner yang aktif di komputer/jaringan via SANE (scanimage -L).
     */
    public function detectScanners(bool $forceRefresh = false): array
    {
        if (! $forceRefresh && Cache::has('detected_scanners')) {
            return Cache::get('detected_scanners', []);
        }

        $scanners = [];

        if (! file_exists('/usr/bin/scanimage')) {
            return $scanners;
        }

        try {
            $process = new Process(['/usr/bin/scanimage', '-L'], null, null, null, 35);
            $process->run();

            $rawText = $process->getOutput() . "\n" . $process->getErrorOutput();
        } catch (\Throwable $e) {
            return $scanners;
        }

        if (preg_match_all("/device\s+[`'\"]([^`'\"]+)['`\"]\s+is\s+a\s+([^\r\n]+)/i", $rawText, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $deviceId = trim($m[1]);
                $deviceDesc = trim($m[2]);

                $type = 'Scanner Komputer (SANE)';
                if (stripos($deviceId, 'airscan:w') !== false) {
                    $type = 'Network Scanner (WSD)';
                } elseif (stripos($deviceId, 'airscan:e') !== false || stripos($deviceId, 'escl:') !== false) {
                    $type = 'WiFi / Network Scanner (eSCL)';
                } elseif (stripos($deviceId, 'usb') !== false || stripos($deviceId, 'libusb') !== false) {
                    $type = 'USB Scanner';
                }

                $scanners[] = [
                    'id' => $deviceId,
                    'name' => $deviceDesc,
                    'type' => $type,
                ];
            }
        }

        if (! empty($scanners)) {
            Cache::put('detected_scanners', $scanners, now()->addMinutes(5));
        }

        return $scanners;
    }

    /**
     * Jalankan pemindaian dari perangkat scanner yang dipilih dan simpan ke private/temp-scans/.
     */
    public function scanToTemp(string $deviceId, int $dpi = 200, string $mode = 'Color'): string
    {
        if (! file_exists('/usr/bin/scanimage')) {
            throw new \RuntimeException('Perangkat lunak scanner (SANE scanimage) tidak tersedia di server.');
        }

        // Validasi device_id harus berasal dari daftar perangkat yang benar-benar terdeteksi (anti command injection)
        $detected = $this->detectScanners();
        $validIds = array_column($detected, 'id');
        if (! in_array($deviceId, $validIds, true)) {
            throw new \RuntimeException('Perangkat scanner tidak ditemukan atau tidak aktif.');
        }

        $dpi = in_array($dpi, [150, 200, 300], true) ? $dpi : 200;
        $mode = in_array($mode, ['Color', 'Gray'], true) ? $mode : 'Color';

        $filename = Str::uuid()->toString() . '.png';
        $relativePath = 'temp-scans/' . $filename;
        Storage::disk('private')->makeDirectory('temp-scans');
        $outputPath = Storage::disk('private')->path($relativePath);

        $process = new Process([
            '/usr/bin/scanimage',
            '-d', $deviceId,
            '--resolution', (string) $dpi,
            '--mode', $mode,
            '--format=png',
            '-o', $outputPath,
        ], null, null, null, 60);

        $process->run();

        if (! $process->isSuccessful() || ! file_exists($outputPath) || filesize($outputPath) === 0) {
            if (file_exists($outputPath)) {
                @unlink($outputPath);
            }
            $err = trim($process->getErrorOutput() ?: $process->getOutput());
            throw new \RuntimeException('Gagal memindai dari scanner: ' . ($err ?: 'Pastikan kertas terpasang dan scanner siap.'));
        }

        return $filename;
    }

    /**
     * Pindahkan berkas sementara hasil pindaian scanner ke folder tujuan di disk private.
     */
    public function moveTempScanTo(?string $tempFilename, string $targetFolder): ?string
    {
        if (empty($tempFilename) || ! preg_match('/^[0-9a-f\-]{36}\.png$/i', $tempFilename)) {
            return null;
        }

        $sourcePath = 'temp-scans/' . $tempFilename;
        if (! Storage::disk('private')->exists($sourcePath)) {
            return null;
        }

        $destPath = trim($targetFolder, '/') . '/' . Str::uuid()->toString() . '.png';
        Storage::disk('private')->move($sourcePath, $destPath);

        return $destPath;
    }
}
