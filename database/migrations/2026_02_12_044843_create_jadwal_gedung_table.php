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
        Schema::create('jadwal_gedung', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gedung_id');
            $table->uuid('peminjaman_id');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->timestamps();

            $table->foreign('gedung_id')->references('id')->on('gedung')->cascadeOnDelete();
            $table->foreign('peminjaman_id')->references('id')->on('peminjaman')->cascadeOnDelete();

            //index
            $table->index(['gedung_id', 'tanggal', 'jam_mulai', 'jam_selesai'], 'jadwal_gedung_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_gedung');
    }
};
