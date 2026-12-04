<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPembelian extends Model
{
    public $timestamps = false;

    protected $table = 'detail_pembelian';

    protected $fillable = [
        'pembelian_id',
        'barang_id',
        'qty',
        'harga_beli_satuan',
        'subtotal_beli',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'harga_beli_satuan' => 'integer',
            'subtotal_beli' => 'integer',
        ];
    }

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class, 'pembelian_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
