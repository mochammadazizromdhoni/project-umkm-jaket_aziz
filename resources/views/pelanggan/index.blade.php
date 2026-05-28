<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POSEIDON REPRISAL | Official Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        :root {
            --bg: #020202;
            --surface: #0d0d0d;
            --text: #f9f9f9;
            --muted: rgba(249,249,249,0.6);
            --border: rgba(255,255,255,0.08);
            --accent-red: #d32f2f;
        }

        body { margin: 0; font-family: 'Inter', sans-serif; color: var(--text); background: var(--bg); overflow-x: hidden; }
        a { text-decoration: none; color: inherit; }

        /* --- bagian navbar --- */
        .navbar { background: #000; padding: 15px 0; border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 1000; }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-brand img { height: 35px; }

        .brand-text {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.2rem;
            letter-spacing: 2px;
            font-weight: 700;
            color: #fff;
            text-transform: uppercase;
        }

        /* --- Perbaikan Nav Icons --- */
        .nav-icons { 
            display: flex; 
            align-items: center; 
            gap: 1.2rem; /* Jarak antar ikon yang seragam */
        }

        /* Pastikan semua elemen di dalam nav-icons (a, i, div) punya alignment yang sama */
        .nav-icons > * {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: 0.3s;
            text-decoration: none;
        }

        .nav-icons i { 
            font-size: 1.4rem; 
            cursor: pointer; 
        }

        /* Hapus margin-left manual ini agar tidak merusak gap flexbox */
        .nav-cart-wrapper {
            position: relative;
            display: flex; 
            align-items: center;
        }

        /* --- SIDEBAR MENU STYLE --- */
        #sidebarMenu {
            position: fixed; top: 0; left: -100%; width: 100%; max-width: 350px; height: 100%;
            background: #fff; z-index: 10001; transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: #000; padding: 30px; display: flex; flex-direction: column;
        }
        #sidebarMenu.active { left: 0; }
        .sidebar-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 10000;
            display: none; backdrop-filter: blur(4px);
        }
        .sidebar-nav { list-style: none; padding: 0; margin-top: 50px; flex-grow: 1; }
        .sidebar-nav li { margin-bottom: 25px; }

        .sidebar-nav a {
            font-size: 1.5rem;
            font-family: 'Inter', sans-serif;
            text-transform: uppercase;
            font-weight: 700;
            display: block;
            letter-spacing: -0.5px;
        }

        .sidebar-footer { border-top: 1px solid #eee; padding-top: 20px; }
        .country-select { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; font-weight: bold; cursor: pointer; }

        /* --- TOP SLIDER --- */
        .top-slider-section { padding: 25px 0; background: #000; }
        .topSwiper .swiper-wrapper { transition-timing-function: linear !important; }
        .slider-img {
            width: 240px;
            height: 340px;
            object-fit: cover;
            border-radius: 15px;
            transition: 0.4s;
            filter: brightness(0.9);
        }
        .slider-img:hover { transform: scale(1.03); filter: brightness(1.1); }

        /* --- SEARCH OVERLAY - TEMA HITAM PEKAT & KONTRAST --- */
        #searchOverlay {
            position: fixed; inset: 0;
            background: rgba(0, 0, 0, 0.75);
            z-index: 9999; display: none;
            padding-top: 60px;
            padding-bottom: 40px;
            backdrop-filter: blur(8px);
            overflow-y: auto;
        }

        .search-window {
            max-width: 900px;
            margin: 0 auto;
            background: #0d0d0d;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 30px;
            color: #ffffff;
            box-shadow: 0 20px 60px rgba(0,0,0,0.8);
            position: relative;
        }

        .search-input-wrapper {
            position: relative;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 50px;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            background: #141414;
        }

        .search-input-wrapper input {
            border: none;
            width: 100%;
            outline: none;
            font-size: 1rem;
            color: #ffffff;
            background: transparent;
            font-family: 'Inter', sans-serif;
        }

        .search-input-wrapper input::placeholder { color: #666666; }

        .search-input-wrapper i { color: #ffffff; margin-left: 10px; }

        .btn-close-search {
            position: absolute;
            right: 15px;
            top: 15px;
            color: #ffffff;
            font-size: 1.5rem;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
            transition: 0.2s;
            line-height: 1;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
        }

        .btn-close-search:hover { color: #d32f2f; transform: scale(1.2); }

        .section-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: #888888;
            margin-bottom: 15px;
            margin-top: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .tag-container { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 35px; }
        .search-tag {
            background: #222222;
            color: #ffffff;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            white-space: nowrap;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .search-tag:hover { background: #ffffff; color: #000000; transform: scale(1.05); }

.recent-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; }
.recent-item { text-align: left; cursor: pointer; transition: 0.3s; text-decoration: none !important; color: #ffffff !important; display: block; }
.recent-item:hover { opacity: 0.8; }

        .recent-img-box {
            position: relative;
            aspect-ratio: 3/4;
            background: #111111;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .recent-img-box img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .badge-preorder {
            position: absolute; bottom: 8px; left: 8px;
            background: var(--accent-red);
            color: #fff;
            font-size: 10px;
            padding: 4px 8px;
            font-weight: 700;
            border-radius: 3px;
        }

        .badge-lowstock {
            position: absolute; bottom: 8px; left: 8px;
            background: #222;
            color: #fff;
            font-size: 10px;
            padding: 4px 8px;
            font-weight: 700;
            border-radius: 3px;
        }

        .recent-name {
            font-size: 12px;
            font-weight: 600;
            margin: 0;
            line-height: 1.3;
            height: 2.6em;
            overflow: hidden;
            color: #ffffff;
        }

        .recent-price { font-size: 12px; color: rgba(249,249,249,0.6); margin-top: 4px; font-weight: 500; }

        /* Countdown & Products */
        .top-slider-section { padding: 20px 0; background: #010101; }
        .topSwiper .swiper-slide { width: auto; }
        .slider-img { width: 260px; height: 380px; object-fit: cover; border-radius: 20px; }
        .hero-countdown { position: relative; height: 130vh; width: 100%; }
        .midSwiper { height: 100%; }
        .slider-bg { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.7); }
        .banner-overlay {
            position: absolute; inset: 0;
            display: flex; flex-direction: column;
            align-items: center; justify-content: flex-end;
            padding-bottom: 80px;
            z-index: 10;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 40%);
        }

        .timer-display-custom { display: flex; gap: 15px; font-size: 2.5rem; font-weight: 700; color: #fff; margin-bottom: 10px; font-family: monospace; }
        .timer-segment { text-align: center; display: flex; flex-direction: column; }
        .timer-segment span { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; color: #aaa; margin-top: -5px; }
        .btn-order-banner { color: #fff; font-weight: 600; letter-spacing: 3px; border-bottom: 2px solid #fff; padding-bottom: 5px; font-size: 1rem; }

        .product-section { padding: 40px 0; }
        .img-container { position: relative; aspect-ratio: 3/4; background: #111; overflow: hidden; border-radius: 4px; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }

        .wishlist-btn {
            width: 40px;
            height: 40px;
            border: none;
            background: rgba(0,0,0,0.55);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .wishlist-btn:hover { transform: scale(1.05); background: rgba(0,0,0,0.75); }

        .product-info {
            padding: 15px 0;
            background-color: #000;
        }

        .product-name {
            font-size: 0.95rem;
            font-weight: 400;
            line-height: 1.4;
            color: #fff;
            margin-bottom: 5px;
        }

        .product-price {
            font-size: 0.85rem;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .product-actions {
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }

        .btn-buy-custom {
            display: inline-block;
            background-color: var(--surface);
            color: #fff;
            padding: 8px 30px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-decoration: none !important;
        }

        .btn-buy-custom:hover {
            background-color: #fff;
            color: #000;
            border-color: #fff;
            transform: translateY(-2px);
        }

        .modal-content {
            background-color: #0d0d0d;
            color: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
        }

        .modal-header { border-bottom: none; }
        .btn-close { filter: invert(1); }

        .btn-size {
            background: transparent;
            border: 1px solid #333;
            color: #fff;
            padding: 8px 0;
            width: 55px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-size.active {
            background: #fff;
            color: #000;
            border-color: #fff;
        }

        .btn-add-cart-full {
            background: #555;
            color: #fff;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            font-weight: bold;
        }

        .btn-view-cart {
            border: 1px solid #000;
            background: transparent;
            color: #000;
            padding: 8px 20px;
            border-radius: 20px;
        }

        .btn-buy-now-black {
            background: #555;
            color: #fff;
            padding: 8px 20px;
            border-radius: 20px;
            border: none;
        }

        .product-preview-box {
            background: #1a1a1a;
            border-radius: 12px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .qty-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #333;
            border-radius: 8px;
            width: fit-content;
            margin: 20px auto;
        }

        .qty-btn {
            background: none;
            border: none;
            color: #fff;
            padding: 10px 20px;
            cursor: pointer;
        }

        #modal-qty {
            width: 40px;
            text-align: center;
            font-weight: bold;
        }

        .btn-action-primary {
            background: #fff;
            color: #000;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            font-weight: 700;
            text-transform: uppercase;
        }

        .btn-action-primary:hover { background: #ccc; }

        .btn-outline-white {
            border: 1px solid #fff;
            color: #fff;
            background: transparent;
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
        }

        .btn-buy-link { font-size: 0.85rem; color: #fff; text-decoration: underline; font-weight: 500; }

        .filter-container { display: flex; gap: 25px; justify-content: center; padding-bottom: 10px; border-bottom: 1px solid #222; margin-bottom: 30px; }
        .filter-pill { font-size: 0.9rem; color: #666; padding: 8px 0; border-bottom: 2px solid transparent; }
        .filter-pill.active { color: #fff; border-bottom: 2px solid #fff; }

        .footer { padding: 40px 0; border-top: 1px solid #111; text-align: center; font-size: 0.75rem; color: #555; }
    
        .wishlist-icon-container { position: relative; display: inline-block; }

        .nav-cart-badge, .wishlist-badge-style {
            position: absolute;
            top: -5px;
            right: -8px;
            background-color: var(--accent-red);
            color: #fff;
            font-size: 10px;
            min-width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #000;
            padding: 2px;
            z-index: 2;
        }

        /* Style dasar untuk setiap item tab produk */
.filter-container .tab-item {
    font-size: 0.95rem;
    font-weight: 600;
    color: #666; /* Warna text saat tidak aktif */
    padding: 8px 0;
    cursor: pointer;
    position: relative;
    transition: color 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Style ketika tab produk HOVER (diarahkan mouse) */
.filter-container .tab-item:hover {
    color: #fff;
}

/* Style ketika tab produk AKTIF (ada garis bawah putih tebal) */
.filter-container .tab-item.active {
    color: #fff; /* Warna text jadi putih terang */
    border-bottom: 2px solid #fff; /* Ini dia garis bawahnya gess! */
}
    </style>
</head>
<body>

<div id="searchOverlay">
    <div class="search-window">
        <i class="bi bi-x btn-close-search" onclick="closeSearch()"></i>

        <div class="search-input-wrapper">
            <input type="text" placeholder="Search our products" id="mainSearchInput">
            <i class="bi bi-search"></i>
        </div>

        <div class="section-title">Popular Search Terms</div>
        <div class="tag-container">
            <span class="search-tag">cheongsam</span>
            <span class="search-tag">cyber</span>
            <span class="search-tag">te7er9008</span>
            <span class="search-tag">beanie</span>
            <span class="search-tag">chainshaw</span>
            <span class="search-tag">cheong</span>
            <span class="search-tag">cybersigilism</span>
            <span class="search-tag">lacak</span>
        </div>

        <div class="section-title">Recent Viewed</div>
        <div class="recent-grid">
           @forelse($produk->take(5) as $p)
            <a href="{{ route('pelanggan.produk.show', $p->id) }}" class="recent-item">
                <div class="recent-img-box">
                    <img src="{{ asset('assets/img/produk/'.$p->poto) }}" alt="{{ $p->nama }}">
                    @if($p->diskon > 0)
                        <span class="badge-preorder">{{ $p->diskon }}% OFF</span>
                    @elseif($p->stok < 5 && $p->stok > 0)
                        <span class="badge-lowstock">Low Stock</span>
                    @endif
                </div>
                <p class="recent-name">{{ Str::limit($p->nama, 25) }}</p>
                <p class="recent-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
            </a>
            @empty
            <div style="grid-column: span 5; text-align: center; color: #999; padding: 20px;">
                Belum ada produk
            </div>
            @endforelse
        </div>
    </div>
</div>

<nav class="navbar">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="#">
            <img src="{{ asset('assets/img/logo/poseidon.jpg') }}" alt="POSEIDON">
            <span class="brand-text">POSEIDON REPRISAL</span>
        </a>

        <div class="nav-icons">
            <a href="{{ route('account.index') }}#wishlist" style="position: relative;">
                <i class="bi bi-heart"></i>
                @auth
                    @php $count = \App\Models\Wishlist::where('id_pelanggan', Auth::id())->count(); @endphp
                    @if($count > 0)
                        <span class="nav-cart-badge">{{ $count }}</span>
                    @endif
                @endauth
            </a>

            <a href="{{ route('account.index') }}">
                <i class="bi bi-person"></i>
            </a>

            <div class="nav-cart-wrapper">
                <a href="{{ route('keranjang.index') }}">
                    <i class="bi bi-bag"></i>
                    @php
                        $cartCount = Auth::check() ? \App\Models\Keranjang::where('id_pelanggan', Auth::id())->count() : 0;
                    @endphp
                    @if($cartCount > 0)
                        <span class="nav-cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>

            <i class="bi bi-search" onclick="openSearch()"></i>
        </div>
    </div>
</nav>

<section class="top-slider-section">
    <div class="container-fluid p-0">
        <div class="swiper topSwiper">
            <div class="swiper-wrapper">
                @for ($i = 1; $i <= 5; $i++)
                <div class="swiper-slide" style="width: auto;">
                    <img src="{{ asset('assets/img/slider/foto P'.$i.'.jpg') }}" class="slider-img">
                </div>
                @endfor
                @for ($i = 1; $i <= 5; $i++)
                <div class="swiper-slide" style="width: auto;">
                    <img src="{{ asset('assets/img/slider/foto P'.$i.'.jpg') }}" class="slider-img">
                </div>
                @endfor
            </div>
        </div>
    </div>
</section>

<section class="hero-countdown">
    <div class="swiper midSwiper">
        <div class="swiper-wrapper">
            @for ($i = 1; $i <= 6; $i++)
            <div class="swiper-slide">
                <img src="{{ asset('assets/img/benner/benner P'.$i.'.jpg') }}" class="slider-bg">
                <div class="banner-overlay">
                    <div class="timer-display-custom">
                        <div class="timer-segment"><div class="d-val">0</div><span>Days</span></div>
                        <div class="timer-segment">:</div>
                        <div class="timer-segment"><div class="h-val">00</div><span>Hours</span></div>
                        <div class="timer-segment">:</div>
                        <div class="timer-segment"><div class="m-val">00</div><span>Mins</span></div>
                        <div class="timer-segment">:</div>
                        <div class="timer-segment"><div class="s-val">00</div><span>Secs</span></div>
                    </div>
                    <a href="#shop" class="btn-order-banner">ORDER NOW</a>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<section class="product-section pt-5 mt-4" id="shop" style="position: relative; z-index: 10;">
    <div class="container">
        
 <div class="filter-container mb-4 d-flex gap-3" style="position: relative; z-index: 20; cursor: pointer;">
    <div class="tab-item active" onclick="switchProductTab(event, 'all-products')">All Products</div>
    <div class="tab-item" onclick="switchProductTab(event, 'discount-products')">Discount</div>
</div>

        <div class="tab-content-wrapper">
            
            <div id="all-products" class="tab-content-item">
                <div class="row g-3">
                    @foreach($produk as $p)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="product-card">
                            <div class="img-container" style="position: relative;">
                                <a href="{{ route('pelanggan.produk.show', $p->id) }}" class="product-img-link">
                                    <img src="{{ asset('assets/img/produk/'.$p->poto) }}" alt="{{ $p->nama }}" style="width: 100%; display: block;">
                                </a>

                                @if($p->diskon > 0)
                                    <span class="badge bg-danger" style="position: absolute; top: 10px; left: 10px; z-index: 10; font-size: 0.8rem; padding: 5px 8px;">
                                        SALE -{{ $p->diskon }}%
                                    </span>
                                @endif

                                @php $isWished = in_array($p->id, $wishlistIds ?? []); @endphp
                                <div class="wishlist-action" style="position: absolute; bottom: 10px; right: 10px; z-index: 10;">
                                    @if(Auth::check())
                                        @if($isWished)
                                            <form action="{{ route('wishlist.remove', $p->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">
                                                    <i class="bi bi-heart-fill" style="color: #ff0000; font-size: 1.5rem;"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('wishlist.add', $p->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">
                                                    <i class="bi bi-heart" style="color: #ffffff; font-size: 1.5rem;"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" style="text-decoration: none;">
                                            <i class="bi bi-heart" style="color: #ffffff; font-size: 1.5rem;"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="product-info text-center">
                                <h3 class="product-name" style="margin-bottom: 5px;">
                                    <a href="{{ route('pelanggan.produk.show', $p->id) }}" style="text-decoration: none; color: inherit;">
                                        {{ $p->nama }}
                                    </a>
                                </h3>
                                
                                <p class="product-price" style="margin-bottom: 15px;">
                                    @if($p->diskon > 0)
                                        @php $hargaDiskon = $p->harga - ($p->harga * ($p->diskon / 100)); @endphp
                                        <span class="text-danger fw-bold">Rp {{ number_format($hargaDiskon, 0, ',', '.') }}</span>
                                        <span class="text-muted text-decoration-line-through ms-1" style="font-size: 0.8rem;">
                                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span>Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                                    @endif
                                </p>
                                
                                <div class="product-actions d-flex justify-content-center">
                                    @php 
                                        $hargaFinal = $p->diskon > 0 ? ($p->harga - ($p->harga * ($p->diskon / 100))) : $p->harga; 
                                    @endphp
                                    <a href="javascript:void(0)" class="btn-buy-custom" 
                                       onclick="openSizeModal('{{ $p->id }}', '{{ $p->nama }}', '{{ asset('assets/img/produk/'.$p->poto) }}', '{{ number_format($hargaFinal, 0, ',', '.') }}')">
                                        Buy
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div id="discount-products" class="tab-content-item" style="display: none;">
                <div class="row g-3">
                    @php $hasDiscount = false; @endphp
                    @foreach($produk as $p)
                    @if($p->diskon > 0)
                        @php $hasDiscount = true; @endphp
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="product-card">
                                <div class="img-container" style="position: relative;">
                                    <a href="{{ route('pelanggan.produk.show', $p->id) }}" class="product-img-link">
                                        <img src="{{ asset('assets/img/produk/'.$p->poto) }}" alt="{{ $p->nama }}" style="width: 100%; display: block;">
                                    </a>

                                    <span class="badge bg-danger" style="position: absolute; top: 10px; left: 10px; z-index: 10; font-size: 0.8rem; padding: 5px 8px;">
                                        SALE -{{ $p->diskon }}%
                                    </span>

                                    @php $isWished = in_array($p->id, $wishlistIds ?? []); @endphp
                                    <div class="wishlist-action" style="position: absolute; bottom: 10px; right: 10px; z-index: 10;">
                                        @if(Auth::check())
                                            @if($isWished)
                                                <form action="{{ route('wishlist.remove', $p->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">
                                                        <i class="bi bi-heart-fill" style="color: #ff0000; font-size: 1.5rem;"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('wishlist.add', $p->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">
                                                        <i class="bi bi-heart" style="color: #ffffff; font-size: 1.5rem;"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <a href="{{ route('login') }}" style="text-decoration: none;">
                                                <i class="bi bi-heart" style="color: #ffffff; font-size: 1.5rem;"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="product-info text-center">
                                    <h3 class="product-name" style="margin-bottom: 5px;">
                                        <a href="{{ route('pelanggan.produk.show', $p->id) }}" style="text-decoration: none; color: inherit;">
                                            {{ $p->nama }}
                                        </a>
                                    </h3>
                                    
                                    <p class="product-price" style="margin-bottom: 15px;">
                                        @php $hargaDiskon = $p->harga - ($p->harga * ($p->diskon / 100)); @endphp
                                        <span class="text-danger fw-bold">Rp {{ number_format($hargaDiskon, 0, ',', '.') }}</span>
                                        <span class="text-muted text-decoration-line-through ms-1" style="font-size: 0.8rem;">
                                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                                        </span>
                                    </p>
                                    
                                    <div class="product-actions d-flex justify-content-center">
                                        <a href="javascript:void(0)" class="btn-buy-custom" 
                                           onclick="openSizeModal('{{ $p->id }}', '{{ $p->nama }}', '{{ asset('assets/img/produk/'.$p->poto) }}', '{{ number_format($hargaDiskon, 0, ',', '.') }}')">
                                            Buy
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    @endforeach

                    @if(!$hasDiscount)
                        <div class="col-12 text-center py-5">
                            <p class="text-muted">Saat ini belum ada produk diskon gess.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

<footer class="footer">
    <p>&copy; 2026 POSEIDON REPRISAL. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
let cartData = {
    id: null,
    name: "",
    img: "",
    price: "",
    size: null,
    qty: 1
};

function openSizeModal(id, name, img, price) {
    cartData = { id, name, img, price, size: null, qty: 1 };
    
    document.getElementById('modal-p-name').innerText = name;
    document.getElementById('modal-p-img').src = img;
    document.getElementById('modal-qty').innerText = "1";
    
    document.querySelectorAll('.btn-size').forEach(btn => btn.classList.remove('active'));
    document.getElementById('size-alert').classList.add('d-none');
    
    new bootstrap.Modal(document.getElementById('sizeModal')).show();
}

function selectSize(btn, size) {
    document.querySelectorAll('.btn-size').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    cartData.size = size;
    document.getElementById('size-alert').classList.add('d-none');
}

function updateQty(val) {
    cartData.qty = Math.max(1, cartData.qty + val);
    document.getElementById('modal-qty').innerText = cartData.qty;
}

function confirmAddToCart() {
    if (!cartData.size) {
        document.getElementById('size-alert').classList.remove('d-none');
        return;
    }

    const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
    if (!isLoggedIn) {
        window.location.href = "{{ route('login') }}";
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`/keranjang/tambah/${cartData.id}`, { 
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json"
        },
        body: JSON.stringify({
            ukuran: cartData.size,
            jumlah: cartData.qty
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('sizeModal')).hide();

            document.getElementById('success-p-name').innerText = cartData.name;
            document.getElementById('success-p-img').src = cartData.img;
            document.getElementById('success-p-size').innerText = cartData.size;
            document.getElementById('success-p-qty').innerText = cartData.qty;

            setTimeout(() => {
                new bootstrap.Modal(document.getElementById('successModal')).show();
            }, 400);
            
            const cartBadgeWrapper = document.querySelector('.nav-cart-wrapper a');
            if (cartBadgeWrapper) {
                let badge = cartBadgeWrapper.querySelector('.nav-cart-badge');
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'nav-cart-badge';
                    cartBadgeWrapper.appendChild(badge);
                }
                badge.innerText = data.totalCart;
            }
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan teknis, coba lagi.');
    });
}

    // TOP SLIDER
    new Swiper(".topSwiper", {
        slidesPerView: "auto",
        spaceBetween: 15,
        loop: true,
        speed: 3000,
        autoplay: { delay: 0, disableOnInteraction: false },
        allowTouchMove: false,
    });

    // MID SLIDER
    new Swiper(".midSwiper", { loop: true, effect: "fade", autoplay: { delay: 4000 } });

    // SIDEBAR / SEARCH
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebarMenu');
        const overlay = document.querySelector('.sidebar-overlay');
        sidebar.classList.toggle('active');
        overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';
        document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : 'auto';
    }

    function openSearch() {
        document.getElementById('searchOverlay').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeSearch() {
        document.getElementById('searchOverlay').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    document.getElementById('searchOverlay').addEventListener('click', function(e) {
        if (e.target === this) closeSearch();
    });

    // LOGIKAFUNGSI PENCARIAN REALTIME & TAGS POPULER
    document.getElementById('mainSearchInput').addEventListener('input', function() {
        let filterKeyword = this.value.toLowerCase().trim();
        let searchItems = document.querySelectorAll('.recent-grid .recent-item');

        searchItems.forEach(function(item) {
            let productNameElement = item.querySelector('.recent-name');
            if (productNameElement) {
                let productName = productNameElement.innerText.toLowerCase();
                
                if (productName.includes(filterKeyword)) {
                    item.style.setProperty('display', 'block', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            }
        });
    });

    document.querySelectorAll('.search-tag').forEach(function(tag) {
        tag.addEventListener('click', function() {
            let keyword = this.innerText;
            let inputField = document.getElementById('mainSearchInput');
            inputField.value = keyword;
            inputField.dispatchEvent(new Event('input'));
        });
    });

    // COUNTDOWN LOGIC
    function startTimer() {
        const targetDate = new Date().getTime() + (2 * 24 * 60 * 60 * 1000);
        setInterval(() => {
            const now = new Date().getTime();
            const diff = targetDate - now;
            const d = Math.floor(diff / (1000 * 60 * 60 * 24));
            const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((diff % (1000 * 60)) / 1000);
            document.querySelectorAll('.d-val').forEach(el => el.innerText = d);
            document.querySelectorAll('.h-val').forEach(el => el.innerText = h.toString().padStart(2, '0'));
            document.querySelectorAll('.m-val').forEach(el => el.innerText = m.toString().padStart(2, '0'));
            document.querySelectorAll('.s-val').forEach(el => el.innerText = s.toString().padStart(2, '0'));
        }, 1000);
    }

    function updateWishlistIcon(btn, liked) {
        const heartIcon = btn.querySelector('i.bi-heart');
        if (!heartIcon) return;

        if (liked) {
            heartIcon.classList.add('bi-heart-fill');
            heartIcon.style.color = '#ff6b6b';
        } else {
            heartIcon.classList.remove('bi-heart-fill');
            heartIcon.style.color = '#fff';
        }
    }

    document.querySelectorAll('.wishlist-toggle').forEach(function(btn){
        btn.addEventListener('click', async function(e){
            e.preventDefault();
            e.stopPropagation();

            const productId = btn.getAttribute('data-product-id');
            const liked = btn.getAttribute('data-liked') === '1';

            const isLoggedIn = ({{ Auth::check() ? 'true' : 'false' }});
            if (!isLoggedIn) {
                window.location.href = '{{ route('login') }}';
                return;
            }

            try {
                const url = liked
                    ? '{{ url('/wishlist/remove') }}/' + productId
                    : '{{ url('/wishlist/add') }}/' + productId;

                const csrfEl = document.querySelector('meta[name="csrf-token"]');
                const csrf = csrfEl ? csrfEl.getAttribute('content') : '';

                const res = await fetch(url, {
                    method: liked ? 'DELETE' : 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf
                    }
                });

                if (!res.ok) throw new Error('Request failed');

                const data = await res.json();

                const newLiked = liked ? 0 : 1;
                btn.setAttribute('data-liked', String(newLiked));
                updateWishlistIcon(btn, newLiked === 1);

                const badge = document.getElementById('wishlist-count-badge');
                if (badge && typeof data.wishlistCount !== 'undefined') {
                    badge.textContent = data.wishlistCount;
                }
            } catch (err) {
                alert('Gagal mengubah wishlist');
                console.error(err);
            }
        });
    });

    startTimer();

    function switchProductTab(evt, tabId) {
    // 1. Sembunyikan semua konten produk (all-products dan discount-products)
    const productContents = document.querySelectorAll('.tab-content-wrapper .tab-content-item');
    productContents.forEach(content => {
        content.style.display = 'none';
    });

    // 2. Hilangkan kelas 'active' khusus untuk tombol tab produk saja
    const productTabs = evt.currentTarget.parentElement.querySelectorAll('.tab-item');
    productTabs.forEach(item => {
        item.classList.remove('active');
    });

    // 3. Tampilkan kontainer produk yang dipilih
    const targetTab = document.getElementById(tabId);
    if (targetTab) {
        targetTab.style.display = 'block';
    }

    // 4. Setel tombol yang diklik menjadi aktif
    evt.currentTarget.classList.add('active');
}
</script>

<div class="modal fade" id="sizeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add to Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="product-preview-box mb-3">
            <img id="modal-p-img" src="" style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
            <div>
                <small style="color: var(--accent-red); font-weight: bold;">PRE-ORDER</small>
                <h6 id="modal-p-name" class="mb-0 fw-bold"></h6>
            </div>
        </div>
        
        <p class="mb-2" style="color: var(--accent-red); font-size: 0.9rem;">Size</p>
        <div class="d-flex flex-wrap gap-2 mb-3" id="size-options">
            <button class="btn-size" onclick="selectSize(this, 'S')">S</button>
            <button class="btn-size" onclick="selectSize(this, 'M')">M</button>
            <button class="btn-size" onclick="selectSize(this, 'L')">L</button>
            <button class="btn-size" onclick="selectSize(this, 'XL')">XL</button>
            <button class="btn-size" onclick="selectSize(this, 'XXL')">XXL</button>
        </div>
        
        <div id="size-alert" class="text-danger mb-2 d-none" style="font-size: 0.8rem;">
            <i class="bi bi-exclamation-circle"></i> Please select a size
        </div>

        <div class="qty-wrapper">
            <button class="qty-btn" onclick="updateQty(-1)">-</button>
            <span id="modal-qty">1</span>
            <button class="qty-btn" onclick="updateQty(1)">+</button>
        </div>

        <button type="button" class="btn-action-primary" onclick="confirmAddToCart()">Add to Cart</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Product Added to Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="product-preview-box justify-content-between mb-4">
            <div class="d-flex align-items-center gap-3">
                <img id="success-p-img" src="" style="width: 60px; height: 60px; object-fit: cover;">
                <div>
                    <h6 id="success-p-name" class="mb-0 fw-bold"></h6>
                    <small class="text-muted"><span id="success-p-qty">1</span> items | Size: <span id="success-p-size">-</span></small>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('keranjang.index') }}" class="btn-outline-white btn-sm">View Cart</a>
                <a href="{{ url('/checkout') }}" class="btn-action-primary btn-sm" style="width: auto; padding: 8px 20px;">Buy It Now</a>
            </div>
        </div>
        
        <h6 class="mb-3">Recently Ordered</h6>
        <div class="row g-2">
            @foreach($produk->take(4) as $rp)
            <div class="col-3">
                <img src="{{ asset('assets/img/produk/'.$rp->poto) }}" class="img-fluid rounded" style="aspect-ratio: 1/1; object-fit: cover;">
            </div>
            @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>