<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gedung', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_ruangan');
            $table->string('lokasi_gedung');
            $table->string('jenis_ruangan');
            $table->integer('kapasitas');
            $table->string('keterangan')->nullable();
            $table->enum('status', ['aktif', 'tidak aktif'])-> default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gedung');
    }
};
