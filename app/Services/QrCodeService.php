<?php

namespace App\Services;

/**
 * Pure-PHP ISO/IEC 18004 QR Code (2D Barcode) SVG Generator (Byte mode, ECC Level M, Versions 1-6).
 * Berjalan 100% offline tanpa ketergantungan API eksternal atau pustaka pihak ketiga.
 */
class QrCodeService
{
    private const VERSION_SPEC = [
        1 => ['size' => 21, 'data' => 16, 'ec' => 10, 'blocks' => 1, 'align' => []],
        2 => ['size' => 25, 'data' => 28, 'ec' => 16, 'blocks' => 1, 'align' => [6, 18]],
        3 => ['size' => 29, 'data' => 44, 'ec' => 26, 'blocks' => 1, 'align' => [6, 22]],
        4 => ['size' => 33, 'data' => 64, 'ec' => 18, 'blocks' => 2, 'align' => [6, 26]],
        5 => ['size' => 37, 'data' => 86, 'ec' => 24, 'blocks' => 2, 'align' => [6, 30]],
        6 => ['size' => 41, 'data' => 108, 'ec' => 16, 'blocks' => 4, 'align' => [6, 34]],
    ];

    // Format info (ECC Level M = 00, mask 0..7) precomputed with BCH(15,5) + XOR 0x5412
    private const FORMAT_INFO = [
        0 => 0x5412 ^ 0x0000, // placeholder replaced below
    ];

    public static function svg(string $text, int $pxSize = 220, string $fg = '#0f172a', string $bg = '#ffffff'): string
    {
        $bytes = array_values(unpack('C*', $text) ?: []);
        $len = count($bytes);

        $version = 1;
        foreach (self::VERSION_SPEC as $v => $spec) {
            if ($len + 2 <= $spec['data']) {
                $version = $v;
                break;
            }
            $version = $v;
        }

        $spec = self::VERSION_SPEC[$version];
        $size = $spec['size'];

        // Encode Byte mode bit stream
        $bits = [];
        $pushBits = function (int $val, int $count) use (&$bits) {
            for ($i = $count - 1; $i >= 0; $i--) {
                $bits[] = ($val >> $i) & 1;
            }
        };

        $pushBits(0b0100, 4); // Byte mode
        $pushBits($len, 8);
        foreach ($bytes as $b) {
            $pushBits($b, 8);
        }

        $maxBits = $spec['data'] * 8;
        $termLen = min(4, $maxBits - count($bits));
        $pushBits(0, $termLen);
        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        $dataCodewords = [];
        for ($i = 0; $i < count($bits); $i += 8) {
            $byte = 0;
            for ($j = 0; $j < 8; $j++) {
                $byte = ($byte << 1) | $bits[$i + $j];
            }
            $dataCodewords[] = $byte;
        }

        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($dataCodewords) < $spec['data']) {
            $dataCodewords[] = $padBytes[$padIdx % 2];
            $padIdx++;
        }

        // Split into blocks & compute Reed-Solomon EC codewords
        $blocksCount = $spec['blocks'];
        $perBlock = intdiv($spec['data'], $blocksCount);
        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;
        for ($b = 0; $b < $blocksCount; $b++) {
            $block = array_slice($dataCodewords, $offset, $perBlock);
            $offset += $perBlock;
            $dataBlocks[] = $block;
            $ecBlocks[] = self::rsEncode($block, $spec['ec']);
        }

        // Interleave codewords
        $finalCodewords = [];
        for ($i = 0; $i < $perBlock; $i++) {
            for ($b = 0; $b < $blocksCount; $b++) {
                $finalCodewords[] = $dataBlocks[$b][$i];
            }
        }
        for ($i = 0; $i < $spec['ec']; $i++) {
            for ($b = 0; $b < $blocksCount; $b++) {
                $finalCodewords[] = $ecBlocks[$b][$i];
            }
        }

        $allBits = [];
        foreach ($finalCodewords as $cw) {
            for ($i = 7; $i >= 0; $i--) {
                $allBits[] = ($cw >> $i) & 1;
            }
        }
        // Remainder bits
        $remainder = $version >= 2 ? 7 : 0;
        for ($i = 0; $i < $remainder; $i++) {
            $allBits[] = 0;
        }

