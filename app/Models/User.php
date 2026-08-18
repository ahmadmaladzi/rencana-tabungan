<?php

namespace App\Models;

// Note: Notifiable dari Laravel Notifications channel, bukan bagian dari fitur di soal ini,
// hanya ikut default bawaan Breeze.
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Laravel otomatis hash pakai bcrypt saat disimpan
        ];
    }

    public function tabungans(): HasMany
    {
        return $this->hasMany(Tabungan::class);
    }
}
