<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sarans', function (Blueprint $table) {
            $table->string('nama')->nullable()->after('id');
            $table->string('wali_santri')->nullable()->after('nama');
            $table->string('asrama')->nullable()->after('wali_santri');
        });
    }

    public function down(): void
    {
        Schema::table('sarans', function (Blueprint $table) {
            $table->dropColumn(['nama', 'wali_santri', 'asrama']);
        });
    }
};
