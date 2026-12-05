<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Daerah extends Model
{
    protected $table = 'daerahs';

    protected $guarded = ['id'];

    public function scopeOrdered($query)
    {
        return $query
            ->orderByRaw("
                CASE
                    WHEN wilayah = 'Pusat' THEN 1
                    WHEN wilayah = 'Cabang' THEN 2
                    ELSE 3
                END
            ")
            ->orderByRaw("CASE WHEN kode_daerah IN ('ABS', 'ASB') THEN 1 ELSE 0 END")
            ->orderBy('kode_daerah')
            ->orderBy('nama_daerah');
    }

    public function asramas()
    {
        return $this->hasMany(Asrama::class, 'daerah_id');
    }
}
