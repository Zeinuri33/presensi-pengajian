<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absen extends Model
{
    //
    protected $fillable = ['santri_id', 'tanggal', 'jam'];

    public function kepalakamar()
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }
}
