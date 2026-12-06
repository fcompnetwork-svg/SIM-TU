<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BhpRequest extends Model
{
    public const STATUS = ['Menunggu', 'Disetujui', 'Ditolak'];

    protected $fillable = [
        'kode_permintaan',
        'employee_id',
        'nama_pemohon',
        'jabatan_pemohon',
        'no_hp',
        'bhp_item_id',
        'jumlah',
        'tanggal_dibutuhkan',
        'keperluan',
        'status',
        'catatan_tu',
        'processed_by',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dibutuhkan' => 'date',
            'processed_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(BhpItem::class, 'bhp_item_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
