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
        Schema::create('tb_kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Hoodie, Coach Jacket, T-Shirt, dll
            $table->text('deskripsi')->nullable(); // Deskripsi kategori
            $table->timestamps();
        });

        // Update tabel produk untuk foreign key ke kategori (opsional)
        // Schema::table('tb_produk', function (Blueprint $table) {
        //     $table->unsignedBigInteger('id_kategori')->nullable()->after('kategori');
        //     $table->foreign('id_kategori')->references('id')->on('tb_kategori')->onDelete('set null');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_kategori');
    }
};
