<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Base64ImageService
{
    private const ALLOWED_MIME_EXT = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
    ];

    /**
     * Validasi dan simpan gambar base64 ke disk private dengan nama UUID.
     *
     * @throws ValidationException
     */
    public function store(string $base64, string $folder, int $maxBytes, string $field): string
    {
        if (! preg_match('/^data:(image\/(?:png|jpeg));base64,/', $base64, $matches)) {
            throw ValidationException::withMessages([
                $field => 'Format gambar tidak valid. Hanya PNG atau JPEG yang diizinkan.',
            ]);
        }

        $declaredMime = $matches[1];
        $encodedData = substr($base64, strlen($matches[0]));
        $decoded = base64_decode($encodedData, true);

        if ($decoded === false || $decoded === '') {
            throw ValidationException::withMessages([
                $field => 'Data gambar base64 tidak dapat didekode.',
            ]);
        }

        if (strlen($decoded) > $maxBytes) {
            $maxKb = (int) ceil($maxBytes / 1024);
            throw ValidationException::withMessages([
                $field => "Ukuran gambar melebihi batas maksimal ({$maxKb} KB).",
            ]);
        }

        $imageInfo = @getimagesizefromstring($decoded);
        if ($imageInfo === false || empty($imageInfo['mime'])) {
            throw ValidationException::withMessages([
                $field => 'Berkas yang dikirim bukan gambar yang valid.',
            ]);
        }

        $actualMime = $imageInfo['mime'];
        if (! isset(self::ALLOWED_MIME_EXT[$actualMime]) || $actualMime !== $declaredMime) {
            throw ValidationException::withMessages([
                $field => 'Tipe MIME gambar tidak sesuai atau tidak didukung.',
            ]);
        }

        $ext = self::ALLOWED_MIME_EXT[$actualMime];
        $path = trim($folder, '/') . '/' . Str::uuid()->toString() . '.' . $ext;

        Storage::disk('private')->put($path, $decoded);

        return $path;
    }
}

