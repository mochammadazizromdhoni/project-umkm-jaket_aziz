<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Pesanan Selesai - POSEIDON REPRISAL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* CSS RESET & UTAMA */
        body { 
            margin: 0; 
            font-family: 'Inter', sans-serif; 
            background-color: #000000; 
            color: #ffffff; 
        }
        a { text-decoration: none; color: inherit; }

        /* NAVBAR CUSTOM */
        .custom-navbar {
            background: #000000;
            border-bottom: 1px solid #141414;
            padding: 20px 0;
        }

        .nav-container {
            max-width: 100%; 
            margin: 0;
            padding: 0 40px; 
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 30px; 
        }

        .btn-back-long {
            color: #ffffff;
            font-size: 1.6rem;
            display: inline-flex;
            align-items: center;
            transition: transform 0.2s ease, opacity 0.2s ease;
            cursor: pointer;
        }
        .btn-back-long:hover {
            opacity: 0.7;
            transform: translateX(-4px);
            color: #ffffff;
        }

        .navbar-brand-large img {
            height: 45px; 
            width: auto;
            object-fit: contain;
        }

        /* WRAPPER KONTEN UTAMA */
        .riwayat-wrapper {
            min-height: calc(100vh - 89px);
            padding: 50px 20px;
        }

        .riwayat-container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Header Styling */
        .riwayat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            border-bottom: 1px solid #1a1a1a;
            padding-bottom: 20px;
        }

        .riwayat-header p {
            color: #888888;
            font-size: 14px;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .riwayat-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            margin: 0;
        }

        .total-badge-top {
            font-size: 14px;
            color: #888888;
            background: #0a0a0a;
            border: 1px solid #1a1a1a;
            padding: 6px 16px;
            border-radius: 20px;
        }

        /* Card Transaksi Utama */
        .order-card-custom {
            background: #0a0a0a;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 35px;
        }

        /* Baris Info Atas Per Transaksi */
        .order-meta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #1a1a1a;
            padding-bottom: 15px;
            margin-bottom: 25px;
            gap: 15px;
        }

        .meta-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .order-id {
            font-weight: 700;
            color: #ffffff;
            font-size: 18px;
        }

        .order-date {
            color: #666666;
            font-size: 14px;
        }

        .meta-right-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-chip-custom {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(46, 204, 113, 0.1);
            border: 1px solid rgba(46, 204, 113, 0.3);
            color: #2ecc71;
        }

        .btn-outline-custom {
            border: 1px solid #262626;
            background: transparent;
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease-in-out;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-outline-custom:hover {
            background: #ffffff;
            color: #000000;
            border-color: #ffffff;
        }

        /* DETAILED LAYOUT GRID (2 KOLOM) */
        .order-detail-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 25px;
        }

        /* Kolom Kiri: List Produk */
        .product-list-wrapper {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .product-item-custom {
            background: #0f0f0f;
            border: 1px solid #1c1c1c;
            border-radius: 10px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .product-main-info {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .product-image-custom {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #262626;
        }

        .product-details {
            flex: 1;
        }

        .product-name {
            margin: 0 0 6px 0;
            font-weight: 600;
            color: #ffffff;
            font-size: 16px;
            line-height: 1.4;
        }

        .product-info-sub {
            margin: 0 0 8px 0;
            color: #888888;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .size-badge {
            background: #1a1a1a;
            border: 1px solid #333;
            color: #ffffff;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
        }

        .product-qty-price {
            margin: 0;
            color: #666666;
            font-size: 13px;
        }

        /* Footer Info di bawah Produk */
        .product-footer-info {
            border-top: 1px dashed #1c1c1c;
            padding-top: 15px;
            margin-top: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .product-note {
            font-size: 12px;
            color: #555555;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .subtotal-box {
            text-align: right;
        }

        .subtotal-label {
            font-size: 12px;
            color: #666666;
            margin-right: 5px;
        }

        .subtotal-item {
            font-weight: 700;
            color: #ffffff;
            font-size: 16px;
        }

        /* Kolom Kanan: Rincian Pengiriman & Billing */
        .info-sidebar-wrapper {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .info-block-box {
            background: #0f0f0f;
            border: 1px solid #1c1c1c;
            border-radius: 10px;
            padding: 20px;
        }

        .info-block-box h4 {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 15px;
            color: #666666;
            border-bottom: 1px solid #1c1c1c;
            padding-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .info-block-box p {
            margin: 0 0 6px 0;
            font-size: 13px;
            color: #cccccc;
            line-height: 1.6;
        }

        .info-block-box p:last-child {
            margin-bottom: 0;
        }

        /* Billing Row */
        .billing-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 12px;
            color: #888888;
        }

        .billing-row.total-row {
            border-top: 1px dashed #262626;
            padding-top: 14px;
            margin-top: 14px;
            font-weight: 700;
            color: #ffffff;
            font-size: 16px;
        }

        /* Empty State */
        .empty-state-box {
            border: 1px dashed #222;
            border-radius: 12px;
            padding: 60px 20px;
            text-align: center;
            background: #0a0a0a;
        }

        /* MEDIA QUERIES RESPONSIVE */
        @media (max-width: 991px) {
            .order-detail-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-container {
                padding: 0 20px;
            }
            .riwayat-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .order-meta-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            .meta-right-actions {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

    <nav class="custom-navbar">
        <div class="nav-container">
            <a href="{{ route('pelanggan.account.settings') }}#section-history" class="btn-back-long" title="Kembali">
                <i class="bi bi-arrow-left"></i>
            </a>
            <a class="navbar-brand-large" href="{{ route('pelanggan.index') }}">
                <img src="{{ asset('assets/img/logo/poseidon.jpg') }}" alt="POSEIDON REPRISAL">
            </a>
        </div>
    </nav>

    <div class="riwayat-wrapper">
        <div class="riwayat-container">
            
            @php
                // 🔥 KUNCI UTAMA FILTER: HANYA MENAMPILKAN STATUS 'SELESAI' / 'LUNAS' & MAKSIMAL BUANG ID 5
                $filteredTransaksi = $transaksi->filter(function($t) {
                    $statusCocok = strtolower($t->status_pembayaran) === 'selesai' || strtolower($t->status_pembayaran) === 'lunas';
                    return $statusCocok && $t->id_transaksi != 5;
                })->values();
            @endphp

            <div class="riwayat-header">
                <div>
                    <p>Riwayat Rinci</p>
                    <h1>Daftar Transaksi Selesai</h1>
                </div>
                <div class="total-badge-top">
                    Total pesanan selesai: {{ $filteredTransaksi->count() }}
                </div>
            </div>

            @if($filteredTransaksi->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 25px;">
                    @foreach($filteredTransaksi as $t)
                        <div class="order-card-custom">
                            
                            <div class="order-meta-row">
                                <div class="meta-left">
                                    {{-- FORMAT PENOMORAN TETAP BERURUTAN INDAH #01, #02, DST --}}
                                    <span class="order-id">#{{ sprintf('%02d', $loop->iteration) }}</span>
                                    <span class="order-date"><i class="bi bi-calendar3 me-1"></i> {{ $t->tanggal }}</span>
                                </div>
                                
                                <div class="meta-right-actions">
                                    <span class="status-chip-custom">Selesai</span>

                                    <a href="{{ route('pelanggan.cetak_invoice', $t->id_transaksi) }}" target="_blank" class="btn-outline-custom">
                                        <i class="bi bi-printer"></i> Invoice Cetak
                                    </a>
                                </div>
                            </div>

                            <div class="order-detail-grid">
                                
                                <div class="product-list-wrapper">
                                    @php $subtotalProduk = 0; @endphp
                                    @foreach($t->detail as $detail)
                                        @if($detail->produk)
                                            @php
                                                $unitPrice = ($detail->produk->diskon ?? 0) > 0
                                                    ? $detail->produk->harga - ($detail->produk->harga * $detail->produk->diskon / 100)
                                                    : $detail->produk->harga;
                                                $totalItem = $unitPrice * $detail->jumlah;
                                                $subtotalProduk += $totalItem;
                                            @endphp
                                            <div class="product-item-custom">
                                                
                                                <div class="product-main-info">
                                                    <img src="{{ asset('assets/img/produk/'.$detail->produk->poto) }}" alt="{{ $detail->produk->nama }}" class="product-image-custom">
                                                    
                                                    <div class="product-details">
                                                        <h3 class="product-name">{{ $detail->produk->nama }}</h3>
                                                        <div class="product-info-sub">
                                                            <span>{{ $detail->produk->kategori ?? 'Umum' }}</span>
                                                            <span>&bull;</span>
                                                            <span class="size-badge">UKURAN: {{ $detail->ukuran ?? 'M' }}</span>
                                                        </div>
                                                        <p class="product-qty-price">Harga Satuan: Rp {{ number_format($unitPrice, 0, ',', '.') }}</p>
                                                    </div>
                                                </div>

                                                <div class="product-footer-info">
                                                    <div class="product-note">
                                                        <i class="bi bi-info-circle"></i> Item berhasil diproses & diterima
                                                    </div>
                                                    <div class="subtotal-box">
                                                        <span class="subtotal-label">Subtotal ({{ $detail->jumlah }} produk):</span>
                                                        <span class="subtotal-item">Rp {{ number_format($totalItem, 0, ',', '.') }}</span>
                                                    </div>
                                                </div>

                                            </div>
                                        @else
                                            <div class="product-item-custom">
                                                <div class="product-main-info">
                                                    <div class="product-details">
                                                        <h3 class="product-name text-danger">[Data Produk Terhapus/Tidak Sinkron]</h3>
                                                        <p class="product-qty-price">Qty Terbeli: {{ $detail->jumlah }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <div class="info-sidebar-wrapper">
                                    
                                    <div class="info-block-box">
                                        <h4><i class="bi bi-geo-alt-fill me-2 text-secondary"></i> Informasi Pengiriman</h4>
                                        <p style="font-weight: 600; color: #ffffff; margin-bottom: 4px; font-size: 14px;">{{ $t->nama_penerima ?? Auth::user()->name }}</p>
                                        <p style="color: #666666; font-size: 12px; margin-bottom: 10px;">{{ $t->hp ?? '-' }}</p>
                                        <p style="color: #aaaaaa; font-size: 13px; line-height: 1.5;">{{ $t->alamat ?? 'Alamat tidak tertera' }}</p>
                                        
                                        @if(!empty($t->no_resi))
                                            <p style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #1c1c1c; font-size: 12px; color: #666666;">
                                                No. Resi: <span style="color: #ffffff; font-family: monospace; font-weight: bold;">{{ $t->no_resi }}</span>
                                            </p>
                                        @endif
                                    </div>

                                    <div class="info-block-box">
                                        <h4><i class="bi bi-credit-card-fill me-2 text-secondary"></i> Rincian Pembayaran</h4>
                                        
                                        <div class="billing-row">
                                            <span>Subtotal Produk</span>
                                            <span class="text-white">Rp {{ number_format($subtotalProduk, 0, ',', '.') }}</span>
                                        </div>
                                        
                                        <div class="billing-row">
                                            <span>Ongkos Kirim</span>
                                            <span class="text-white">Rp {{ number_format($t->ongkir ?? 0, 0, ',', '.') }}</span>
                                        </div>

                                        <div class="billing-row" style="font-size: 12px; color: #555555;">
                                            <span>Metode</span>
                                            <span>{{ $t->metode_pembayaran ?? 'Transfer Bank' }}</span>
                                        </div>

                                        <div class="billing-row total-row">
                                            <span>Total Bayar</span>
                                            <span style="color: #ffffff;">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                </div>

                            </div> 

                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state-box">
                    <div style="margin-bottom: 20px;">
                        <i class="bi bi-receipt-cutoff" style="font-size: 3.5rem; color: #333;"></i>
                    </div>
                    <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px; color: #fff;">Belum Ada Transaksi Selesai</h3>
                    <p style="color: #666; font-size: 14px; margin-bottom: 25px; max-width: 400px; margin-left: auto; margin-right: auto;">
                        Kamu belum memiliki riwayat transaksi lunas atau selesai gess.
                    </p>
                    <a href="{{ route('pelanggan.index') }}" style="display: inline-block; background: #ffffff; color: #000000; padding: 12px 30px; border-radius: 8px; font-weight: 700; text-decoration: none; font-size: 14px; transition: 0.3s;">
                        Mulai Belanja Sekarang
                    </a>
                </div>
            @endif

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>