<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KepalaKeluarga extends Model
{
    use HasFactory;

    protected $table = 'kepala_keluarga';

    protected $fillable = [
        'no_kk',
        'nama_lengkap',
        'nik',
        'rt',
        'rw',
        'alamat',
        'status_iuran',
        'status_keaktifan',
        'nominal_iuran_bulanan',
        'phone',
    ];

    protected function casts(): array
    {
        return [
            'nominal_iuran_bulanan' => 'decimal:2',
        ];
    }

    public function kasTransaksi(): HasMany
    {
        return $this->hasMany(KasTransaksi::class, 'kepala_keluarga_id');
    }

    public function pembayaranIuran(): HasMany
    {
        return $this->hasMany(PembayaranIuran::class, 'kepala_keluarga_id')->latest('tahun')->latest('bulan');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_keaktifan', 'aktif');
    }

    public function scopeForRw(Builder $query, ?string $rw): Builder
    {
        if ($rw) {
            return $query->where('rw', $rw);
        }

        return $query;
    }
}
