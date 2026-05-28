<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'tb_transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_pelanggan',
        'tanggal',
        'total_harga',
        'metode_pembayaran',
        'nama_penerima',
        'alamat',
        'telepon',
        'status_admin',       // 'menunggu_dicek', 'barang_siap', 'ditolak'
        'status_pembayaran',  // 'belum_bayar', 'menunggu_konfirmasi', 'lunas'
        'status_pengiriman'   // 'menunggu', 'dikirim', 'selesai'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_pelanggan');
    }

    public function detail()
    {
        return $this->hasMany(Detail::class, 'id_transaksi');
    }
}