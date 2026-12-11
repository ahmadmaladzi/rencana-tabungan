<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tabungan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'foto',
        'judul',
        'target_nominal',
        'target_tanggal',
        'status',
    ];

    protected $casts = [
        'target_nominal' => 'decimal:2',
        'target_tanggal' => 'date',
    ];

    protected $appends = [
        'current_nominal',
        'foto_url',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function menabungs(): HasMany
    {
        return $this->hasMany(Menabung::class);
    }

    // Total uang yang sudah ditabung untuk tujuan ini
    public function getCurrentNominalAttribute(): float
    {
        return (float) $this->menabungs()->sum('nominal');
    }

    public function getFotoUrlAttribute(): ?string
    {
        // Pakai URL relatif supaya gambar tetap tampil di host/port apa pun
        // (localhost:8000, vhost Laragon, IP LAN, dsb).
        return $this->foto ? '/storage/' . ltrim($this->foto, '/') : null;
    }

    // Cek & update status tercapai/belum berdasarkan total tabungan saat ini
    public function refreshStatus(): void
    {
        $current = $this->menabungs()->sum('nominal');
        $newStatus = $current >= $this->target_nominal ? 'tercapai' : 'belum';

        if ($newStatus !== $this->status) {
            $this->update(['status' => $newStatus]);
        }
    }
}
