<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Data Transaksi & Validasi Alur Pesanan') }}
        </h2>
    </x-slot>

    <style>
        .tabel-poseidon {
            table-layout: fixed !important;
            width: 100% !important;
        }
        /* Kolom data biasa kita potong biar ga ngerusak baris */
        .tabel-poseidon td.data-potong {
            text-overflow: ellipsis;
            overflow: hidden;
            white-space: nowrap;
        }
        .tabel-poseidon th, .tabel-poseidon td {
            vertical-align: middle !important;
        }
        /* FIX: Tambah warna text murni putih dan hilangkan nowrap paksa khusus tombol */
        .btn-aksi-admin {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            white-space: nowrap !important;
            width: 100% !important;
            height: 34px !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            border-radius: 4px !important;
            color: #ffffff !important; /* Kunci mati warna teks putih */
            transition: all 0.2s ease !important;
        }
    </style>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-black text-white rounded-lg shadow-md flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-white font-bold text-lg leading-none">&times;</button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    @if($transaksi->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="tabel-poseidon text-left border-collapse text-sm">
                            <thead class="border-b-2 border-black bg-gray-50">
                                <tr>
                                    <th style="width: 12%; padding: 12px 16px;">ID Pesanan</th>
                                    <th style="width: 22%; padding: 12px 16px;">Pelanggan</th>
                                    <th style="width: 15%; padding: 12px 16px;">Total Belanja</th>
                                    <th style="width: 10%; padding: 12px 16px;" class="text-center">Bukti</th>
                                    <th style="width: 15%; padding: 12px 16px;" class="text-center">Status Alur</th>
                                    <th style="width: 11%; padding: 12px 16px;" class="text-center">Rincian</th>
                                    <th style="width: 15%; padding: 12px 16px;" class="text-center">Tindakan Admin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach($transaksi as $t)
                                <tr class="hover:bg-gray-50 transition">
                                    
                                    <td style="padding: 16px;" class="font-mono font-bold text-gray-900 data-potong">
                                        #{{ str_pad($t->id_transaksi, 5, '0', STR_PAD_LEFT) }}
                                    </td>

                                    <td style="padding: 16px;" class="data-potong">
                                        <div class="font-semibold text-gray-900">
                                            {{ $t->user->name ?? 'User Terhapus' }}
                                        </div>
                                        <div class="text-[11px] text-gray-500 font-mono">
                                            {{ $t->user->email ?? '-' }}
                                        </div>
                                    </td>

                                    <td style="padding: 16px;" class="font-semibold text-gray-900 data-potong">
                                        Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                                    </td>
                                    
                                    <td style="padding: 16px;" class="text-center">
                                        @if($t->bukti_pembayaran)
                                            <a href="{{ asset('assets/img/pembayaran/' . $t->bukti_pembayaran) }}" target="_blank" class="inline-flex flex-col items-center group">
                                                <img src="{{ asset('assets/img/pembayaran/' . $t->bukti_pembayaran) }}" alt="Struk" class="w-8 h-8 object-cover rounded border border-gray-300 shadow-sm hover:scale-105 transition">
                                            </a>
                                        @else
                                            <span class="text-xs italic text-gray-400 bg-gray-100 px-2 py-0.5 rounded">Kosong</span>
                                        @endif
                                    </td>

                                    <td style="padding: 16px;" class="text-center">
                                        @if($t->status_pembayaran == 'belum_bayar')
                                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-bold uppercase rounded border border-red-200">🔴 Belum Bayar</span>
                                        @elseif($t->status_pembayaran == 'menunggu_konfirmasi')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold uppercase rounded border border-yellow-300 animate-pulse">🟡 Cek Uang</span>
                                        @elseif($t->status_pembayaran == 'dikemas')
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-bold uppercase rounded border border-blue-200">🔵 Dikemas</span>
                                        @elseif($t->status_pembayaran == 'selesai')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-bold uppercase rounded border border-green-200">🟢 Selesai</span>
                                        @endif
                                    </td>

                                    <td style="padding: 16px;" class="text-center">
                                        <button 
                                            x-data="" 
                                            x-on:click.prevent="$dispatch('open-modal', 'detail-transaksi-{{ $t->id_transaksi }}')"
                                            class="btn-aksi-admin bg-gray-200 hover:bg-gray-300 text-gray-900 cursor-pointer"
                                            style="color: #111827 !important;"
                                        >
                                            📄 Lihat
                                        </button>

                                        <x-modal name="detail-transaksi-{{ $t->id_transaksi }}" focusable>
                                            <div class="p-6 text-left" style="white-space: normal !important;">
                                                <h3 class="text-base font-bold text-gray-900 border-b pb-3 mb-4 uppercase tracking-wider">
                                                    Rincian Transaksi #{{ str_pad($t->id_transaksi, 5, '0', STR_PAD_LEFT) }}
                                                </h3>
                                                
                                                <div class="space-y-3 max-h-[60vh] overflow-y-auto">
                                                    @foreach($t->detail as $detail)
                                                    <div class="flex justify-between items-center bg-gray-50 p-3 rounded border border-gray-100">
                                                        <div>
                                                            <div class="font-bold text-gray-900">{{ $detail->produk->nama ?? 'Produk Terhapus' }}</div>
                                                            <div class="text-xs text-gray-500 font-mono mt-0.5">Qty: {{ $detail->jumlah }} x Rp {{ number_format($detail->produk->harga ?? 0, 0, ',', '.') }}</div>
                                                        </div>
                                                        <div class="font-semibold text-gray-900">
                                                            Rp {{ number_format(($detail->produk->harga ?? 0) * $detail->jumlah, 0, ',', '.') }}
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>

                                                <div class="mt-4 pt-3 border-t bg-gray-50 p-4 rounded border">
                                                    <div class="flex justify-between text-sm font-bold text-gray-900">
                                                        <span>Total Pembayaran Akhir:</span>
                                                        <span>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</span>
                                                    </div>
                                                </div>

                                                <div class="mt-6 flex justify-end gap-2 pt-3 border-t">
                                                    <button x-on:click="$dispatch('close')" class="px-4 py-2 bg-gray-200 text-gray-800 text-xs font-bold uppercase tracking-wider rounded hover:bg-gray-300 transition">
                                                        Tutup
                                                    </button>
                                                    <a href="{{ route('admin.invoice', $t->id_transaksi) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-black text-white text-xs font-bold uppercase tracking-wider rounded hover:bg-gray-800 transition shadow">
                                                        🖨️ Cetak Invoice
                                                    </a>
                                                </div>
                                            </div>
                                        </x-modal>
                                    </td>

                                    <td style="padding: 16px;" class="text-center">
                                        @if($t->status_pembayaran == 'belum_bayar')
                                            <form action="{{ route('admin.transaksi.update_status', $t->id_transaksi) }}" method="POST" style="margin: 0; display: block;">
                                                @csrf
                                                <input type="hidden" name="status" value="menunggu_konfirmasi">
                                                <button type="submit" class="btn-aksi-admin bg-black hover:bg-gray-800 text-white font-bold shadow-sm cursor-pointer">
                                                    ✓ Sudah Bayar
                                                </button>
                                            </form>
                                        
                                        @elseif($t->status_pembayaran == 'menunggu_konfirmasi')
                                            <form action="{{ route('admin.transaksi.update_status', $t->id_transaksi) }}" method="POST" style="margin: 0; display: block;">
                                                @csrf
                                                <input type="hidden" name="status" value="dikemas">
                                                <button type="submit" class="btn-aksi-admin bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-sm cursor-pointer">
                                                    📦 Kemas
                                                </button>
                                            </form>
                                        
                                        @elseif($t->status_pembayaran == 'dikemas')
                                            <form action="{{ route('admin.transaksi.update_status', $t->id_transaksi) }}" method="POST" style="margin: 0; display: block;">
                                                @csrf
                                                <input type="hidden" name="status" value="selesai">
                                                <button type="submit" class="btn-aksi-admin bg-green-600 hover:bg-green-700 text-white font-bold shadow-sm cursor-pointer">
                                                    🚚 Kirim
                                                </button>
                                            </form>
                                        
                                        @elseif($t->status_pembayaran == 'selesai')
                                            <span class="text-xs font-bold text-gray-500 tracking-wide uppercase italic">Selesai ✓</span>
                                        @endif
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg font-medium">Belum ada data transaksi masuk gess.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>