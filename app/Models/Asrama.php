<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asrama extends Model
{
    //
    protected $table = 'asramas';
    protected $guarded = ['id'];
    protected $appends = ['asrama', 'kode'];

    public function getAsramaAttribute(): string
    {
        $nama = $this->daerah?->nama_daerah;

        return $nama
            ? $nama . ' No.' . $this->no_urut
            : 'No.' . $this->no_urut;
    }

    public function getKodeAttribute(): string
    {
        return $this->daerah?->kode_daerah . '.' . $this->no_urut;
    }

    // Relasi: satu Asrama memiliki satu Daerah
    public function daerah()
    {
        return $this->belongsTo(Daerah::class, 'daerah_id');
    }

    // Relasi: satu Asrama memiliki banyak KepalaKamar
    public function kepalakamar()
    {
        return $this->hasMany(Kepalakamar::class);
    }
}
