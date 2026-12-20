<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OutgoingLetter extends Model
{
    use LogsActivity, SoftDeletes;

    public const SIFAT = ['Biasa', 'Penting', 'Terbatas', 'Rahasia', 'Segera'];

    protected $fillable = [
        'nomor_surat',
        'classification_id',
        'tanggal_surat',
        'sifat',
        'lampiran',
        'tujuan',
        'tempat_tujuan',
        'perihal',
        'ringkasan',
        'isi_surat',
        'penandatangan_jabatan',
        'penandatangan_nama',
        'penandatangan_pangkat',
        'penandatangan_nip',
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
}
