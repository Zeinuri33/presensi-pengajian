<?php

namespace Database\Seeders;

use App\Models\Asrama;
use App\Models\Daerah;
use Illuminate\Database\Seeder;

class AsramaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daerah = Daerah::firstOrCreate(
            ['nama_daerah' => "I'dadiyah", 'wilayah' => 'Pusat'],
            ['kode_daerah' => 'I']
        );

        Asrama::create([
            'no_urut' => 6,
            'daerah_id' => $daerah->id,
        ]);

        Asrama::create([
            'no_urut' => 12,
            'daerah_id' => $daerah->id,
        ]);
    }
}
