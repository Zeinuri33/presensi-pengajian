<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sarans', function (Blueprint $table) {
            $table->string('nama')->nullable(false)->change();
            $table->string('wali_santri')->nullable(false)->change();
            $table->text('isi_saran')->nullable()->change();
            $table->dropColumn('tujuan');
        });
    }

    public function down(): void
    {
        Schema::table('sarans', function (Blueprint $table) {
            $table->string('tujuan')->after('id');
            $table->string('nama')->nullable()->change();
            $table->string('wali_santri')->nullable()->change();
            $table->text('isi_saran')->nullable(false)->change();
        });
    }
};
