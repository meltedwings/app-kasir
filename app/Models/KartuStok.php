<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KartuStok extends Model
{
    protected $table = 'kartu_stok';

    protected $fillable = [
        'barang_id',
        'user_id',
        'tipe',
        'qty_perubahan',
        'stok_sebelum',
        'stok_sesudah',
        'referensi_tipe',
        'referensi_id',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'qty_perubahan' => 'integer',
            'stok_sebelum' => 'integer',
            'stok_sesudah' => 'integer',
            'referensi_id' => 'integer',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
