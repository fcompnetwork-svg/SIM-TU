<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BhpItem extends Model
{
    use LogsActivity, SoftDeletes;

    public const KATEGORI = ['ATK', 'Kebersihan', 'Lab', 'UKS'];
    public const SATUAN = ['Rim', 'Dus', 'Pcs', 'Botol', 'Pack', 'Buah', 'Box'];

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'satuan',
        'lokasi_penyimpanan',
        'stok_saat_ini',
        'stok_minimum',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(BhpTransaction::class)->orderByDesc('tanggal')->orderByDesc('id');
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(BhpStockOpname::class)->orderByDesc('tanggal_opname')->orderByDesc('id');
    }

    public function isLowStock(): bool
    {
        return $this->stok_saat_ini <= $this->stok_minimum;
    }
}

