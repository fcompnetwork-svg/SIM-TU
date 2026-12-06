<?php

namespace App\Http\Controllers;

use App\Services\ScannerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ScannerController extends Controller
{
    public function __construct(private readonly ScannerService $scanner)
    {
    }

    public function detect(Request $request): JsonResponse
    {
        $devices = $this->scanner->detectScanners($request->boolean('refresh'));

        return response()->json([
            'success' => true,
            'count' => count($devices),
            'devices' => $devices,
        ]);
    }

    public function scan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_id' => ['required', 'string', 'max:255'],
            'dpi' => ['required', 'integer', 'in:150,200,300'],
            'mode' => ['required', 'string', 'in:Color,Gray'],
        ]);

        try {
            $filename = $this->scanner->scanToTemp(
                $validated['device_id'],
                (int) $validated['dpi'],
                $validated['mode']
            );

            return response()->json([
                'success' => true,
                'filename' => $filename,
                'preview_url' => route('scanner.preview', $filename),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function previewTemp(string $filename): BinaryFileResponse
    {
        if (! preg_match('/^[0-9a-f\-]{36}\.png$/i', $filename)) {
            abort(404);
        }

        $relativePath = 'temp-scans/' . $filename;
        if (! Storage::disk('private')->exists($relativePath)) {
            abort(404);
        }

        return response()->file(Storage::disk('private')->path($relativePath), [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}

