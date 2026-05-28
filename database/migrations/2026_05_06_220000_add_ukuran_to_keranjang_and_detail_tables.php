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
        Schema::table('tb_keranjang', function (Blueprint $table) {
            $table->dropForeign(['id_pelanggan']);
            $table->dropForeign(['id_produk']);
            $table->dropUnique(['id_pelanggan', 'id_produk']);
            $table->string('ukuran')->default('M')->after('jumlah');
            $table->unique(['id_pelanggan', 'id_produk', 'ukuran']);
            $table->foreign('id_pelanggan')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_produk')->references('id')->on('tb_produk')->onDelete('cascade');
        });

        Schema::table('tb_detail', function (Blueprint $table) {
            $table->string('ukuran')->nullable()->after('jumlah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_detail', function (Blueprint $table) {
            $table->dropColumn('ukuran');
        });

        Schema::table('tb_keranjang', function (Blueprint $table) {
            $table->dropForeign(['id_pelanggan']);
            $table->dropForeign(['id_produk']);
            $table->dropUnique(['id_pelanggan', 'id_produk', 'ukuran']);
            $table->dropColumn('ukuran');
            $table->unique(['id_pelanggan', 'id_produk']);
            $table->foreign('id_pelanggan')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_produk')->references('id')->on('tb_produk')->onDelete('cascade');
        });
    }
};