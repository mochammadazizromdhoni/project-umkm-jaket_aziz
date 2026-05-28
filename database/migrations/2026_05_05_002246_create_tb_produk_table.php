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
    Schema::create('tb_produk', function (Blueprint $table) {
        $table->id(); // Ini otomatis jadi int(11) [cite: 16]
        $table->string('nama'); // Nama Jaket Poseidon [cite: 17]
        $table->integer('harga'); // Harga Jaket [cite: 18]
        $table->integer('stok'); // Stok yang tersedia [cite: 24]
        $table->text('poto'); // Link atau nama file foto produk [cite: 25]
        $table->string('kategori'); // Misal: Hoodie, Coach Jacket, T-shirt [cite: 26]
        $table->text('deskripsi'); // Detail bahan dan ukuran [cite: 27]
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_produk');
    }
};
