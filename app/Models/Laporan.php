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
        'id_lokasi',
        'ruangan',
        'id_petugas',
    ];

    public function getLokasiLabelAttribute(): string
    {
        $parts = [];
        if ($this->lokasi) {
            $parts[] = $this->lokasi->gedung;
            $lantaiLabel = $this->lokasi->lantai_label;
            if ($lantaiLabel !== '-') {
                $parts[] = $lantaiLabel;
            }
        }
        if (!empty($this->ruangan)) {
            $parts[] = $this->ruangan;
        }

        return $parts ? implode(' • ', $parts) : '-';
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'id_users');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas');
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
