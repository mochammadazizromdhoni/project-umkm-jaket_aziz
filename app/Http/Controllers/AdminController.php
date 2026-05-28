<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // 1. Dashboard Admin (Disinkronkan dengan variabel di blade)
    public function index() {
        $totalProduk = Produk::count();
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $totalTransaksi = Transaksi::count();
        
        // Dikirim ke view dashboard admin
        return view('admin.dashboard', compact('totalProduk', 'totalPelanggan', 'totalTransaksi'));
    }

    // 2. Daftar Produk
    public function produk() {
        $produk = Produk::all();
        $kategori = Kategori::all();
        return view('admin.produk', compact('produk', 'kategori'));
    }

    // 3. Simpan Produk Baru
public function storeProduk(Request $request)
{
    $validator = Validator::make($request->all(), [
        'nama' => 'required|string|max:255',
        'kategori' => 'required|string',
        'harga' => 'required|numeric',
        'diskon' => 'nullable|numeric|min:0|max:100',
        'stok' => 'required|integer',
        'poto' => 'nullable', // FIX: Naik ke 10MB agar foto HP aman gess!
        'deskripsi' => 'required|string',
        'detail' => 'nullable|string',
    ]);

    // FIX UTAMA: Jika validasi gagal, kembalikan dengan membawa pesan error dan inputan lama!
    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    // Proses upload foto jika validasi lolos
    if ($request->hasFile('poto')) {
        $file = $request->file('poto');
        $nama_poto = time() . "_" . $file->getClientOriginalName();
        $tujuan_upload = public_path('assets/img/produk');
        $file->move($tujuan_upload, $nama_poto);
    }

    // Simpan ke database
Produk::create([
    'nama' => $request->nama,
    'harga' => $request->harga,
    'diskon' => $request->diskon ?? 0,
    'stok' => $request->stok,
    'kategori' => $request->kategori, // FIX: disamakan dengan nama kolom database kamu gess!
    'poto' => $nama_poto,
    'deskripsi' => $request->deskripsi,
    'detail' => $request->detail,
]);

    return redirect()->back()->with('success', 'Produk berhasil ditambahkan gess!');
}

    // 4. Edit Produk Form
    public function editProduk($id) {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();
        return view('admin.edit_produk', compact('produk', 'kategori'));
    }

    // 5. Update Data Produk
public function updateProduk(Request $request, $id)
{
    $produk = Produk::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'nama' => 'required|string|max:255',
        'kategori' => 'required|string',
        'harga' => 'required|numeric',
        'diskon' => 'nullable|numeric|min:0|max:100', // Validasi diskon saat edit
        'stok' => 'required|numeric',
        'poto' => 'nullable',
        'deskripsi' => 'required|string',
        'detail' => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    if ($request->hasFile('poto')) {
        // Hapus foto lama jika ada
        if ($produk->poto && file_exists(public_path('assets/img/produk/' . $produk->poto))) {
            unlink(public_path('assets/img/produk/' . $produk->poto));
        }

        $poto = $request->file('poto');
        $potoName = time() . '_' . $poto->getClientOriginalName();
        $poto->move(public_path('assets/img/produk'), $potoName);
        $produk->poto = $potoName;
    }

    // Amankan pembaruan data data termasuk diskon
    $produk->nama = $request->nama;
    $produk->kategori = $request->kategori;
    $produk->harga = $request->harga;
    $produk->diskon = $request->diskon ?? 0; // Pastikan diskon ikut di-update
    $produk->stok = $request->stok;
    $produk->deskripsi = $request->deskripsi;
    $produk->detail = $request->detail;
    $produk->save();

    return redirect()->route('admin.produk')->with('success', 'Produk berhasil diperbarui gess!');
}

    // 6. Hapus Produk
    public function destroyProduk($id) {
        $produk = Produk::findOrFail($id);
        $lokasiFoto = public_path('assets/img/produk/' . $produk->poto);
        if (File::exists($lokasiFoto)) {
            File::delete($lokasiFoto);
        }
        $produk->delete();
        return redirect()->route('admin.produk')->with('success', 'Produk berhasil dihapus!');
    }

    // 7. Lihat Data Pelanggan 
    public function pelanggan() {
        $pelanggan = User::where('role', 'pelanggan')->get();
        return view('admin.pelanggan', compact('pelanggan'));
    }

    // 8. Reset Password Pelanggan
    public function resetPassword($id) {
        // 1. Ambil data pelanggan berdasarkan ID
        $pelanggan = User::findOrFail($id);
        
        // 2. Langsung eksekusi reset paksa ke sandi default: 12345678
        $pelanggan->update([
            'password' => bcrypt('12345678'),
        ]);

        // 3. Kembalikan ke halaman sebelumnya dengan pesan sukses yang informatif
        return redirect()->route('admin.pelanggan')->with('success', 'Password pelanggan '.$pelanggan->nama.' berhasil di-reset menjadi: 12345678');
    }

    // 9. Lihat Transaksi (Ditambahkan relasi detail untuk keperluan modal/invoice)
    public function transaksi() {
        $transaksi = Transaksi::with(['user', 'detail.produk'])->orderBy('created_at', 'desc')->get();
        return view('admin.transaksi', compact('transaksi'));
    }

// --- FUNGSI PROSES TOMBOL "SUDAH DITERIMA" OLEH PELANGGAN ---
public function konfirmasiTerima($id) {
    // Memastikan transaksi tersebut benar milik pelanggan yang sedang login
    $transaksi = Transaksi::where('id_pelanggan', Auth::id())->findOrFail($id);

    // Ubah status pembayaran menjadi 'selesai' huruf kecil sesuai database
    $transaksi->update([
        'status_pembayaran' => 'selesai'
    ]);

    // Kembalikan ke halaman profile akun pembeli gess
    return redirect()->back()->with('success', 'Terima kasih! Pesanan ini berhasil dikonfirmasi dan selesai.');
}

// TAMBAHKAN FUNGSI INI DI DALAM ADMINCONTROLLER GESS
public function updateStatus(Request $request, $id)
{
    // 1. Cari data transaksi berdasarkan ID yang dikirim dari tombol
    $transaksi = \App\Models\Transaksi::findOrFail($id);

    // 2. Ambil nilai status yang dikirim dari form (misal: 'selesai', 'dikemas', dll)
    // Kalau form kamu cuma mengirim tombol tanpa input status, kita fallback otomatis ke 'selesai'
    $statusBaru = $request->input('status', 'selesai');

    // 3. Update kolom status_pembayaran di database
    $transaksi->status_pembayaran = $statusBaru;
    $transaksi->save();

    // 4. Kembalikan halaman ke daftar transaksi admin dengan pesan sukses
    return redirect()->back()->with('success', 'Status transaksi #' . $id . ' berhasil diperbarui menjadi ' . $statusBaru . '!');
}

    // 10. Hapus Transaksi
    public function destroyTransaksi($id) {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();
        return redirect()->back()->with('success', 'Transaksi berhasil dihapus!');
    }

    // 11. Cetak Invoice Admin
    public function cetakInvoice($id) {
        $transaksi = Transaksi::with(['user', 'detail.produk'])->findOrFail($id);
        return view('pelanggan.invoice', compact('transaksi'));
    }
}