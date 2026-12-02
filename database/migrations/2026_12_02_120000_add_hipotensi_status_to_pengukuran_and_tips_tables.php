<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengukuran', function (Blueprint $table) {
            $table->enum('status', ['hipotensi', 'normal', 'meningkat', 'hipertensi_1', 'hipertensi_2'])
                ->comment('Dihitung otomatis saat simpan')
                ->change();
        });

        Schema::table('tips', function (Blueprint $table) {
            $table->enum('kategori', ['hipotensi', 'normal', 'meningkat', 'hipertensi_1', 'hipertensi_2'])
                ->nullable()
                ->comment('Null = tips umum')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengukuran', function (Blueprint $table) {
            $table->enum('status', ['normal', 'meningkat', 'hipertensi_1', 'hipertensi_2'])
                ->comment('Dihitung otomatis saat simpan')
                ->change();
        });

        Schema::table('tips', function (Blueprint $table) {
            $table->enum('kategori', ['normal', 'meningkat', 'hipertensi_1', 'hipertensi_2'])
                ->nullable()
                ->comment('Null = tips umum')
                ->change();
        });
    }
};
