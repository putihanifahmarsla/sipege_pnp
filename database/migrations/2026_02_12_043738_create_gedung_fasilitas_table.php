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
        Schema::create('gedung_fasilitas', function (Blueprint $table) {
            $table->uuid('gedung_id');
            $table->uuid('fasilitas_id');

            $table->primary(['gedung_id', 'fasilitas_id']);
            $table->foreign('gedung_id')->references('id')->on('gedung')->cascadeOnDelete();
            $table->foreign('fasilitas_id')->references('id')->on('fasilitas')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gedung_fasilitas');
    }
};
