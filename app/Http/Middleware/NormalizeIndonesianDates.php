<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NormalizeIndonesianDates
{
    /**
     * Date input keys accepted in Indonesian dd/mm/yyyy format.
     *
     * @var list<string>
     */
    private const DATE_KEYS = [
        'tanggal',
        'tanggal_surat',
        'tanggal_diterima',
        'tanggal_berangkat',
        'tanggal_kembali',
        'tanggal_lahir',
        'tanggal_opname',
        'batas_waktu',
        'tanggal_dari',
        'tanggal_sampai',
        'dari',
        'sampai',
    ];

    /**
     * Normalize Indonesian dd/mm/yyyy date inputs to Y-m-d before validation and querying.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $updates = [];

        foreach (self::DATE_KEYS as $key) {
            if (! $request->has($key)) {
                continue;
            }

            $value = $request->input($key);
            if (! is_string($value)) {
                continue;
            }

            $trimmed = trim($value);
            if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $trimmed, $matches) !== 1) {
                continue;
            }

            $day = (int) $matches[1];
            $month = (int) $matches[2];
            $year = (int) $matches[3];

            if (checkdate($month, $day, $year)) {
                $updates[$key] = sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        if ($updates !== []) {
            $request->merge($updates);
        }

        return $next($request);
    }
}
