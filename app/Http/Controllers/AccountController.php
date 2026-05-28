<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
public function index()
{
    if (Auth::check()) {
        $user = Auth::user();
        
        // Ambil data wishlist beserta produknya
        $wishlistItems = \App\Models\Wishlist::with('produk')
                            ->where('id_pelanggan', $user->id)
                            ->get();

        // Ambil data transaksi untuk tab Orders
        $orders = \App\Models\Transaksi::where('id_pelanggan', $user->id)->get();

        return view('pelanggan.account.profile', compact('user', 'wishlistItems', 'orders'));
    }
    return view('pelanggan.account.index');
}

    /**
     * TAMBAHAN: Fungsi untuk menampilkan halaman settings
     * Ini yang dipanggil oleh route 'pelanggan.account.settings'
     */
public function settings()
{
    // Memastikan hanya user login yang bisa akses (tambahan keamanan)
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    // AMBIL DATA TRANSAKSI MILIK USER YANG LOGIN & FILTER HANYA STATUS 'SELESAI'
    $transaksi = \App\Models\Transaksi::with(['detail.produk'])
        ->where('id_pelanggan', Auth::id())
        ->where(function($query) {
            // Mengantisipasi variasi penulisan huruf besar/kecil di database gess
            $query->where('status_pembayaran', 'selesai')
                  ->orWhere('status_pembayaran', 'SELESAI');
        })
        ->orderBy('tanggal', 'desc')
        ->get();

    // Mengarahkan ke file view dengan mengirimkan data user DAN transaksi yang sudah difilter
    return view('pelanggan.account.profile_settings', [
        'user' => Auth::user(),
        'transaksi' => $transaksi // Sekarang isinya dijamin hanya yang berstatus selesai gess
    ]);
}
}