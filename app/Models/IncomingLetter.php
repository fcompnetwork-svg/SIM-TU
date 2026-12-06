<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class IncomingLetter extends Model
{
    use LogsActivity, SoftDeletes;

    public const SIFAT = ['Biasa', 'Penting', 'Rahasia'];

    protected $fillable = [
        'nomor_agenda',
        'nomor_surat',
        'tanggal_surat',
        'tanggal_diterima',
        'pengirim',
        'perihal',
        'classification_id',
        'sifat',
        'file_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_diterima' => 'date',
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

    public function dispositions(): HasMany
    {
        return $this->hasMany(Disposition::class)->latest();
    }

    public static function generateNomorAgenda(): string
    {
        $year = now()->format('Y');
        $prefix = "SM/{$year}/";
        $last = static::withTrashed()
            ->where('nomor_agenda', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('nomor_agenda');

        $nextNumber = 1;
        if ($last) {
            $parts = explode('/', $last);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}

