<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'rt', 'rw', 
        'kelurahan', 'phone', 'alamat'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }

    public function isWarga()
    {
        return $this->role === 'warga';
    }

    public function isRT()
    {
        return $this->role === 'rt';
    }

    public function isKelurahan()
    {
        return $this->role === 'kelurahan';
    }
}
