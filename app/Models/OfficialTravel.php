<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficialTravel extends Model
{
    use LogsActivity, SoftDeletes;

    protected $table = 'official_travels';

    public const STATUS = ['Draft', 'Disetujui', 'Selesai'];
    public const SUMBER_DANA = ['BOS Reguler', 'APBD', 'Swadaya', 'Lainnya'];

    protected $fillable = [
        'nomor_sppd',
        'nomor_surat_tugas',
        'dasar_surat',
        'pegawai_nama',
        'pegawai_nip',
        'pangkat_gol',
        'jabatan',
        'maksud_perjalanan',
        'tempat_berangkat',
        'tempat_tujuan',
        'tanggal_berangkat',
        'tanggal_kembali',
        'waktu_tugas',
        'lama_hari',
        'alat_angkut',
        'sumber_dana',
        'estimasi_biaya',
        'status',
        'approved_by',
        'approved_at',
        'file_laporan_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'tanggal_kembali' => 'date',
            'approved_at' => 'datetime',
            'estimasi_biaya' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public static function generateNomorSppd(): string
    {
        $year = now()->format('Y');
        $prefix = "SPPD/{$year}/";
        $last = static::withTrashed()
            ->where('nomor_sppd', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('nomor_sppd');

        $nextNumber = 1;
        if ($last) {
            $parts = explode('/', $last);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function activityDescription(string $action): string
    {
        return match ($action) {
            'created' => "Membuat SPPD {$this->nomor_sppd} untuk {$this->pegawai_nama}",
            'updated' => "Memperbarui SPPD {$this->nomor_sppd} ({$this->status})",
            'deleted' => "Menghapus SPPD {$this->nomor_sppd}",
            default => ucfirst($action) . " SPPD {$this->nomor_sppd}",
        };
    }
}
