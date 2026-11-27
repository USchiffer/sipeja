<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aset extends Model
{
    use HasFactory;

    protected $table = 'aset';

    protected $fillable = [
        'kode_aset',
        'tipe',
        'nama_barang',
        'kategori',
        'stok',
        'minimum_stok',
        'satuan',
        'kondisi',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'integer',
            'minimum_stok' => 'integer',
        ];
    }

    public function transaksiStok(): HasMany
    {
        return $this->hasMany(TransaksiStok::class, 'aset_id')->latest('tanggal')->latest('id');
    }

    public function isLowStock(): bool
    {
        return $this->tipe === 'perlengkapan' && $this->stok <= $this->minimum_stok;
    }

    public function scopeAset(Builder $query): Builder
    {
        return $query->where('tipe', 'aset');
    }

    public function scopePerlengkapan(Builder $query): Builder
    {
        return $query->where('tipe', 'perlengkapan');
    }
}
