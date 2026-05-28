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
        Schema::table('tb_transaksi', function (Blueprint $table) {
            // Menambahkan kolom status_pembayaran setelah kolom total_harga
            $table->string('status_pembayaran')->default('belum_bayar')->after('total_harga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            // Menghapus kolom status_pembayaran jika rollback dilakukan
            $table->dropColumn('status_pembayaran');
        });
    }
};