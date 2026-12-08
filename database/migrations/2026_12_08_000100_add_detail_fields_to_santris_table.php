<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->string('tempat_lahir')->nullable()->after('nama');
            $table->string('wali')->nullable()->after('tempat_lahir');
            $table->string('desa')->nullable()->after('wali');
            $table->string('kecamatan')->nullable()->after('desa');
            $table->string('kabupaten')->nullable()->after('kecamatan');
            $table->string('provinsi')->nullable()->after('kabupaten');
            $table->string('pagi')->nullable()->after('provinsi');
            $table->string('sore')->nullable()->after('pagi');
            $table->string('malam')->nullable()->after('sore');
            $table->year('tahun_masuk')->nullable()->after('malam');
        });
    }

    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'wali',
                'desa',
                'kecamatan',
                'kabupaten',
                'provinsi',
                'pagi',
                'sore',
                'malam',
                'tahun_masuk',
            ]);
        });
    }
};
