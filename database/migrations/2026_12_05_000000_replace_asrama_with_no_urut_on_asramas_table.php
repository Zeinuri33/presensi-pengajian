<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asramas', function (Blueprint $table) {
            $table->unsignedInteger('no_urut')->nullable()->after('daerah_id');
        });

        DB::table('asramas')->orderBy('id')->get()->each(function ($row) {
            $nomor = null;

            if (preg_match('/\.(\d+)\s*$/', (string) $row->kode, $match)) {
                $nomor = (int) $match[1];
            } elseif (preg_match('/(\d+)/', (string) $row->kode, $match)) {
                $nomor = (int) $match[1];
            } elseif (preg_match('/(\d+)/', (string) $row->asrama, $match)) {
                $nomor = (int) $match[1];
            }

            DB::table('asramas')
                ->where('id', $row->id)
                ->update(['no_urut' => $nomor ?? 1]);
        });

        Schema::table('asramas', function (Blueprint $table) {
            $table->dropColumn('asrama');
        });
    }

    public function down(): void
    {
        Schema::table('asramas', function (Blueprint $table) {
            $table->string('asrama')->nullable()->after('kode');
        });

        DB::statement("
            UPDATE asramas
            JOIN daerahs ON daerahs.id = asramas.daerah_id
            SET asramas.asrama = CONCAT(daerahs.nama_daerah, ' No.', asramas.no_urut)
        ");

        Schema::table('asramas', function (Blueprint $table) {
            $table->dropColumn('no_urut');
        });
    }
};
