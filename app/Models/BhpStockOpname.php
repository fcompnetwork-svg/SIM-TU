<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BhpStockOpname extends Model
{
    protected $fillable = [
        'bhp_item_id',
        'user_id',
        'tanggal_opname',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'catatan',
        'status',
        'validated_by',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_opname' => 'date',
            'validated_at' => 'datetime',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(BhpItem::class, 'bhp_item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}

