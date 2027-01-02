<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasi';
    protected $fillable = ['gedung', 'lantai', 'ruangan'];

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_lokasi');
    }
}