        // Build matrix
        $matrix = array_fill(0, $size, array_fill(0, $size, null));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        self::placeFinder($matrix, $reserved, 0, 0);
        self::placeFinder($matrix, $reserved, $size - 7, 0);
        self::placeFinder($matrix, $reserved, 0, $size - 7);

        // Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2 === 0) ? 1 : 0;
            $matrix[6][$i] = $val;
            $reserved[6][$i] = true;
            $matrix[$i][6] = $val;
            $reserved[$i][6] = true;
        }

        // Dark module
        $matrix[4 * $version + 9][8] = 1;
        $reserved[4 * $version + 9][8] = true;

        // Alignment patterns
        $align = $spec['align'];
        foreach ($align as $r) {
            foreach ($align as $c) {
                if ($reserved[$r][$c]) {
                    continue;
                }
                self::placeAlignment($matrix, $reserved, $r, $c);
            }
        }

        // Reserve format info areas
        for ($i = 0; $i < 9; $i++) {
            if ($i !== 6) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $reserved[8][$size - 1 - $i] = true;
            $reserved[$size - 1 - $i][8] = true;
        }

        // Place data bits in zig-zag
        $bitIdx = 0;
        $up = true;
        for ($col = $size - 1; $col > 0; $col -= 2) {
            if ($col === 6) {
                $col--;
            }
            for ($step = 0; $step < $size; $step++) {
                $row = $up ? ($size - 1 - $step) : $step;
                for ($dx = 0; $dx < 2; $dx++) {
                    $c = $col - $dx;
                    if (! $reserved[$row][$c]) {
                        $matrix[$row][$c] = $allBits[$bitIdx] ?? 0;
                        $bitIdx++;
                    }
                }
            }
            $up = ! $up;
        }

        // Mask pattern 0: (row + col) % 2 === 0 (or pick best mask 0..7)
        $bestMask = 0;
        $bestMatrix = null;
        $bestPenalty = PHP_INT_MAX;

        for ($mask = 0; $mask < 8; $mask++) {
            $cand = $matrix;
            for ($r = 0; $r < $size; $r++) {
                for ($c = 0; $c < $size; $c++) {
                    if (! $reserved[$r][$c] && self::maskCond($mask, $r, $c)) {
                        $cand[$r][$c] ^= 1;
                    }
                }
            }
            self::placeFormatInfo($cand, $size, $mask);
            $penalty = self::calcPenalty($cand, $size);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $cand;
            }
        }

        // Render SVG with 2-module quiet zone
        $quiet = 2;
        $total = $size + $quiet * 2;
        $paths = '';
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($bestMatrix[$r][$c] === 1) {
                    $x = $c + $quiet;
                    $y = $r + $quiet;
                    $paths .= "M{$x},{$y}h1v1h-1z";
                }
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $total . ' ' . $total . '" width="' . $pxSize . '" height="' . $pxSize . '" shape-rendering="crispEdges" role="img" aria-label="QR Code">'
            . '<rect width="100%" height="100%" fill="' . $bg . '"/>'
            . '<path d="' . $paths . '" fill="' . $fg . '"/>'
            . '</svg>';
    }

    private static function placeFinder(array &$matrix, array &$reserved, int $row, int $col): void
    {
        $size = count($matrix);
        for ($r = -1; $r <= 7; $r++) {
            for ($c = -1; $c <= 7; $c++) {
                $rr = $row + $r;
                $cc = $col + $c;
                if ($rr < 0 || $rr >= $size || $cc < 0 || $cc >= $size) {
                    continue;
                }
                $isDark = ($r >= 0 && $r <= 6 && $c >= 0 && $c <= 6) && (
                    $r === 0 || $r === 6 || $c === 0 || $c === 6 ||
                    ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4)
                );
                $matrix[$rr][$cc] = $isDark ? 1 : 0;
                $reserved[$rr][$cc] = true;
            }
        }
    }

    private static function placeAlignment(array &$matrix, array &$reserved, int $centerR, int $centerC): void
    {
        for ($r = -2; $r <= 2; $r++) {
            for ($c = -2; $c <= 2; $c++) {
                $isDark = abs($r) === 2 || abs($c) === 2 || ($r === 0 && $c === 0);
                $matrix[$centerR + $r][$centerC + $c] = $isDark ? 1 : 0;
                $reserved[$centerR + $r][$centerC + $c] = true;
            }
        }
    }

    private static function maskCond(int $mask, int $r, int $c): bool
    {
        return match ($mask) {
            0 => ($r + $c) % 2 === 0,
            1 => $r % 2 === 0,
            2 => $c % 3 === 0,
            3 => ($r + $c) % 3 === 0,
            4 => (intdiv($r, 2) + intdiv($c, 3)) % 2 === 0,
            5 => (($r * $c) % 2 + ($r * $c) % 3) === 0,
            6 => ((($r * $c) % 2) + (($r * $c) % 3)) % 2 === 0,
            7 => ((($r + $c) % 2) + (($r * $c) % 3)) % 2 === 0,
            default => false,
        };
    }

    private static function placeFormatInfo(array &$matrix, int $size, int $mask): void
    {
        // ECC Level M = 00
        $data = (0b00 << 3) | $mask;
        $rem = $data << 10;
        $gen = 0x537;
        for ($i = 14; $i >= 10; $i--) {
            if (($rem >> $i) & 1) {
                $rem ^= ($gen << ($i - 10));
            }
        }
        $format = (($data << 10) | $rem) ^ 0x5412;

        $bits = [];
        for ($i = 14; $i >= 0; $i--) {
            $bits[] = ($format >> $i) & 1;
        }

        // Top-left
        $coords1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];
        foreach ($coords1 as $idx => [$r, $c]) {
            $matrix[$r][$c] = $bits[$idx];
        }

        // Top-right & bottom-left
        for ($i = 0; $i < 7; $i++) {
            $matrix[$size - 1 - $i][8] = $bits[$i];
        }
        for ($i = 7; $i < 15; $i++) {
            $matrix[8][$size - 15 + $i] = $bits[$i];
        }
    }

    private static function calcPenalty(array $matrix, int $size): int
    {
        $penalty = 0;
        for ($r = 0; $r < $size; $r++) {
            $run = 1;
            for ($c = 1; $c < $size; $c++) {
                if ($matrix[$r][$c] === $matrix[$r][$c - 1]) {
                    $run++;
                    if ($run === 5) {
                        $penalty += 3;
                    } elseif ($run > 5) {
                        $penalty += 1;
                    }
                } else {
                    $run = 1;
                }
            }
        }
        for ($c = 0; $c < $size; $c++) {
            $run = 1;
            for ($r = 1; $r < $size; $r++) {
                if ($matrix[$r][$c] === $matrix[$r - 1][$c]) {
                    $run++;
                    if ($run === 5) {
                        $penalty += 3;
                    } elseif ($run > 5) {
                        $penalty += 1;
                    }
                } else {
                    $run = 1;
                }
            }
        }

        return $penalty;
    }

    private static function rsEncode(array $data, int $ecCount): array
    {
        [$exp, $log] = self::gfTables();

        // Generator polynomial
        $gen = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            $factor = $exp[$i];
            foreach ($gen as $j => $coef) {
                $next[$j] ^= $coef;
                if ($coef !== 0) {
                    $next[$j + 1] ^= $exp[($log[$coef] + $log[$factor]) % 255];
                }
            }
            $gen = $next;
        }

        $res = array_merge($data, array_fill(0, $ecCount, 0));
        for ($i = 0; $i < count($data); $i++) {
            $coef = $res[$i];
            if ($coef !== 0) {
                for ($j = 0; $j < count($gen); $j++) {
                    if ($gen[$j] !== 0) {
                        $res[$i + $j] ^= $exp[($log[$gen[$j]] + $log[$coef]) % 255];
                    }
                }
            }
        }

        return array_slice($res, count($data));
    }

    private static function gfTables(): array
    {
        $exp = array_fill(0, 512, 0);
        $log = array_fill(0, 256, 0);
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            $exp[$i] = $x;
            $log[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $exp[$i] = $exp[$i - 255];
        }

        return [$exp, $log];
    }
}

