<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('asramas') || Schema::hasColumn('asramas', 'daerah_id')) {
            return;
        }

        Schema::table('asramas', function (Blueprint $table) {
            $table->foreignId('daerah_id')
                ->nullable()
                ->after('id')
                ->constrained('daerahs')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('asramas', 'daerah_id')) {
            return;
        }

        try {
            Schema::table('asramas', function (Blueprint $table) {
                $table->dropForeign(['daerah_id']);
            });
        } catch (\Throwable $e) {
            // constraint mungkin sudah tidak ada
        }

        Schema::table('asramas', function (Blueprint $table) {
            $table->dropColumn('daerah_id');
        });
    }
};
