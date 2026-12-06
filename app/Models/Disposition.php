<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Disposition extends Model
{
    use LogsActivity, SoftDeletes;

    public const STATUS = ['Belum Diproses', 'Diproses', 'Selesai'];

    protected $fillable = [
        'incoming_letter_id',
        'user_id',
        'tujuan_disposisi',
        'isi_instruksi',
        'batas_waktu',
        'status',
        'catatan_tindak_lanjut',
    ];

    protected function casts(): array
    {
        return [
            'batas_waktu' => 'date',
        ];
    }

    public function incomingLetter(): BelongsTo
    {
        return $this->belongsTo(IncomingLetter::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

