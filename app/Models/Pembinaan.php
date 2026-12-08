<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembinaan extends Model
{
    //
    protected $fillable = ['santri_id', 'tanggal', 'keterangan'];

    public function kepalakamar()
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }
}
