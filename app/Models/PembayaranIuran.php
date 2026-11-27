<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranIuran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_iuran';

    protected $fillable = [
        'kode_pembayaran',
        'kepala_keluarga_id',
        'bulan',
        'tahun',
        'nominal',
        'tanggal_bayar',
        'status',
        'catatan',
        'user_id',
        'kas_transaksi_id',
    ];

    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            'nominal' => 'decimal:2',
            'tanggal_bayar' => 'date',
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

    public function kasTransaksi(): BelongsTo
    {
        return $this->belongsTo(KasTransaksi::class, 'kas_transaksi_id');
    }

    /**
     * Nama bulan dalam Bahasa Indonesia.
     */
    public function getNamaBulanAttribute(): string
    {
        $bulanNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return $bulanNames[$this->bulan] ?? "Bulan {$this->bulan}";
    }

    /**
     * Periode format: misal "November 2026".
     */
    public function getPeriodeLabelAttribute(): string
    {
        return "{$this->nama_bulan} {$this->tahun}";
    }
}
