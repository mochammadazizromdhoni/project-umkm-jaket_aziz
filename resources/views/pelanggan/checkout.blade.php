<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - POSEIDON REPRISAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #05070d; color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .navbar { background: rgba(5, 7, 13, 0.95); border-bottom: 1px solid rgba(255,255,255,0.08); }
        .navbar-brand img { height: 32px; }
        .checkout-header { padding: 2rem 0 1rem; }
        .summary-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 25px; }
        .form-control, .form-select { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 8px; padding: 12px 16px; }
        .form-control:focus, .form-select:focus { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.2); color: #fff; box-shadow: none; }
        .form-label { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: #a0aec0; margin-bottom: 8px; font-weight: 500; }
        .btn-order { background: #fff; color: #000; font-weight: 700; border: none; border-radius: 8px; padding: 14px; width: 100%; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease; }
        .btn-order:hover { background: #e2e8f0; transform: translateY(-2px); }
        .product-item { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .product-item:last-child { border-bottom: none; }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); }
        .text-muted-light { color: #a0aec0; }
        .border-white-10 { border-color: rgba(255,255,255,0.08) !important; }
        .payment-option-card { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; padding: 16px; display: flex; align-items: center; cursor: pointer; transition: 0.2s; }
        .payment-option-card:hover { background: rgba(255,255,255,0.04); border-color: rgba(255,255,255,0.15); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container justify-content-center">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('pelanggan.index') }}">
                <span class="fw-black tracking-widest text-white ms-2" style="font-size: 1.2rem; letter-spacing: 4px; font-weight: 900;">POSEIDON REPRISAL</span>
            </a>
        </div>
    </nav>

    <main class="container mb-5">
        <div class="row checkout-header">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('keranjang.index') }}" class="text-muted-light text-decoration-none small">Keranjang</a></li>
                        <li class="breadcrumb-item active text-white small" aria-current="page">Maklumat Pengiriman</li>
                    </ol>
                </nav>
                <h1 class="fw-bold h3 text-white">CHECKOUT PESANAN</h1>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger bg-danger text-white border-0 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            </div>
        @endif

        <form action="{{ route('checkout.proses') }}" method="POST">
            @csrf
            <div class="row g-4">
                
                <div class="col-lg-7">
                    <div class="pe-lg-3">
                        <h5 class="fw-bold text-white mb-4"><i class="bi bi-geo-alt me-2 text-muted-light"></i>MAKLUMAT PENGIRIMAN</h5>
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Nama Lengkap Penerima</label>
                                <input type="text" name="nama_penerima" class="form-control" value="{{ Auth::user()->name }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Nombor Telepon / WhatsApp</label>
                                <input type="text" name="telepon" class="form-control" placeholder="Contoh: 081234567890" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Alamat Penghantaran Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="4" placeholder="Sila masukkan nama jalan, nombor rumah, RT/RW, mukim, daerah, negeri & poskod dengan lengkap." required></textarea>
                            </div>
                        </div>

                        <h5 class="fw-bold text-white mt-5 mb-4"><i class="bi bi-credit-card me-2 text-muted-light"></i>KAEDAH PEMBAYARAN</h5>
                        <div class="payment-option-card">
                            <input class="form-check-input bg-black border-secondary" type="radio" name="metode_pembayaran" value="Transfer Bank" id="payManual" checked style="width: 18px; height: 18px;">
                            <label class="form-check-label ms-3 text-white" for="payManual">
                                <span class="d-block fw-bold fs-6">Transfer Bank Manual (Pengesahan Admin)</span>
                                <span class="d-block text-muted-light small mt-0.5">Sistem akan memaparkan nombor akaun bank setelah butang tempahan ditekan.</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="summary-card sticky-top" style="top: 100px; z-index: 10;">
                        <h5 class="fw-bold text-white mb-4 border-bottom border-white-10 pb-2">RINGKASAN ITEM</h5>
                        
                        <div class="product-list overflow-auto" style="max-height: 280px; padding-right: 5px;">
                            @foreach($keranjangItems as $item)
                                @if($item->produk)
                                    <div class="product-item">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ asset('assets/img/produk/' . ($item->produk->poto ?? 'default.jpg')) }}" class="product-img" alt="{{ $item->produk->nama }}">
                                            <div>
                                                <h6 class="mb-0 text-white fw-medium text-truncate" style="max-width: 200px;">{{ $item->produk->nama }}</h6>
                                                <small class="text-muted-light">Size: {{ $item->ukuran }} &bull; Kuantiti: {{ $item->jumlah }}x</small>
                                            </div>
                                        </div>
                                        <div>
                                            @php
                                                $hargaDiskon = $item->produk->harga - ($item->produk->harga * $item->produk->diskon / 100);
                                            @endphp
                                            <span class="fw-bold text-white text-end d-block">Rp {{ number_format($hargaDiskon * $item->jumlah, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="border-top border-white-10 pt-4 mt-4">
                            <div class="d-flex justify-content-between mb-2 text-muted-light">
                                <span>Subtotal Belanja</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-muted-light">
                                <span>Biaya Kirim (Ongkir)</span>
                                <span class="text-success fw-medium">Gratis Ongkir</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold fs-5 mt-3 pt-2 border-top border-white-10 text-white">
                                <span>Total Estimasi</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn-order">
                                Ajukan Pembuatan Transaksi
                            </button>
                        </div>

                        <div class="mt-4 text-center text-muted-light small" style="font-size: 0.8rem;">
                            <i class="bi bi-info-circle me-1"></i> Setelah menekan tombol, sistem admin kami akan memvalidasi ketersediaan stok fisik barang sebelum Anda melakukan transfer dana pada halaman instruksi rekening selanjutnya.
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>