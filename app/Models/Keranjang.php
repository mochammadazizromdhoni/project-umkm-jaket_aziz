<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    protected $table = 'tb_keranjang';
    protected $primaryKey = 'id_keranjang';
    protected $fillable = ['id_pelanggan', 'id_produk', 'jumlah', 'ukuran'];

    // Relasi ke User (Pelanggan)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_pelanggan');
    }

    // Relasi ke Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
