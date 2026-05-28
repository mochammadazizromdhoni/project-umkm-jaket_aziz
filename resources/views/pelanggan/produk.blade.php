<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
        /* Base Styling & Dark Mode Background */
        .product-detail-wrapper {
            background: #121212; 
            color: #ffffff; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            min-height: 100vh;
            padding-bottom: 60px;
        }

        /* Container melar maksimal 1024px */
        .custom-container {
            max-width: 1024px; 
            margin: 0 auto;
            padding: 0 24px;
        }
        
        /* SISI KIRI: Pengaturan Gambar & Deskripsi */
        .product-image-container {
            background: #1a1a1a;
            border-radius: 4px;
            overflow: hidden;
            width: 100%;
        }
        .product-image-container img {
            width: 100%;
            height: auto;
            object-fit: cover;
            display: block;
        }
        .product-description-text {
            color: #ffffff; /* Menggunakan putih bersih agar deskripsi utama terbaca jelas */
            font-size: 0.88rem;
            line-height: 1.6;
            margin-top: 20px;
        }
        .delivery-box {
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            padding: 14px;
            background: rgba(255, 255, 255, 0.01);
        }

        /* SISI KANAN: Detail Informasi Produk & Pembelian */
        .badge-preorder {
            background: #990000;
            color: #ffffff;
            font-size: 0.7rem;
            text-transform: uppercase;
            font-weight: 700;
            padding: 3px 6px;
            border-radius: 2px;
            display: inline-block;
        }
        .product-title {
            font-size: 1.75rem; 
            font-weight: 500;
            letter-spacing: -0.3px;
            line-height: 1.25;
            color: #ffffff;
        }
        .product-price {
            font-size: 1.25rem;
            font-weight: 400;
            color: #ffffff;
        }

        /* Navigasi Ukuran / Size Pill */
        .size-pill {
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: transparent;
            color: #ffffff;
            min-width: 60px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: all 0.2s ease;
            font-size: 0.85rem;
            cursor: pointer;
        }
        .size-pill:hover {
            border-color: #ffffff;
            color: #ffffff;
        }
        .size-pill.active {
            border-color: #ffffff !important;
            background: #ffffff !important;
            color: #000000 !important;
            font-weight: bold;
        }

        /* Tombol Wishlist Hati */
        .btn-wishlist {
            background: transparent;
            border: none;
            color: #ffffff;
            font-size: 1.2rem;
            padding: 0;
            cursor: pointer;
            transition: color 0.2s ease, transform 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-wishlist:hover {
            color: #ff4d4d;
            transform: scale(1.1);
        }
        .btn-wishlist.text-danger:hover {
            color: #ff3333 !important;
        }

        /* Input Pembatas Jumlah (Quantity) */
        .qty-container {
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            max-width: 110px;
            height: 38px;
        }
        .qty-btn {
            background: transparent;
            border: none;
            color: #ffffff;
            width: 35px;
            height: 100%;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .qty-input {
            font-size: 16px; 
            line-height: normal;
            padding: 0; 
            text-align: center; 
            background: transparent;     
            color: #ffffff;           
            border: none;              
            outline: none;             
            width: 100%;                
        }

        /* Desain Tombol Aksi */
        .btn-action-outline {
            border: 1px solid #ffffff;
            background: transparent;
            color: #ffffff;
            border-radius: 4px;
            padding: 12px;
            font-weight: 500;
            width: 100%;
            transition: 0.2s;
            font-size: 0.9rem;
        }
        .btn-action-outline:hover {
            background: rgba(255, 255, 255, 0.08);
        }
        .btn-action-solid {
            background: #444444;
            border: 1px solid #444444;
            color: #ffffff;
            border-radius: 4px;
            padding: 12px;
            font-weight: 500;
            width: 100%;
            transition: 0.2s;
            font-size: 0.9rem;
        }
        .btn-action-solid:hover {
            background: #555555;
            border-color: #555555;
        }

        /* BAGIAN BAWAH: Produk Rekomendasi */
        .recommendation-title {
            font-size: 1.1rem;
            font-weight: 500;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            letter-spacing: -0.2px;
        }
        .recent-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
            margin-top: 20px;
        }
        .recent-card {
            display: block;
            text-decoration: none;
            cursor: pointer;
        }
        .recent-img-container {
            background: #1a1a1a;
            border-radius: 6px;
            position: relative;
            overflow: hidden;
            width: 100%;
            aspect-ratio: 1 / 1;
        }
        .recent-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .add-to-cart-icon {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: #ffffff;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000000;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            transition: transform 0.2s ease, background-color 0.2s ease;
            z-index: 5;
        }

        /* ======================================================== */
        /* STYLING MODAL ADD TO CART & SUCCESS - TEMA HITAM PEKAT   */
        /* ======================================================== */
        .custom-cart-modal .modal-content {
            background-color: #0a0a0a !important; /* Latar belakang hitam pekat */
            color: #ffffff !important; 
            border-radius: 16px !important;
            border: 1px solid #222222; 
            padding: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
        }
        .custom-cart-modal .modal-header {
            border-bottom: none;
            padding-bottom: 5px;
        }
        .custom-cart-modal .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #ffffff; 
        }
        .custom-cart-modal .btn-close {
            filter: invert(1); 
            opacity: 0.8;
        }
        .custom-cart-modal .btn-close:hover {
            opacity: 1;
        }
        
        /* Box Info Preview Produk di Dalam Modal */
        .product-preview-box {
            background-color: #161616; 
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #262626;
        }
        .product-preview-img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* FIX UTAMA: Mengatasi tulisan nama produk yang tidak kelihatan di foto ke-4 */
        .product-preview-title {
            font-size: 0.9rem;
            font-weight: 500;
            color: #ffffff !important; /* Diubah menjadi putih bersih agar sangat kontras */
            line-height: 1.4;
        }

        /* FIX TAMBAHAN: Memaksa semua teks teks kecil/pendukung di dalam modal agar berwarna terang */
        .custom-cart-modal h5,
        .custom-cart-modal h6, 
        .custom-cart-modal p,
        .custom-cart-modal span,
        .custom-cart-modal .text-muted {
            color: #f0f0f0 !important; /* Menggunakan abu-abu sangat terang mendekati putih */
        }
        
        /* Pilihan Ukuran di Dalam Modal */
        .modal-size-pill {
            border: 1px solid #333333; 
            background: #161616;
            color: #ffffff;
            min-width: 55px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .modal-size-pill:hover {
            border-color: #ffffff;
            background: #222222;
        }
        .modal-size-pill.active {
            border-color: #ffffff !important;
            background: #ffffff !important; 
            color: #000000 !important; 
            font-weight: 600;
        }

        /* Container Pengatur Jumlah (Quantity) Modal */
        .modal-qty-container {
            border: 1px solid #333333;
            border-radius: 6px;
            max-width: 130px;
            height: 38px;
            background: #161616;
        }
        .modal-qty-btn {
            background: transparent;
            border: none;
            color: #ffffff; 
            width: 40px;
            height: 100%;
            font-size: 1.1rem;
            cursor: pointer;
        }
        .modal-qty-btn:hover {
            background: #262626;
        }
        .modal-qty-input {
            background: #0a0a0a;
            border-left: 1px solid #333333;
            border-right: 1px solid #333333;
            border-top: none;
            border-bottom: none;
            color: #ffffff; 
            text-align: center;
            width: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            outline: none;
        }

        /* Tombol Konfirmasi Add to Cart Utama */
        .btn-modal-submit {
            background-color: #ffffff; 
            color: #000000; 
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background 0.2s;
            cursor: pointer;
        }
        .btn-modal-submit:hover {
            background-color: #cccccc;
        }

        /* --- Style Khusus Modal Sukses (Foto ke-2) --- */
        .btn-success-view {
            background: #161616;
            color: #ffffff;
            border: 1px solid #333333;
            border-radius: 20px;
            padding: 8px 22px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-success-view:hover {
            background: #262626;
            border-color: #555555;
        }
        
        .btn-success-buy {
            background: #ffffff; 
            color: #000000; 
            border: none;
            border-radius: 20px;
            padding: 8px 22px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-success-buy:hover {
            background: #cccccc;
        }

        @media (max-width: 768px) {
            .recent-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }
        }
    </style>

    <div class="product-detail-wrapper">
        <section class="py-4">
            <div class="custom-container">
                
                <div class="row gx-lg-5 gy-4">
                    <div class="col-md-6 col-lg-7">
                        <div class="product-image-container">
                            <img src="{{ asset('assets/img/produk/'.$produk->poto) }}" alt="{{ $produk->nama }}">
                        </div>
                        
                        <div>
                            <p>{{ $produk->description }}</p>           
                        </div>

                        <div class="delivery-box mt-4">
                            <h5 class="fw-bold mb-3 pb-2 text-uppercase tracking-wider" style="border-bottom: 1px solid #2d2e30; font-size: 0.9rem; color: #a0a0a0;">
                            Deskripsi Produk
                            </h5>
                        
                            <div class="product-description lh-lg" style="color: #e0e0e0; font-size: 0.95rem;">
                                {!! nl2br(e($produk->deskripsi)) !!}
                            </div>
                        </div>

                        <div class="delivery-box mt-4">
                            <h5 class="fw-bold mb-3 pb-2 text-uppercase tracking-wider" style="border-bottom: 1px solid #2d2e30; font-size: 0.9rem; color: #a0a0a0;">
                            Detail Produk
                            </h5>
                        
                            <div class="product-description lh-lg" style="color: #e0e0e0; font-size: 0.95rem;">
                                {!! nl2br(e($produk->detail)) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-5">
                        <div class="mb-2">
                            <span class="badge badge-preorder">Pre Order</span>
                        </div>
                        
                        <h1 class="product-title mb-2">{{ $produk->nama }}</h1>
                        
                        <div class="product-price mb-4">
                            @if($produk->diskon > 0)
                                <span class="text-white me-2">Rp {{ number_format($produk->harga - ($produk->harga * $produk->diskon / 100), 0, ',', '.') }}</span>
                                <span class="text-muted text-decoration-line-through fs-6">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                            @else
                                <span>Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-white-50">Size</span>
                                
                                @if(Auth::check() && Auth::user()->role === 'pelanggan')
                                    @php
                                        $sudahWishlist = \App\Models\Wishlist::where('id_pelanggan', Auth::id())
                                                                            ->where('id_produk', $produk->id)
                                                                            ->exists();
                                    @endphp

                                    @if($sudahWishlist)
                                        <form action="{{ route('wishlist.remove', $produk->id) }}" method="POST" class="m-0">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-wishlist text-danger"><i class="bi bi-heart-fill"></i></button>
                                        </form>
                                    @else
                                        <form action="{{ route('wishlist.add', $produk->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn-wishlist"><i class="bi bi-heart"></i></button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn-wishlist"><i class="bi bi-heart"></i></a>
                                @endif
                            </div>
                            
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(['S','M','L','XL','XXL'] as $size)
                                    <label class="size-pill" for="size-{{ $size }}">
                                        <input type="radio" class="d-none" name="ukuran" id="size-{{ $size }}" value="{{ $size }}" {{ $size === 'M' ? 'checked' : '' }}>
                                        {{ $size }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-4">
                            <span class="small text-white-50 d-block mb-2">Quantity</span>
                            <div class="qty-container d-flex align-items-center justify-content-between">
                                <button type="button" class="qty-btn" id="btn-minus">&minus;</button>
                                <input id="qty-input" type="number" min="1" max="{{ $produk->stok }}" value="1" class="qty-input">
                                <button type="button" class="qty-btn" id="btn-plus">&plus;</button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <span class="small text-white-50">Stock: {{ $produk->stok }} items</span>
                        </div>

                        <div class="pt-2">
                            @if(Auth::check() && Auth::user()->role === 'pelanggan')
                                <button type="button" class="btn-action-outline mb-2" 
                                        onclick="openQuickAddModal('{{ $produk->id }}', '{{ $produk->nama }}', '{{ asset('assets/img/produk/'.$produk->poto) }}', '{{ $produk->stok }}', '{{ $produk->harga }}')">
                                    Add to Cart
                                </button>

                                <form action="{{ route('checkout.direct', $produk->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="ukuran" id="form-ukuran-buy" value="M">
                                    <input type="hidden" name="jumlah" id="form-jumlah-buy" value="1">
                                    <button type="submit" class="btn-action-solid">Buy It Now</button>
                                </form>
                            @elseif(Auth::check() && Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light w-100 py-2">Dashboard Admin</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-light w-100 py-2.5 fw-bold">Login to Purchase</a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col-12">
                        <h2 class="recommendation-title mb-3">Recently Ordered</h2>
                    </div>
                </div>   
                
                <div class="recent-grid">
                    @php $recent = \App\Models\Produk::latest()->take(5)->get(); @endphp
                    @foreach($recent as $p)
                    <div class="recent-card" style="color: inherit; text-decoration: none;">
                        <div class="recent-img-container" onclick="window.location.href='{{ route('pelanggan.produk.show', $p->id) }}'">
                            <img src="{{ asset('assets/img/produk/' . $p->poto) }}" class="recent-img" alt="{{ $p->nama }}">
                            
                            <button type="button" class="add-to-cart-icon" title="Quick Add" 
                                    onclick="event.stopPropagation(); openQuickAddModal('{{ $p->id }}', '{{ $p->nama }}', '{{ asset('assets/img/produk/' . $p->poto) }}', '{{ $p->stok }}', '{{ $p->harga }}')">
                                <i class="bi bi-bag-plus" style="font-size: 15px;"></i>
                            </button>
                        </div>
                        <p style="font-size: 13px; color: #fff; margin: 12px 0 4px;">{{ $p->nama }}</p>
                        <p style="font-size: 13px; color: #777; font-weight: 500; margin: 0;">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <div class="modal fade custom-cart-modal" id="quickAddModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content">
                <div class="modal-header align-items-center">
                    <h5 class="modal-title">Add to Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-1">
                    <div class="product-preview-box d-flex align-items-center gap-3 mb-4">
                        <img id="modal-product-img" src="" class="product-preview-img" alt="Preview">
                        <div class="product-preview-title" id="modal-product-title">Nama Produk</div>
                    </div>

@if(Auth::check() && Auth::user()->role === 'pelanggan')
    <form id="modal-cart-form" onsubmit="submitCartFormAjax(event)">
        @csrf
        <div class="mb-4">
            <span class="d-block small text-muted mb-2" style="font-weight: 500;">Size</span>
            <div class="d-flex flex-wrap gap-2">
                @foreach(['S','M','L','XL','XXL'] as $mSize)
                    <label class="modal-size-pill" for="modal-size-{{ $mSize }}">
                        <input type="radio" class="d-none" name="ukuran" id="modal-size-{{ $mSize }}" value="{{ $mSize }}">
                        {{ $mSize }}
                    </label>
                @endforeach
            </div>
        </div>

                            <div class="mb-4 d-flex flex-column align-items-center">
                                <div class="modal-qty-container d-flex align-items-center justify-content-between mb-3">
                                    <button type="button" class="modal-qty-btn" id="modal-btn-minus" onclick="adjustModalQty(-1)">&minus;</button>
                                    <input name="jumlah" id="modal-qty-input" type="number" min="1" value="1" class="modal-qty-input">
                                    <button type="button" class="modal-qty-btn" id="modal-btn-plus" onclick="adjustModalQty(1)">&plus;</button>
                                </div>
                            </div>

                            <button type="submit" class="btn-modal-submit">Add to Cart</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade custom-cart-modal" id="successCartModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 650px;">
            <div class="modal-content" style="padding: 20px;">
                <div class="modal-header align-items-center" style="padding-bottom: 15px;">
                    <h5 class="modal-title" style="font-size: 1.4rem;"><i class="bi bi-check-circle-fill text-success me-2"></i>Product Added to Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="product-preview-box d-flex align-items-center justify-content-between gap-3 p-3 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <img id="success-product-img" src="" class="product-preview-img" alt="Preview" style="width:70px; height:70px;">
                            <div>
                                <div class="product-preview-title fw-bold text-dark mb-1" id="success-product-title">Nama</div>
                                <div class="small text-muted" id="success-product-meta">Rp 0 • 1 items - XL</div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('keranjang.index') }}" class="btn-success-view">View Cart</a>
<form id="success-direct-checkout" action="" method="POST" class="w-100 m-0">
    @csrf
    <input type="hidden" id="success-form-ukuran" name="ukuran" value="">
    <input type="hidden" id="success-form-jumlah" name="quantity" value=""> 
    
    <button type="submit" class="btn-buy-now w-100">Buy It Now</button>
</form>
                        </div>
                    </div>

                    <div class="mt-2">
                        <h6 class="text-muted small fw-bold text-uppercase mb-3">From your wishlist</h6>
                        <div class="d-flex gap-3">
                            <div style="max-width: 130px;">
                                <div class="recent-img-container" style="border-radius: 8px;">
                                    <img src="{{ asset('assets/img/produk/'.$produk->poto) }}" class="recent-img" alt="Wishlist">
                                    <span class="badge position-absolute top-0 start-0 m-2" style="background:#900; font-size:10px;">Pre Order</span>
                                </div>
                                <div class="small fw-semibold mt-2 text-truncate text-dark">{{ $produk->nama }}</div>
                                <div class="small text-muted">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// --- DATA STATE GLOBAL ---
let currentProductPrice = 0;
let currentProductId = '';
let modalMaxStock = 99;
let mainBsModal = null;
let successBsModal = null;

// --- MANAJEMEN HALAMAN UTAMA ---
const sizeInputs = document.querySelectorAll('input[name="ukuran"]:not([id^="modal-"])');
const formSizeBuy = document.getElementById('form-ukuran-buy');
const qtyInput = document.getElementById('qty-input');
const formQtyBuy = document.getElementById('form-jumlah-buy');
const btnMinus = document.getElementById('btn-minus');
const btnPlus = document.getElementById('btn-plus');
const maxStok = parseInt("{{ $produk->stok }}") || 99;

sizeInputs.forEach(input => {
    if(input.checked) input.closest('.size-pill').classList.add('active');
    input.addEventListener('change', () => {
        if (formSizeBuy) formSizeBuy.value = input.value;
        document.querySelectorAll('.size-pill').forEach(pill => pill.classList.remove('active'));
        input.closest('.size-pill').classList.add('active');
    });
});

if (qtyInput) {
    qtyInput.addEventListener('input', () => {
        let value = parseInt(qtyInput.value) || 1;
        value = Math.max(1, Math.min(maxStok, value));
        qtyInput.value = value;
        if (formQtyBuy) formQtyBuy.value = value;
    });
}

if (btnMinus && btnPlus) {
    btnMinus.addEventListener('click', () => {
        let currentVal = parseInt(qtyInput.value) || 1;
        if(currentVal > 1) {
            qtyInput.value = currentVal - 1;
            if (formQtyBuy) formQtyBuy.value = currentVal - 1;
        }
    });
    btnPlus.addEventListener('click', () => {
        let currentVal = parseInt(qtyInput.value) || 1;
        if(currentVal < maxStok) {
            qtyInput.value = currentVal + 1;
            if (formQtyBuy) formQtyBuy.value = currentVal + 1;
        }
    });
}

// --- BUKA MODAL FOTO 1 ---
function openQuickAddModal(id, nama, fotoUrl, stok, harga) {
    modalMaxStock = parseInt(stok) || 99;
    currentProductPrice = parseFloat(harga) || 0;
    currentProductId = id;
    
    document.getElementById('modal-product-title').innerText = nama;
    document.getElementById('modal-product-img').src = fotoUrl;

    // Reset Default State Qty Modal
    const modalQtyInput = document.getElementById('modal-qty-input');
    if(modalQtyInput) modalQtyInput.value = 1;

    // 🔥 FIX UTAMA: Paksa kosongkan semua centang dan hilangkan class active warna putih saat modal baru dibuka
    document.querySelectorAll('#modal-cart-form input[name="ukuran"]').forEach(radio => {
        radio.checked = false;
    });
    document.querySelectorAll('.modal-size-pill').forEach(pill => {
        pill.classList.remove('active');
    });

    if(!mainBsModal) mainBsModal = new bootstrap.Modal(document.getElementById('quickAddModal'));
    mainBsModal.show();
}

// Kontrol Visual Size & Qty di dalam Modal 1
document.querySelectorAll('#modal-cart-form input[name="ukuran"]').forEach(input => {
    if(input.checked) input.closest('.modal-size-pill').classList.add('active');
    input.addEventListener('change', () => {
        document.querySelectorAll('.modal-size-pill').forEach(pill => pill.classList.remove('active'));
        input.closest('.modal-size-pill').classList.add('active');
    });
});

function adjustModalQty(change) {
    const modalQtyInput = document.getElementById('modal-qty-input');
    if(!modalQtyInput) return;
    let currentVal = parseInt(modalQtyInput.value) || 1;
    currentVal += change;
    if(currentVal < 1) currentVal = 1;
    if(currentVal > modalMaxStock) currentVal = modalMaxStock;
    modalQtyInput.value = currentVal;
}

// --- AJAX SUBMIT DARI MODAL 1 MENUJU MODAL 2 (FOTO 2) ---
function submitCartFormAjax(event) {
    event.preventDefault();
    
    // 🔥 FIX SELECTOR: Cari ukuran yang di-checked SPESIFIK hanya di dalam form modal saja
    const checkedSizeInput = document.querySelector('#modal-cart-form input[name="ukuran"]:checked');
    
    // Validasi mutlak: jika user belum mengklik size/ukuran, stop proses!
    if (!checkedSizeInput) {
        alert('Silakan pilih ukuran (S, M, L, XL, XXL) terlebih dahulu gess!');
        return;
    }
    
    const selectedSize = checkedSizeInput.value;
    const selectedQty = document.getElementById('modal-qty-input').value;
    
    // Konfigurasi URL Route tujuan add to cart
    let url = "{{ route('keranjang.add', ':id') }}".replace(':id', currentProductId);
    
    let formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('ukuran', selectedSize);
    formData.append('jumlah', selectedQty);
    formData.append('quantity', selectedQty); // Duplikasi parameter untuk toleransi backend

    fetch(url, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    // Mengubah response mentah dari server Laravel menjadi objek JSON
    .then(response => {
        if (!response.ok) {
            throw new Error('Terjadi kesalahan pada server');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Sembunyikan modal pilihan ukuran (Modal 1)
            if (mainBsModal) mainBsModal.hide();

            // Setup Konten untuk Modal Sukses (Modal 2)
            document.getElementById('success-product-title').innerText = document.getElementById('modal-product-title').innerText;
            document.getElementById('success-product-img').src = document.getElementById('modal-product-img').src;
            
            let formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(currentProductPrice);
            document.getElementById('success-product-meta').innerText = `${formattedPrice} • ${selectedQty} items - Size ${selectedSize}`;

            // Integrasi Form Buy It Now di modal sukses agar langsung checkout transaksi
            let buyRoute = "{{ route('checkout.direct', ':id') }}".replace(':id', currentProductId);
            document.getElementById('success-direct-checkout').action = buyRoute;
            
            // Mengisi value input hidden secara dinamis sesuai pilihan 
            document.getElementById('success-form-ukuran').value = selectedSize;
            document.getElementById('success-form-jumlah').value = selectedQty;

            // Tampilkan Modal Sukses (Modal 2)
            if(!successBsModal) successBsModal = new bootstrap.Modal(document.getElementById('successCartModal'));
            successBsModal.show();
        } else {
            // Jika backend mengirim pesan error (misal stok habis atau belum login)
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal menambahkan produk ke keranjang. Cek kembali koneksi atau pilihan ukuran kamu gess.');
    });
}
    </script>
</x-app-layout>