<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GeneralLetter extends Model
{
    use LogsActivity, SoftDeletes;

    public const JENIS = [
        'Surat Keterangan',
        'Surat Edaran',
        'Surat Pengantar',
        'Surat Tugas',
        'Lainnya',
    ];

    protected $fillable = [
        'nomor_surat',
        'jenis_surat',
        'classification_id',
        'tanggal_surat',
        'pihak_terkait',
        'perihal',
        'isi_surat',
        'file_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
        ];
    }

    public function classification(): BelongsTo
    {
        return $this->belongsTo(LetterClassification::class, 'classification_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function activityDescription(string $action): string
    {
        return match ($action) {
            'created' => "Membuat {$this->jenis_surat}: {$this->nomor_surat}",
            'updated' => "Memperbarui {$this->jenis_surat}: {$this->nomor_surat}",
            'deleted' => "Menghapus {$this->jenis_surat}: {$this->nomor_surat}",
            default => ucfirst($action) . " {$this->jenis_surat}: {$this->nomor_surat}",
        };
    }
}

