<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('asramas')) {
            return;
        }

        $columns = [];

        if (Schema::hasColumn('asramas', 'daerah')) {
            $columns[] = 'daerah';
        }

        if (Schema::hasColumn('asramas', 'wilayah')) {
            $columns[] = 'wilayah';
        }

        if ($columns === []) {
            return;
        }

        Schema::table('asramas', function (Blueprint $table) use ($columns) {
            $table->dropColumn($columns);
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('asramas')) {
            return;
        }

        Schema::table('asramas', function (Blueprint $table) {
            if (! Schema::hasColumn('asramas', 'daerah')) {
                $table->string('daerah')->nullable()->after('kode');
            }

            if (! Schema::hasColumn('asramas', 'wilayah')) {
                $table->string('wilayah')->nullable()->after('daerah');
            }
        });

        if (! Schema::hasTable('daerahs') || ! Schema::hasColumn('asramas', 'daerah_id')) {
            return;
        }

        $rows = DB::table('asramas')
            ->join('daerahs', 'daerahs.id', '=', 'asramas.daerah_id')
            ->select('asramas.id', 'daerahs.nama_daerah', 'daerahs.wilayah')
            ->get();

        foreach ($rows as $row) {
            DB::table('asramas')
                ->where('id', $row->id)
                ->update([
                    'daerah' => $row->nama_daerah,
                    'wilayah' => $row->wilayah,
                ]);
        }
    }
};
