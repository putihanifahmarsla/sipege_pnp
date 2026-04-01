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
        Schema::create('log_validasi', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('peminjaman_id')->nullable();

            $table->string('constraint_dicek');
            $table->boolean('hasil');
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('peminjaman_id')
                ->references('id')
                ->on('peminjaman')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_validasi');
    }
};
