<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        /* ==========================================================================
           PREMIUM BLACK THEME - POSEIDON REPRISAL CORE DESIGN SYSTEM
           ========================================================================== */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 40px 20px;
            background-color: #000000;
            color: #ffffff;
            line-height: 1.6;
            -webkit-print-color-adjust: exact !important; 
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }
        
        .invoice-container {
            max-width: 850px;
            margin: 0 auto;
            background: #000000;
            padding: 50px;
            border-radius: 0px; /* Desain kotak tegas khas brand streetwear high-end */
            border: 1px solid #161616;
            position: relative;
        }
        
        /* BRANDING DESIGN */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid #161616;
            padding-bottom: 35px;
            margin-bottom: 35px;
        }
        
        .brand-section h1 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 4px;
            margin: 0 0 4px 0;
            color: #ffffff;
        }
        
        .brand-section p {
            margin: 0;
            font-size: 11px;
            font-weight: 600;
            color: #555555;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .invoice-meta {
            text-align: right;
        }
        
        .invoice-title {
            font-size: 36px;
            font-weight: 300;
            letter-spacing: 3px;
            margin: 0 0 8px 0;
            color: #ffffff;
            text-transform: uppercase;
            line-height: 1;
        }
        
        .meta-row {
            font-size: 13px;
            color: #888888;
            line-height: 1.8;
        }
        
        .meta-row strong {
            color: #ffffff;
            font-weight: 600;
        }

        /* LIVE STATUS BADGE CUSTOM */
        .invoice-status-badge {
            display: inline-block;
            padding: 5px 14px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 15px;
        }
        .status-lunas { background: rgba(46, 204, 113, 0.1); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.2); }
        .status-proses { background: rgba(241, 196, 15, 0.1); color: #f1c40f; border: 1px solid rgba(241, 196, 15, 0.2); }
        .status-konfirmasi { background: rgba(52, 152, 219, 0.1); color: #3498db; border: 1px solid rgba(52, 152, 219, 0.2); }
        
        /* INFORMATION BLOCKS */
        .invoice-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 45px;
        }
        
        .info-block h3 {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #444444;
            margin: 0 0 14px 0;
            border-bottom: 1px solid #161616;
            padding-bottom: 8px;
        }
        
        .info-block p {
            margin: 0 0 6px 0;
            font-size: 13px;
            color: #888888;
        }
        
        .info-block p strong {
            color: #ffffff;
            font-weight: 500;
        }
        
        /* TABLE PRODUCTS PREMIUM */
        .invoice-table-wrapper {
            margin-bottom: 40px;
        }
        
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        
        .invoice-table th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #444444;
            padding: 14px 10px;
            border-bottom: 1px solid #161616;
        }
        
        .invoice-table td {
            padding: 20px 10px;
            font-size: 13px;
            border-bottom: 1px solid #111111;
            color: #aaaaaa;
            vertical-align: middle;
        }
        
        .invoice-table td strong {
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
        }
        
        .product-meta-desc {
            font-size: 12px;
            color: #555555;
            margin-top: 5px;
        }
        
        /* SUMMARY CONTAINER */
        .pricing-summary-block {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 60px;
        }
        
        .summary-box {
            width: 320px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #666666;
            margin-bottom: 12px;
        }
        
        .summary-row.grand-total {
            border-top: 1px solid #161616;
            padding-top: 16px;
            margin-top: 16px;
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.5px;
        }
        
        /* FOOTER BRANDING */
        .invoice-footer {
            border-top: 1px solid #161616;
            padding-top: 35px;
            text-align: center;
            font-size: 11px;
            color: #333333;
            line-height: 1.8;
        }
        
        .thanks-msg {
            font-size: 12px;
            font-weight: 700;
            color: #666666;
            margin: 0 0 12px 0;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        /* UTILITY ACTION BAR */
        .print-floating-action-bar {
            max-width: 850px;
            margin: 0 auto 25px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-utility-back {
            color: #666666;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-utility-back:hover { color: #ffffff; }
        
        .btn-premium-print {
            background-color: #ffffff;
            color: #000000;
            border: none;
            padding: 12px 26px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 0px; /* Kotak solid premium */
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s ease;
        }
        
        .btn-premium-print:hover {
            background-color: #cccccc;
        }

        /* FORCE BLACK DESIGN SYSTEM DURING PRINT / PDF SAVE */
        @media print {
            body {
                background-color: #000000 !important;
                color: #ffffff !important;
                padding: 0 !important;
            }
            .invoice-container {
                border: none !important;
                background: #000000 !important;
                padding: 0 !important;
                width: 100% !important;
            }
            .print-floating-action-bar {
                display: none !important;
            }
            /* Memaksa background color & borders gelap tidak dihancurkan oleh browser */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

    <div class="print-floating-action-bar">
        {{-- SINKRONISASI ROUTE SEBELUMNYA --}}
        <a href="{{ route('pelanggan.account.settings') }}#section-history" class="btn-utility-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat Pesanan
        </a>
        <button class="btn-premium-print" onclick="window.print();">
            <i class="bi bi-printer-fill"></i> Cetak Dokumen / Simpan PDF
        </button>
    </div>

    <div class="invoice-container">
        
        <div class="invoice-header">
            <div class="brand-section">
                <h1>POSEIDON REPRISAL</h1>
                <p>E-Commerce Official Goods Invoice</p>
            </div>
            
            <div class="invoice-meta">
                <div class="invoice-title">Invoice</div>
                <div class="meta-row">
                    Nomor: <strong>#{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</strong><br>
                    Tanggal Pembelian: <strong>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d F Y') }}</strong>
                </div>
                
                @if($transaksi->status_pembayaran == 'lunas' || $transaksi->status_pembayaran == 'selesai')
                    <div class="invoice-status-badge status-lunas">Lunas / Selesai</div>
                @elseif($transaksi->status_pembayaran == 'menunggu_konfirmasi')
                    <div class="invoice-status-badge status-konfirmasi">Menunggu Validasi Dana</div>
                @else
                    <div class="invoice-status-badge status-proses">Proses Transaksi</div>
                @endif
            </div>
        </div>
        
        <div class="invoice-info-grid">
            <div class="info-block">
                <h3>Penerima Pesanan (Ship To)</h3>
                <p>Nama: <strong>{{ $transaksi->nama_penerima ?? Auth::user()->name }}</strong></p>
                <p>Telepon: {{ $transaksi->telepon ?? '-' }}</p>
                <p>Alamat Pengiriman:</p>
                <p style="white-space: pre-line; line-height: 1.5; color: #aaaaaa; margin-top: 4px;">{{ $transaksi->alamat }}</p>
            </div>
            
            <div class="info-block">
                <h3>Detail Metode Pembayaran</h3>
                <p>Metode Terpilih: <strong>{{ strtoupper($transaksi->metode_pembayaran ?? 'Transfer Bank') }}</strong></p>
                <p>Status Verifikasi: 
                    @if($transaksi->status_pembayaran == 'lunas' || $transaksi->status_pembayaran == 'selesai')
                        <strong style="color: #2ecc71;">Terverifikasi Komplit</strong>
                    @elseif($transaksi->status_pembayaran == 'menunggu_konfirmasi')
                        <strong style="color: #3498db;">Dana Sedang Ditinjau Admin</strong>
                    @else
                        <strong style="color: #f1c40f;">Menunggu Transfer</strong>
                    @endif
                </p>
            </div>
        </div>
        
        <div class="invoice-table-wrapper">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th style="width: 55%;">Deskripsi Item Produk</th>
                        <th style="width: 15%; text-align: center;">Ukuran</th>
                        <th style="width: 10%; text-align: center;">Jumlah</th>
                        <th style="width: 20%; text-align: right;">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi->detail as $item)
                        @if($item->produk)
                            @php
                                $hargaSatuanReal = ($item->produk->diskon ?? 0) > 0 
                                    ? $item->produk->harga - ($item->produk->harga * $item->produk->diskon / 100) 
                                    : $item->produk->harga;
                                $subtotalBarang = $hargaSatuanReal * $item->jumlah;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $item->produk->nama }}</strong>
                                    <div class="product-meta-desc">
                                        Harga Satuan: Rp {{ number_format($hargaSatuanReal, 0, ',', '.') }}
                                        @if($item->produk->diskon > 0)
                                            <span style="color: #f1c40f; font-size: 11px; margin-left: 5px;">(Diskon {{ $item->produk->diskon }}%)</span>
                                        @endif
                                    </div>
                                </td>
                                <td style="text-align: center; font-weight: 600;">{{ $item->ukuran ?? 'M' }}</td>
                                <td style="text-align: center;">{{ $item->jumlah }}</td>
                                <td style="text-align: right; color: #ffffff; font-weight: 600;">Rp {{ number_format($subtotalBarang, 0, ',', '.') }}</td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="4" style="color: #e74c3c;">[Data Produk Tidak Sinkron / Telah Dihapus]</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="pricing-summary-block">
            <div class="summary-box">
                <div class="summary-row">
                    <span>Subtotal Belanja</span>
                    <span style="color: #ffffff; font-weight: 500;">Rp {{ number_format($hitungSubtotalReal ?? $transaksi->total_harga - ($transaksi->ongkir ?? 0), 0, ',', '.') }}</span>
                </div>
                
                <div class="summary-row">
                    <span>Biaya Pengiriman (Ongkir)</span>
                    <span style="color: #ffffff; font-weight: 500;">{{ ($transaksi->ongkir == 0 || empty($transaksi->ongkir)) ? 'Gratis Ongkir' : 'Rp '.number_format($transaksi->ongkir, 0, ',', '.') }}</span>
                </div>
                
                <div class="summary-row grand-total">
                    <span>Total Dibayar</span>
                    <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="invoice-footer">
            <p class="thanks-msg">Thank You For Your Loyalty Product Selection.</p>
            <p>Segala bentuk komplain wajib menyertakan video unboxing paket saat pertama kali membuka.</p>
            <p>Invoice elektronik ini sah diproses oleh sistem komputer POSEIDON REPRISAL pada {{ now()->format('d/m/Y H:i:s') }} WIB.</p>
        </div>
        
    </div>

    <script>
        if (window.location.search.includes('print=1')) {
            window.print();
        }
    </script>
</body>
</html>