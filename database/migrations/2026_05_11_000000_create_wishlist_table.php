<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_wishlist', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_produk');
            $table->timestamps();

            $table->foreign('id_pelanggan')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_produk')->references('id')->on('tb_produk')->onDelete('cascade');
            $table->unique(['id_pelanggan', 'id_produk']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_wishlist');
    }
};
