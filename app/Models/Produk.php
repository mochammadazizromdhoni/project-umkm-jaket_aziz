<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'tb_produk'; // Memberitahu Laravel nama tabelnya
    protected $fillable = ['nama', 'harga', 'diskon', 'stok', 'poto', 'kategori', 'deskripsi', 'detail'];
}
