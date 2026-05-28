<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware; // Wajib ada
use Illuminate\Routing\Controllers\Middleware;    // Wajib ada

class WishlistController extends Controller implements HasMiddleware
{
    /**
     * Daftarkan middleware di sini (Pengganti construct)
     */
    public static function middleware(): array
    {
        return [
            // Semua fungsi di controller ini wajib login
            new Middleware('auth'),
        ];
    }

public function add($id)
{
    Wishlist::updateOrCreate([
        'id_pelanggan' => Auth::id(),
        'id_produk'    => $id
    ]);

    // HAPUS return response()->json di sini
    // Langsung arahkan kembali dengan membawa session
    return redirect()->back()->with('success_add', 'ok');  
}

public function remove($id)
{
    // Pastikan ada dua kondisi: ID pelanggan DAN ID produk yang diklik
    \App\Models\Wishlist::where('id_pelanggan', \Illuminate\Support\Facades\Auth::id())
                        ->where('id_produk', $id) // Baris ini kunci supaya gak kehapus semua!
                        ->delete();

    return redirect()->back()->with('success_remove', 'ok');
}
}