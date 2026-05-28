<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Wishlist; // Pastikan kamu punya model Wishlist
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    public function index()
    {
        // Ambil semua data produk dari database
        $produk = Produk::all();

        // Kirim data ke view index.blade.php yang ada di luar folder pelanggan
        return view('index', compact('produk'));
    }

    public function shop()
    {
        // Ini untuk halaman shop yang ada di folder pelanggan
        $produk = Produk::all();
        return view('pelanggan.produk', compact('produk'));
    }

    public function show($id)
    {
        // 1. Ambil data produk berdasarkan ID
        $produk = Produk::findOrFail($id);
        
        // 2. Logika pengecekan status Wishlist untuk love merah
        $isWishlist = false;
        if (Auth::check()) {
            $isWishlist = Wishlist::where('user_id', Auth::id())
                                 ->where('produk_id', $id)
                                 ->exists();
        }

        // 3. Pastikan compact('produk', 'isWishlist') ikut dikirim ke view
        // Sesuaikan nama view ('pelanggan.produk') dengan yang ada di controller lamamu semula
        return view('pelanggan.produk', compact('produk', 'isWishlist'));
    }
}