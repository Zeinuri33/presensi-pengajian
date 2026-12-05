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
            $table->dropColumn('kode');
        });
    }

    public function down(): void
    {
        Schema::table('asramas', function (Blueprint $table) {
            $table->string('kode')->nullable()->after('no_urut');
        });

        DB::statement("
            UPDATE asramas
            JOIN daerahs ON daerahs.id = asramas.daerah_id
            SET asramas.kode = CONCAT(daerahs.kode_daerah, '.', asramas.no_urut)
        ");
    }
};
