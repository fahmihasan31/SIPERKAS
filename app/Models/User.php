<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'nim',
        'alamat',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function laporanDibuat()
    {
        return $this->hasMany(Laporan::class, 'id_users');
    }

    public function tugasLaporan()
    {
        return $this->hasMany(Laporan::class, 'id_petugas');
    }

    public function riwayat()
    {
        return $this->hasMany(Riwayat::class, 'id_users');
    }
}
