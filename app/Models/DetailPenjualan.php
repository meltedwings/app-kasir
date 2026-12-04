<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenjualan extends Model
{
    public $timestamps = false;

    protected $table = 'detail_penjualan';

    protected $fillable = [
        'penjualan_id',
        'barang_id',
        'qty',
        'harga_jual_satuan',
        'harga_beli_satuan',
        'subtotal_jual',
        'subtotal_modal',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'harga_jual_satuan' => 'integer',
            'harga_beli_satuan' => 'integer',
            'subtotal_jual' => 'integer',
            'subtotal_modal' => 'integer',
        ];
    }

    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(Penjualan::class, 'penjualan_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
