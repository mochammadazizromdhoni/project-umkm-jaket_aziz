<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Keranjang;
use App\Models\Transaksi;
use App\Models\Detail;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    public function index(Request $request) {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $search = $request->get('search');
        $selectedCategory = $request->get('category', 'all');

        $query = Produk::query();

        if ($search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('detail', 'like', "%{$search}%");
            });
        }

        if ($selectedCategory === 'discount') {
            $query->where('diskon', '>', 0);
        } elseif ($selectedCategory !== 'all') {
            $query->where('kategori', $selectedCategory);
        }

        $produk = $query->get();
        $kategori = \App\Models\Kategori::all();

        // Get latest order for countdown timer
        $latestOrder = null;
        $wishlistIds = [];
        if (Auth::check()) {
            $latestOrder = Transaksi::where('id_pelanggan', Auth::id())
                                   ->latest()
                                   ->first();
            $wishlistIds = Wishlist::where('id_pelanggan', Auth::id())
                                    ->pluck('id_produk')
                                    ->toArray();
        }

        // TAMBAHKAN LOGIKA INI:
        $wishlistCount = 0;
        if (Auth::check()) {
            $wishlistCount = Wishlist::where('id_pelanggan', Auth::id())->count();
        }

        // Masukkan 'wishlistCount' ke dalam compact
        return view('pelanggan.index', compact(
            'produk', 
            'kategori', 
            'search', 
            'selectedCategory', 
            'latestOrder', 
            'wishlistIds',
            'wishlistCount' // <--- Tambahkan ini
        ));
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return view('pelanggan.produk', compact('produk'));
    }

    // FITUR KERANJANG
    public function keranjang()
    {
        // Jika user sudah login, ambil data keranjang dari DB
        if (Auth::check()) {
            $keranjang = \App\Models\Keranjang::where('id_pelanggan', Auth::id())->get();
            return view('pelanggan.keranjang.index', compact('keranjang'));
        }

        // Jika belum login, tampilkan view keranjang saja (untuk memunculkan promo login)
        return view('pelanggan.keranjang.index');
    }

    public function tambahKeranjang(Request $request, $id) {
        // 1. Pastikan user sudah login saat hit AJAX
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silahkan login terlebih dahulu!'
            ], 401);
        }

        $produk = Produk::find($id);

        // Cek apakah produknya ada
        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan!'
            ], 404);
        }

        // Cek stok awal
        if ($produk->stok <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk habis!'
            ], 400);
        }

        // Ambil data kiriman dari JavaScript AJAX
        $ukuran = $request->input('ukuran', 'M');
        $jumlah = $request->input('jumlah', 1);

        // Cek apakah produk dengan ukuran yang sama sudah ada di keranjang user
        $existing = Keranjang::where('id_pelanggan', Auth::id())
                             ->where('id_produk', $id)
                             ->where('ukuran', $ukuran)
                             ->first();

        if ($existing) {
            $newJumlah = $existing->jumlah + $jumlah;
            if ($newJumlah > $produk->stok) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi!'
                ], 400);
            }
            $existing->update(['jumlah' => $newJumlah]);
        } else {
            if ($jumlah > $produk->stok) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi!'
                ], 400);
            }
            
            Keranjang::create([
                'id_pelanggan' => Auth::id(),
                'id_produk'    => $id,
                'jumlah'       => $jumlah,
                'ukuran'       => $ukuran,
            ]);
        }

        // Ambil total item di keranjang sekarang untuk update angka badge di navbar (Opsional)
        $totalCart = Keranjang::where('id_pelanggan', Auth::id())->count();

        // RETURN BALASAN BERUPA JSON (PENTING BAGI AJAX)
        return response()->json([
            'success' => true,
            'message' => 'Produk ditambahkan ke keranjang!',
            'totalCart' => $totalCart
        ]);
    }

    // Update jumlah di keranjang
    public function updateKeranjang(Request $request, $id) {
        $keranjang = Keranjang::findOrFail($id);

        // Pastikan keranjang milik user yang login
        if ($keranjang->id_pelanggan !== Auth::id()) {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        // Cek stok
        if ($request->jumlah > $keranjang->produk->stok) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }

        $keranjang->update(['jumlah' => $request->jumlah]);

        return redirect()->back()->with('success', 'Keranjang diperbarui!');
    }

    // Hapus item dari keranjang
    public function hapusKeranjang($id) {
        $keranjang = Keranjang::findOrFail($id);

        // Pastikan keranjang milik user yang login
        if ($keranjang->id_pelanggan !== Auth::id()) {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $keranjang->delete();

        return redirect()->back()->with('success', 'Item dihapus dari keranjang!');
    }

    // CHECKOUT BIASA DARI TOMBOL VIEW CART
    public function checkout() {
        // Menggunakan $keranjangItems supaya tidak error Undefined di view checkout
        $keranjangItems = Keranjang::where('id_pelanggan', Auth::id())->with('produk')->get();
        
        if ($keranjangItems->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Hitung total harga pasca diskon
        $total = 0;
        foreach($keranjangItems as $item) {
            if($item->produk) {
                $hargaDiskon = $item->produk->harga - ($item->produk->harga * $item->produk->diskon / 100);
                $total += $hargaDiskon * $item->jumlah;
            }
        }

        return view('pelanggan.checkout', compact('keranjangItems', 'total'));
    }

    // =========================================================================
    // 🔥 FITUR BARU: DIRECT CHECKOUT (UNTUK TOMBOL "BUY IT NOW" DI MODAL SUKSES)
    // =========================================================================
    public function checkoutDirect(Request $request, $id) {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $produk = Produk::findOrFail($id);

        // Menangkap data ukuran & jumlah yang dilempar dari form POST modal sukses
        $ukuran = $request->input('ukuran', 'M');
        $jumlah = $request->input('quantity', $request->input('jumlah', 1));

        if ($produk->stok < $jumlah) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi!');
        }

        // Membuat objek tiruan agar strukturnya sama persis dengan variabel loop $keranjangItems di blade checkout
        $itemTiruan = new \stdClass();
        $itemTiruan->produk = $produk;
        $itemTiruan->id_produk = $produk->id;
        $itemTiruan->ukuran = $ukuran; 
        $itemTiruan->jumlah = $jumlah; 

        // Bungkus objek ke dalam collection supaya bisa di-loop @foreach oleh checkout.blade.php
        $keranjangItems = collect([$itemTiruan]);

        // Hitung subtotal harga dinamis setelah dipotong diskon
        $hargaDiskon = $produk->harga - ($produk->harga * $produk->diskon / 100);
        $total = $hargaDiskon * $jumlah;

        return view('pelanggan.checkout', compact('keranjangItems', 'total'));
    }

    // PROSES SIMPAN CHECKOUT KE TRANSAKSI (SINKRONISASI ALUR STATUS)
    public function prosesCheckout(Request $request) {

        $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'metode_pembayaran' => 'required|string',
        ]);

        $keranjangItems = Keranjang::where('id_pelanggan', Auth::id())->get();

        if ($keranjangItems->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang Anda kosong.');
        }

        // Hitung total harga keseluruhan
        $total_harga = 0;
        foreach ($keranjangItems as $item) {
            if ($item->produk) {
                $hargaDiskon = $item->produk->harga - ($item->produk->harga * $item->produk->diskon / 100);
                $total_harga += $hargaDiskon * $item->jumlah;
            }
        }

        // Buat data transaksi baru (STATUS AWAL: belum_bayar BIAR DI-VERIFIKASI STEP-BY-STEP)
        $transaksi = Transaksi::create([
            'id_pelanggan' => Auth::id(),
            'tanggal' => now(),
            'total_harga' => $total_harga,
            'alamat' => $request->alamat,
            'status_pembayaran' => 'belum_bayar', 
            'telepon'           => $request->telepon,
            // <-- SEKARANG DEFAULTNYA BELUM BAYAR GESS
        ]);

        // Pindahkan item dari tabel keranjang ke tabel detail transaksi
        foreach ($keranjangItems as $item) {
            Detail::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_produk' => $item->id_produk,
                'jumlah' => $item->jumlah,
                'ukuran' => $item->ukuran,
            ]);
            $item->delete(); // Hapus item keranjang pasca checkout
        }

        // Mengarahkan langsung ke halaman panduan transfer rekening/pembayaran pembeli
        return redirect()->route('checkout.pembayaran', $transaksi->id_transaksi);
    }

    // HALAMAN REKENING PEMBAYARAN
    public function pembayaran($id) {
        $transaksi = Transaksi::where('id_pelanggan', Auth::id())->findOrFail($id);
        return view('pelanggan.pembayaran', compact('transaksi'));
    }

    // KONFIRMASI PEMBAYARAN OLEH USER (SUDAH DI-FIX DARI KOLOM GHOIB)
    public function konfirmasiBayar($id) {
        $transaksi = Transaksi::where('id_pelanggan', Auth::id())->findOrFail($id);
        
        // Pengecekan status_admin yang bikin error dilewati/dihapus gess
        $transaksi->update([
            'status_pembayaran' => 'menunggu_konfirmasi'
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Transaksi berhasil diajukan! Admin akan memverifikasi pembayaran Anda, silakan cek produk yang Anda tunggu di menu Akun.');
    }

    // --- FUNGSI PROSES TOMBOL "SUDAH DITERIMA" OLEH PELANGGAN ---
    public function konfirmasiTerima($id) {
        // Memastikan transaksi tersebut benar milik pelanggan yang sedang login
        $transaksi = Transaksi::where('id_pelanggan', Auth::id())->findOrFail($id);

        // Ubah status pembayaran menjadi 'selesai' huruf kecil sesuai database
        $transaksi->update([
            'status_pembayaran' => 'selesai'
        ]);

        return redirect()->back()->with('success', 'Terima kasih! Pesanan ini berhasil dikonfirmasi dan selesai.');
    }

    // RIWAYAT PEMESANAN
    public function riwayat() {
        $transaksi = Transaksi::where('id_pelanggan', Auth::id())
                             ->with(['user', 'detail.produk'])
                             ->orderBy('created_at', 'desc')
                             ->get();

        return view('pelanggan.riwayat', compact('transaksi'));
    }

    // CETAK INVOICE YANG SUDAH FIX AMAN DARI ERROR SUURRR
    public function cetakInvoice($id) {
        // 1. Ambil data transaksi milik user login, panggil juga relasi produknya agar efisien
        $transaksi = Transaksi::where('id_pelanggan', Auth::id())
                                  ->with(['detail.produk'])
                                  ->findOrFail($id);

        // 2. Ambil data detail transaksi sesuai codingan awal kamu
        $detail = Detail::where('id_transaksi', $id)->get();

        // 3. HITUNG SUBTOTAL RIIL (Menghitung harga setelah diskon dikali jumlah qty)
        $hitungSubtotalReal = 0;
        foreach ($detail as $d) {
            if ($d->produk) {
                // Cek apakah produk ada diskonnya atau tidak gess
                $hargaSetelahDiskon = ($d->produk->diskon > 0)
                    ? $d->produk->harga - ($d->produk->harga * $d->produk->diskon / 100)
                    : $d->produk->harga;
                    
                $hitungSubtotalReal += $hargaSetelahDiskon * $d->jumlah;
            }
        }

        // 4. Kembalikan ke view dengan menyertakan semua variabel termasuk si subtotal real gess
        return view('pelanggan.invoice', compact('transaksi', 'detail', 'hitungSubtotalReal'));
    }
}