<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasi';
    protected $fillable = ['gedung', 'lantai'];

    public function getLantaiLabelAttribute(): string
    {
        $val = trim((string) $this->lantai);
        if ($val === '' || $val === '-') {
            return '-';
        }
        if (ctype_digit($val)) {
            return 'Lt. ' . $val;
        }

        return $val;
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_lokasi');
    }
}
