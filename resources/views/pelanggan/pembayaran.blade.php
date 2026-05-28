<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Pesanan - POSEIDON REPRISAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Space+Grotesk:wght@400;500;700&display=swap');
        
        body { 
            background: #030508; 
            color: #f8f9fa; 
            font-family: 'Space Grotesk', sans-serif;
            overflow-x: hidden;
        }
        
        /* Brand Header Box */
        .brand-header-box {
            text-align: center;
            padding: 2.5rem 0 1rem;
        }
        .brand-logo-img {
            height: 75px; 
            object-fit: contain;
            margin-bottom: 12px;
            filter: drop-shadow(0 0 10px rgba(0, 210, 255, 0.3));
        }
        .brand-text {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.6rem; 
            letter-spacing: 5px; 
            font-weight: 900;
            color: #ffffff;
            text-transform: uppercase;
            margin: 0;
        }

        .payment-container { 
            max-width: 580px; 
            margin: 1rem auto 4rem; 
            padding: 0 20px; 
        }

        /* Card Container Styling */
        .payment-card { 
            background: linear-gradient(145deg, #090d14, #05080c);
            border: 1px solid rgba(255,255,255,0.05); 
            border-radius: 24px; 
            padding: 35px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.8), 0 0 40px rgba(0, 210, 255, 0.02); 
        }

        /* Status Alert Boxes */
        .status-box { 
            padding: 18px; 
            border-radius: 14px; 
            font-size: 0.85rem; 
            margin-bottom: 25px; 
            border: 1px solid transparent; 
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }
        .status-locked { 
            background: rgba(220, 53, 69, 0.03); 
            border-color: rgba(220, 53, 69, 0.15); 
            color: #ea868f; 
        }
        .status-ready { 
            background: rgba(25, 135, 84, 0.05); 
            border-color: rgba(25, 135, 84, 0.2); 
            color: #1a9960; 
        }
        .status-checking {
            background: rgba(255, 193, 7, 0.04);
            border-color: rgba(255, 193, 7, 0.15);
            color: #ffc107;
        }

        /* Info Invoice Row */
        .invoice-details-box {
            background: rgba(255,255,255,0.01);
            border: 1px solid rgba(255,255,255,0.04);
            border-radius: 14px;
            padding: 8px 20px;
            margin-bottom: 20px;
        }
        .invoice-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        .invoice-row:last-child {
            border-bottom: none;
        }

        /* Bank Account Box */
        .bank-box { 
            background: linear-gradient(135deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01)); 
            border: 1px solid rgba(255,255,255,0.06); 
            border-radius: 16px; 
            padding: 22px; 
            margin: 20px 0; 
        }
        .bank-badge {
            background: #ffffff;
            color: #000000;
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
        }

        /* Premium Buttons */
        .btn-confirm { 
            background: #ffffff; 
            color: #000000; 
            font-weight: 700; 
            width: 100%; 
            padding: 15px; 
            border: none; 
            border-radius: 12px; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            font-size: 0.9rem;
        }
        .btn-confirm:hover:not(:disabled) { 
            background: #e2e8f0; 
            transform: translateY(-2px); 
            box-shadow: 0 8px 20px rgba(255,255,255,0.15);
        }
        .btn-confirm:disabled { 
            background: rgba(255,255,255,0.04); 
            color: rgba(255,255,255,0.2) !important; 
            border: 1px solid rgba(255,255,255,0.02);
            cursor: not-allowed; 
            transform: none;
            box-shadow: none;
        }
        
        .text-muted-light { color: #a0aec0; }
        .font-mono-custom { font-family: 'SFMono-Regular', Consolas, monospace; }
    </style>
</head>
<body>

    <header class="container brand-header-box">
        <img src="{{ asset('assets/img/logo/poseidon.jpg') }}" alt="POSEIDON" class="brand-logo-img">
        <h1 class="brand-text">Poseidon Reprisal</h1>
    </header>

    <div class="payment-container">
        <div class="payment-card">
            
            <div class="text-center mb-4">
                <h6 class="fw-bold text-white-50 mb-1" style="letter-spacing: 2px;">INSTRUKSI TRANSFER DANA</h6>
                <p class="text-muted-light small mb-0">Selesaikan tagihan Anda tepat waktu untuk memproses pengiriman</p>
            </div>

            @if($transaksi->status_pembayaran == 'menunggu_konfirmasi')
                <div class="status-box status-checking text-center">
                    <i class="bi bi-hourglass-split me-2 fs-6"></i>
                    <strong>Menunggu Pengesahan Dana Admin</strong>
                    <span class="d-block small mt-1 text-white-50" style="text-transform: none;">Data mutasi sedang diperiksa gess. Harap tetap di halaman ini sampai dana diverifikasi masuk oleh admin.</span>
                </div>
            @elseif($transaksi->status_pembayaran == 'belum_bayar')
                <div class="status-box status-locked text-center">
                    <i class="bi bi-lock-fill me-2 fs-6"></i>
                    <strong>Menunggu Validasi Fisik Barang Oleh Admin</strong>
                    <span class="d-block small mt-1 text-white-50" style="text-transform: none;">Tombol dikunci. Admin sedang memastikan ketersediaan stok fisik produk di gudang sebelum Anda diizinkan klik bayar.</span>
                </div>
            @else
                <div class="status-box status-ready text-center">
                    <i class="bi bi-patch-check-fill me-2 fs-6"></i>
                    <strong>Pembayaran Sukses Diverifikasi</strong>
                    <span class="d-block small mt-1 text-white-50" style="text-transform: none;">Admin telah mengonfirmasi pembayaran Anda! Tombol kembali ke beranda sekarang telah diaktifkan di bawah.</span>
                </div>
            @endif

            <div class="invoice-details-box">
                <div class="invoice-row">
                    <span class="text-muted-light small">ID Transaksi</span>
                    <span class="fw-bold font-mono-custom text-white">#{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="invoice-row">
                    <span class="text-muted-light small">Total Tagihan</span>
                    <span class="fw-bold text-white fs-5 font-mono-custom">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                </div>
                <div class="invoice-row">
                    <span class="text-muted-light small">Metode</span>
                    <span class="badge bg-dark border border-secondary text-white fw-normal py-2 px-3 rounded-2" style="font-size: 0.75rem;">Transfer Bank Manual</span>
                </div>
            </div>

            <div class="bank-box">
                <span class="text-muted-light small d-block mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px; text-transform: uppercase;">Transfer Rekening Resmi Toko:</span>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="bank-badge mb-1 d-inline-block">BANK BCA</span>
                        <h4 class="mb-0 text-white font-mono-custom fw-bold fs-4" id="numRek" style="letter-spacing: 1px;">872-044-9211</h4>
                        <small class="text-muted-light">a.n. POSEIDON REPRISAL STORE</small>
                    </div>
                    <button onclick="copyToClipboard()" class="btn btn-sm btn-outline-light py-2 px-3 rounded-3" style="font-size: 0.75rem; font-weight: 500;">
                        <i class="bi bi-copy me-1"></i> Salin No
                    </button>
                </div>
            </div>

            <div class="p-0 mb-3">
                <form action="{{ route('checkout.konfirmasi_bayar', $transaksi->id_transaksi) }}" method="POST" class="mb-3">
                    @csrf
                    <button type="submit" class="btn-confirm"
                        @if($transaksi->status_pembayaran === 'belum_bayar' || $transaksi->status_pembayaran === 'menunggu_konfirmasi' || $transaksi->status_pembayaran === 'dikemas' || $transaksi->status_pembayaran === 'selesai' || $transaksi->status_pembayaran === 'lunas') disabled @endif>
                        
                        @if($transaksi->status_pembayaran == 'menunggu_konfirmasi')
                            <span class="spinner-grow spinner-grow-sm me-2 text-warning" role="status"></span> Menunggu Verifikasi Rekening oleh Admin...
                        @elseif($transaksi->status_pembayaran == 'belum_bayar')
                            <i class="bi bi-lock-fill me-2 text-danger"></i> Tombol Terkunci (Menunggu Validasi Stok Admin)
                        @elseif($transaksi->status_pembayaran === 'dikemas' || $transaksi->status_pembayaran === 'selesai' || $transaksi->status_pembayaran === 'lunas')
                            <i class="bi bi-shield-check text-success me-2"></i> Pembayaran Sukses & Terverifikasi Lunas!
                        @else
                            <i class="bi bi-wallet2 me-2"></i> Konfirmasi Saya Sudah Bayar Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        @endif
                    </button>
                </form>

                @if($transaksi->status_pembayaran === 'dikemas' || $transaksi->status_pembayaran === 'selesai' || $transaksi->status_pembayaran === 'lunas')
                    <div class="text-center mt-4 pt-3 border-top border-secondary border-opacity-25">
                        <p class="text-success small mb-3"><i class="bi bi-check-circle-fill"></i> Transaksi divalidasi. Anda aman untuk meninggalkan halaman pembayaran ini gess.</p>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-light w-100 py-3 fw-bold text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px; border-radius: 12px;">
                            <i class="bi bi-arrow-left-circle-fill me-2"></i> Kembali Ke Beranda / Lanjut Belanja
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script>
        function copyToClipboard() {
            var copyText = document.getElementById("numRek").innerText;
            navigator.clipboard.writeText(copyText.replace(/-/g, "")).then(function() {
                alert("Nomor rekening BCA berhasil disalin ke papan klip!");
            });
        }
    </script>
</body>
</html>