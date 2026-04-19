<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('detail_peminjamans', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('peminjaman_id');
            $table->unsignedBigInteger('alat_id');

            $table->integer('jumlah');
            $table->timestamps();

            // FIX relasi manual
            $table->foreign('peminjaman_id')
                ->references('id')
                ->on('peminjamans')
                ->onDelete('cascade');

            $table->foreign('alat_id')
                ->references('id')
                ->on('alats')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_peminjamans');
    }
};
