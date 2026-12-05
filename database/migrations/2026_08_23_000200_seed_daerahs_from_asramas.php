<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kode daerah mengikuti pemetaan yang sudah dipakai aplikasi.
     */
    private array $kodeDaerah = [
        'Sunan Maulana Malik Ibrahim' => 'A',
        'Sunan Ampel' => 'A',
        'Sunan Bonang' => 'A',
        'Sunan Giri' => 'B',
        'Sunan Drajat' => 'C',
        'Sunan Kalijogo' => 'D',
        'Sunan Kudus' => 'E',
        'Sunan Muria' => 'F',
        'Sunan Gunung Jati(Unit I)' => 'G',
        'Sunan Gunung Jati(Unit II Bawah)' => 'G',
        'Sunan Gunung Jati(Unit II Atas)' => 'F',
        "I'dadiyah" => 'I',
        'Nurul Qoni' => 'NQ',
        "Nurul Qoni'" => 'NQ',
        "Ma'hadul Qur'an" => 'MQ',
        "Tahfidzul Qur'an" => 'THF',
        'Az-Zainiyah' => 'AZZ',
        'Abbasiyah Masjid' => 'ABS',
        'Nurul Makkiyah' => 'NM',
        'Al-Khoiriyah' => 'A-KH',
        'Nurul Ihsan' => 'NI',
        "Ma'had Aly" => 'MA',
    ];

    /**
     * Alias nama daerah agar variasi penulisan tidak menghasilkan data ganda.
     */
    private array $aliasDaerah = [
        'Nurul Qoni' => "Nurul Qoni'",
    ];

    public function up(): void
    {
        if (! Schema::hasTable('asramas') || ! Schema::hasTable('daerahs')) {
            return;
        }

        if (! Schema::hasColumn('asramas', 'daerah')) {
            return;
        }

        $hasWilayah = Schema::hasColumn('asramas', 'wilayah');

        $asramas = DB::table('asramas')
            ->select('id', 'daerah')
            ->when($hasWilayah, fn ($query) => $query->addSelect('wilayah'))
            ->orderBy('id')
            ->get();

        foreach ($asramas as $asrama) {
            $nama = $this->normalisasiNama($asrama->daerah ?? '');

            if ($nama === '') {
                continue;
            }

            $wilayah = $hasWilayah ? $asrama->wilayah : null;

            $daerahId = DB::table('daerahs')
                ->where('nama_daerah', $nama)
                ->where(function ($query) use ($wilayah) {
                    if ($wilayah === null) {
                        $query->whereNull('wilayah');
                    } else {
                        $query->where('wilayah', $wilayah);
                    }
                })
                ->value('id');

            if (! $daerahId) {
                $daerahId = DB::table('daerahs')->insertGetId([
                    'nama_daerah' => $nama,
                    'kode_daerah' => $this->kodeDaerah[$nama] ?? 'X',
                    'wilayah' => $wilayah,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('asramas')
                ->where('id', $asrama->id)
                ->update(['daerah_id' => $daerahId]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('asramas') || ! Schema::hasColumn('asramas', 'daerah_id')) {
            return;
        }

        DB::table('asramas')->update(['daerah_id' => null]);
    }

    private function normalisasiNama(?string $nama): string
    {
        $nama = trim(preg_replace('/\s+/', ' ', (string) $nama));

        return $this->aliasDaerah[$nama] ?? $nama;
    }
};
