<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    use HasFactory;

    protected $table = 'riwayat';
    protected $fillable = [
        'id_laporan',
        'status',
        'catatan',
        'foto_bukti',
        'id_users',
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'id_laporan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users');
    }
}
