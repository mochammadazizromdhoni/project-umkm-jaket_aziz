<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Admin Dashboard Poseidon') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-black overflow-hidden shadow-sm sm:rounded-lg border border-gray-800">
                    <div class="p-6 text-white text-center">
                        <div class="text-xs uppercase tracking-widest mb-2 text-gray-400 font-semibold">Total Katalog Produk</div>
                        <div class="text-4xl font-extrabold">{{ $totalProduk }}</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-black">
                    <div class="p-6 text-black text-center">
                        <div class="text-xs uppercase tracking-widest mb-2 text-gray-500 font-semibold">Produk Diskon Aktif</div>
                        <div class="text-4xl font-extrabold text-red-600">
                            {{ \App\Models\Produk::where('diskon', '>', 0)->count() }}
                        </div>
                    </div>
                </div>

                @php
                    $butuhKonfirmasi = \App\Models\Transaksi::where('status_pembayaran', 'menunggu_konfirmasi')->count();
                @endphp
                <div class="{{ $butuhKonfirmasi > 0 ? 'bg-yellow-500 border-yellow-600 animate-pulse' : 'bg-black border-gray-800' }} overflow-hidden shadow-sm sm:rounded-lg border transition-all duration-300">
                    <div class="p-6 text-center">
                        <div class="text-xs uppercase tracking-widest mb-2 {{ $butuhKonfirmasi > 0 ? 'text-black' : 'text-gray-400' }} font-bold">Butuh Konfirmasi Dana</div>
                        <div class="text-4xl font-extrabold {{ $butuhKonfirmasi > 0 ? 'text-black' : 'text-white' }}">{{ $butuhKonfirmasi }}</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6 text-black text-center">
                        <div class="text-xs uppercase tracking-widest mb-2 text-gray-500 font-semibold">Pelanggan Terdaftar</div>
                        <div class="text-4xl font-extrabold">{{ $totalPelanggan }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 mb-8">
                <div class="p-4 text-gray-900 font-bold border-b border-gray-100 uppercase tracking-wider text-xs bg-gray-50">
                    ⚡ Panel Navigasi Kendali Utama Admin
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('admin.kategori.index') }}" class="block p-4 bg-gray-50 hover:bg-black hover:text-white transition rounded-lg border border-gray-200 text-center uppercase text-xs tracking-widest font-bold shadow-sm">
                        🏷️ Kelola Kategori
                    </a>
                    <a href="{{ route('admin.produk') }}" class="block p-4 bg-gray-50 hover:bg-black hover:text-white transition rounded-lg border border-gray-200 text-center uppercase text-xs tracking-widest font-bold shadow-sm">
                        📦 Kelola Katalog Produk
                    </a>
                    <a href="{{ route('admin.transaksi') }}" class="block p-4 {{ $butuhKonfirmasi > 0 ? 'bg-yellow-400 text-black border-yellow-500 font-black' : 'bg-gray-50 hover:bg-black hover:text-white' }} transition rounded-lg border text-center uppercase text-xs tracking-widest font-bold shadow-sm">
                        💳 Validasi Transaksi ({{ $butuhKonfirmasi }})
                    </a>
                    <a href="{{ route('admin.pelanggan') }}" class="block p-4 bg-gray-50 hover:bg-black hover:text-white transition rounded-lg border border-gray-200 text-center uppercase text-xs tracking-widest font-bold shadow-sm">
                        👥 Lihat Data Pelanggan
                    </a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-4 text-gray-900 font-bold border-b border-gray-100 uppercase tracking-wider text-xs bg-gray-50">
                    📖 Alur Panduan Verifikasi Toko Poseidon Reprisal
                </div>
                <div class="p-6 space-y-4 text-sm text-gray-700 leading-relaxed">
                    <div class="flex items-start gap-3 bg-red-50 p-3 rounded border border-red-100">
                        <span class="font-bold text-red-700 min-w-[70px] uppercase text-xs tracking-wider pt-0.5">Tahap 1:</span>
                        <p>Pesanan baru masuk dari pelanggan akan otomatis berstatus <span class="bg-red-100 text-red-800 font-bold px-1.5 py-0.5 rounded text-xs">🔴 BELUM BAYAR</span> di sistem.</p>
                    </div>
                    <div class="flex items-start gap-3 bg-yellow-50 p-3 rounded border border-yellow-100">
                        <span class="font-bold text-yellow-700 min-w-[70px] uppercase text-xs tracking-wider pt-0.5">Tahap 2:</span>
                        <p>Ketika pembeli mengunggah bukti transfer, indikator dashboard akan **berkedip kuning** (<span class="bg-yellow-100 text-yellow-800 font-bold px-1.5 py-0.5 rounded text-xs"> Live Pembayaran Masuk </span>).</p>
                    </div>
                    <div class="flex items-start gap-3 bg-blue-50 p-3 rounded border border-blue-100">
                        <span class="font-bold text-blue-700 min-w-[70px] uppercase text-xs tracking-wider pt-0.5">Tahap 3:</span>
                        <p>Buka menu **Validasi Transaksi**, cek foto struk, lalu klik **Terima Uang** agar status beralih menjadi <span class="bg-blue-100 text-blue-800 font-bold px-1.5 py-0.5 rounded text-xs">🔵 DIKEMAS</span> dan stok produk berkurang otomatis.</p>
                    </div>
                    <div class="flex items-start gap-3 bg-green-50 p-3 rounded border border-green-100">
                        <span class="font-bold text-green-700 min-w-[70px] uppercase text-xs tracking-wider pt-0.5">Tahap 4:</span>
                        <p>Setelah paket dikirim, klik tombol **Selesaikan Pesanan** untuk merubah status akhir menjadi <span class="bg-green-100 text-green-800 font-bold px-1.5 py-0.5 rounded text-xs">🟢 TRANSAKSI SELESAI</span>.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>