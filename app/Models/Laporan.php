<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';
    protected $fillable = [
        'judul',
        'foto',
        'deskripsi',
        'status',
        'id_users',
        'id_kategori',
        'id_lokasi',
        'id_petugas',
    ];

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'id_users');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi');
    }

    public function riwayat()
    {
        return $this->hasMany(Riwayat::class, 'id_laporan');
    }
}
