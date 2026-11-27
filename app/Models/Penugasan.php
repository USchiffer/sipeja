<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penugasan extends Model
{
    use HasFactory;

    protected $table = 'penugasan';

    protected $fillable = [
        'laporan_kabar_duka_id',
        'petugas_id',
        'nama_sopir',
        'judul_tugas',
        'tim_nama',
        'lokasi',
        'status',
        'tanggal_penugasan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penugasan' => 'datetime',
        ];
    }

    public function laporanKabarDuka(): BelongsTo
    {
        return $this->belongsTo(LaporanKabarDuka::class, 'laporan_kabar_duka_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatPenugasan::class, 'penugasan_id')->latest();
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'selesai' => 'success',
            'proses' => 'warning',
            default => 'secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'selesai' => 'Selesai',
            'proses' => 'Sedang Diproses',
            'menunggu' => 'Menunggu',
            default => ucfirst($this->status),
        };
    }
}
