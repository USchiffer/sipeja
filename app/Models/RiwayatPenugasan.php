<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPenugasan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_penugasan';

    protected $fillable = [
        'penugasan_id',
        'user_id',
        'status_lama',
        'status_baru',
        'catatan',
    ];

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(Penugasan::class, 'penugasan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_baru) {
            'selesai' => 'Selesai',
            'proses' => 'Sedang Diproses',
            'menunggu' => 'Menunggu',
            default => ucfirst($this->status_baru),
        };
    }
}
