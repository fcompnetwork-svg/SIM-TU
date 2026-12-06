<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use LogsActivity, SoftDeletes;

    public const PERAN = ['guru', 'staf', 'pimpinan'];
    public const STATUS_KEPEGAWAIAN = ['PNS', 'PPPK', 'Honorer', 'GTT', 'PTT'];

    protected $fillable = [
        'nama_lengkap',
        'nip',
        'pangkat_golongan',
        'jabatan',
        'peran',
        'status_kepegawaian',
        'tempat_lahir',
        'tanggal_lahir',
        'no_hp',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function activityDescription(string $action): string
    {
        return match ($action) {
            'created' => "Menambahkan data pegawai: {$this->nama_lengkap}",
            'updated' => "Memperbarui data pegawai: {$this->nama_lengkap}",
            'deleted' => "Menghapus data pegawai: {$this->nama_lengkap}",
            default => ucfirst($action) . " data pegawai: {$this->nama_lengkap}",
        };
    }
}

