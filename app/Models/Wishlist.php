<?php

namespace App\Models;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $table = 'tb_wishlist';
    protected $fillable = ['id_pelanggan', 'id_produk'];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
