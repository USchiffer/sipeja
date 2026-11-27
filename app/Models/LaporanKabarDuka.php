<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanKabarDuka extends Model
{
    use HasFactory;

    protected $table = 'laporan_kabar_duka';

    protected $fillable = [
        'kode_laporan',
        'nama_jenazah',
        'jenis_kelamin',
        'usia',
        'tanggal_wafat',
        'alamat_duka',
        'rt',
        'rw',
        'status',
        'tahap_pengurusan',
        'nama_pelapor',
        'kontak_pelapor',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_wafat' => 'datetime',
            'usia' => 'integer',
        ];
    }

    public function penugasan(): HasMany
    {
        return $this->hasMany(Penugasan::class, 'laporan_kabar_duka_id');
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
