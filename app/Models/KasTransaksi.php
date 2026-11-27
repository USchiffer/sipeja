<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KasTransaksi extends Model
{
    use HasFactory;

    protected $table = 'kas_transaksi';

    protected $fillable = [
        'kode_transaksi',
        'tanggal',
        'jenis',
        'kategori',
        'deskripsi',
        'nominal',
        'rw',
        'kepala_keluarga_id',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    public function kepalaKeluarga(): BelongsTo
    {
        return $this->belongsTo(KepalaKeluarga::class, 'kepala_keluarga_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pembayaranIuran(): HasOne
    {
        return $this->hasOne(PembayaranIuran::class, 'kas_transaksi_id');
    }
}
