<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel anak yang memiliki foreign key ke kepalakamars.
     */
    private array $childTables = ['absens', 'izins', 'pembinaans', 'transaksis'];

    public function up(): void
    {
        foreach ($this->childTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropForeign(['kepalakamar_id']);
            });
        }

        foreach ($this->childTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->renameColumn('kepalakamar_id', 'santri_id');
            });
        }

        Schema::rename('kepalakamars', 'santris');

        foreach ($this->childTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->foreign('santri_id')->references('id')->on('santris')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach ($this->childTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropForeign(['santri_id']);
            });
        }

        foreach ($this->childTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->renameColumn('santri_id', 'kepalakamar_id');
            });
        }

        Schema::rename('santris', 'kepalakamars');

        foreach ($this->childTables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->foreign('kepalakamar_id')->references('id')->on('kepalakamars')->cascadeOnDelete();
            });
        }
    }
};
