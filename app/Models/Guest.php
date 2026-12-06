<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guest extends Model
{
    use SoftDeletes;

    public const KATEGORI = [
        'Wali Murid',
        'Dinas Pendidikan',
        'Mitra/Vendor',
        'Umum',
    ];

    protected $fillable = [
        'nama_lengkap',
        'kategori',
        'instansi_alamat',
        'no_hp',
        'pihak_dituju',
        'keperluan',
        'foto_path',
        'ttd_path',
        'check_in',
        'check_out',
        'checked_out_by',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'datetime',
            'check_out' => 'datetime',
        ];
    }

    public function checkedOutByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_out_by');
    }
}

