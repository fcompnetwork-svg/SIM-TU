<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BhpTransaction extends Model
{
    use LogsActivity, SoftDeletes;

    public const SUMBER_DANA = ['BOS Reguler', 'APBD', 'Lainnya'];

    protected $fillable = [
        'bhp_item_id',
        'user_id',
        'tipe',
        'jumlah',
        'tanggal',
        'pemasok',
        'sumber_dana',
        'harga_satuan',
        'total_harga',
        'foto_nota',
        'penerima',
        'keperluan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'harga_satuan' => 'decimal:2',
            'total_harga' => 'decimal:2',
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

    public function activityDescription(string $action): string
    {
        $item = $this->item;
        $itemName = $item ? "{$item->nama_barang} ({$this->jumlah} {$item->satuan})" : "#{$this->bhp_item_id}";
        $tipeLabel = $this->tipe === 'masuk' ? 'barang masuk' : 'barang keluar';

        return match ($action) {
            'created' => "Mencatat {$tipeLabel}: {$itemName}",
            'updated' => "Memperbarui {$tipeLabel}: {$itemName}",
            'deleted' => "Menghapus {$tipeLabel}: {$itemName}",
            'restored' => "Memulihkan {$tipeLabel}: {$itemName}",
            default => ucfirst($action) . " {$tipeLabel}: {$itemName}",
        };
    }
}

