<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kode_sku',
        'nama',
        'kategori_id',
        'satuan',
        'harga_jual',
        'harga_beli',
        'stok',
        'stok_min',
    ];

    protected function casts(): array
    {
        return [
            'harga_jual' => 'integer',
            'harga_beli' => 'integer',
            'stok' => 'integer',
            'stok_min' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'barang_id');
    }

    public function detailPembelian(): HasMany
    {
        return $this->hasMany(DetailPembelian::class, 'barang_id');
    }

    public function kartuStok(): HasMany
    {
        return $this->hasMany(KartuStok::class, 'barang_id');
    }

    /**
     * Exclude harga_beli at the query layer when the user is not an owner.
     */
    public function scopeVisibleForRole(Builder $query, string $role): Builder
    {
        if ($role !== 'owner') {
            return $query->select([
                'id',
                'kode_sku',
                'nama',
                'kategori_id',
                'satuan',
                'harga_jual',
                'stok',
                'stok_min',
                'updated_at',
            ]);
        }

        return $query;
    }
}
