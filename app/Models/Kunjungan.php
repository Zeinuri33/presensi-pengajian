<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungans';
    protected $guarded = ['id'];

    public static function labelTujuan(?string $tujuan): string
    {
        return match ($tujuan) {
            'kepesantrenan' => 'Bidang Kepesantrenan',
            'pendidikan_dasar' => 'Bidang Pendidikan Dasar Menengah',
            'pendidikan_tinggi' => 'Bidang Pendidikan Tinggi',
            'usaha' => 'Bidang Usaha',
            'pekerjaan_umum' => 'Bidang Pekerjaan Umum',
            'keamanan' => 'Bidang Keamanan dan Ketertiban',
            'layanan_santri' => 'Layanan Santri',
            default => $tujuan ?? '-',
        };
    }

    public function getTujuanLabelAttribute(): string
    {
        return static::labelTujuan($this->tujuan);
    }
}
