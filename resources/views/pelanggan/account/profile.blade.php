<x-app-layout>
    <style>
        .my-account-wrapper { background-color: #000000; color: #ffffff; min-height: 100vh; font-family: 'Inter', sans-serif; padding: 40px 0; }
        .acc-container { max-width: 1000px; margin: 0 auto; padding: 0 20px; }
        .profile-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .profile-header h2 { font-size: 24px; font-weight: 500; margin: 0; color: #ffffff; }
        .btn-settings { padding: 8px 20px; border: 1px solid #333; border-radius: 8px; color: #ffffff; font-size: 14px; text-decoration: none; background: #111; transition: 0.3s; }
        
        /* Card Styles */
        .acc-card { background: #0a0a0a; border: 1px solid #1a1a1a; border-radius: 12px; padding: 25px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.6); position: relative; }
        .card-title { font-size: 16px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #ffffff; }
        .empty-content { text-align: center; padding: 40px 0; color: #555; }
        .empty-content p { margin: 10px 0 0; font-size: 14px; color: #ffffff; }
        
        /* Tabs Nav */
        .acc-tabs { display: flex; border-bottom: 1px solid #1a1a1a; margin-top: 20px; background: #0a0a0a; border-radius: 8px 8px 0 0; }
        .tab-item { flex: 1; text-align: center; padding: 15px 0; color: #555; text-transform: uppercase; letter-spacing: 1px; text-decoration: none; font-weight: 600; font-size: 13px; border-bottom: 2px solid transparent; transition: 0.3s; cursor: pointer; }
        .tab-item.active { color: #ffffff; border-bottom: 2px solid #ffffff; }
        .tab-content-area { background: #0a0a0a; border: 1px solid #1a1a1a; border-top: none; border-radius: 0 0 8px 8px; padding: 30px 20px; }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }

        /* Order Info Timeline (Tanggal) */
        .order-timeline-box { display: flex; gap: 40px; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .timeline-item-info { display: flex; flex-direction: column; }
        .timeline-item-info .title { color: #666; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .timeline-item-info .value { font-size: 13px; color: #ddd; font-weight: 500; }

        /* Order & Product Items */
        .order-product-item { display: flex; gap: 15px; align-items: center; padding: 15px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .order-product-item:last-child { border-bottom: none; }
        .order-product-img { width: 75px; height: 75px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: #111; }
        .badge-status-premium { padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }

        /* Footer Row Layout */
        .card-footer-action-row { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 20px; margin-top: 10px; }
        .price-summary-block { display: flex; flex-direction: column; }
        .btn-action-premium { font-weight: 700; font-size: 13px; padding: 10px 24px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; border: none; }
        .btn-premium-success { background: #ffffff; color: #000000; cursor: pointer; }
        .btn-premium-success:hover { background: #e0e0e0; }
        .btn-premium-disabled { background: rgba(255,255,255,0.03); color: #444; border: 1px solid rgba(255,255,255,0.05); cursor: not-allowed; font-weight: 500; }

        /* Promo & Others */
        .promo-box { background: #111; border: 1px solid #222; border-radius: 12px; padding: 40px; display: flex; justify-content: space-between; align-items: center; color: #fff; margin-top: 20px; }
        .btn-white { background: #fff; color: #000; padding: 10px 25px; border-radius: 8px; font-weight: 600; text-decoration: none; }
        .btn-outline { border: 1px solid #fff; color: #fff; padding: 10px 25px; border-radius: 8px; font-weight: 600; text-decoration: none; margin-right: 10px; }
    </style>

    <div class="my-account-wrapper">
        <div class="acc-container">
            @if(Auth::check())
                <div class="profile-header">
                    <h2>Hi, {{ Auth::user()->name }}</h2>
                    <a href="{{ route('pelanggan.account.settings') }}" class="btn-settings">Settings</a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success bg-success bg-opacity-10 text-success border border-success border-opacity-20 mb-4" style="border-radius: 8px;">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="acc-card">
                    <div class="card-title"><i class="bi bi-ticket-perforated"></i> My Vouchers</div>
                    <div class="empty-content">
                        <p>No vouchers available</p>
                    </div>
                </div>

                <div class="acc-tabs">
                    <div class="tab-item" id="orders-tab-btn" onclick="openTab(event, 'orders-content')">Orders</div>
                    <div class="tab-item" id="wishlist-tab-btn" onclick="openTab(event, 'wishlist-content')">Wishlist</div>
                </div>
                
                <div class="tab-content-area">
                    
                    <div id="orders-content" class="tab-pane">
                        @php
                            // Ambil seluruh data transaksi user gess agar terhindar dari bug operator string query SQL
                            $semuaTransaksi = \App\Models\Transaksi::where('id_pelanggan', Auth::id())
                                            ->with('detail.produk')
                                            ->orderBy('created_at', 'desc')
                                            ->get();

                            // Filter data di level PHP Collection: Selama bukan 'selesai', pesanan harus tetap muncul (termasuk dalam_perjalanan)
                            $pesananAktif = $semuaTransaksi->filter(function($tx) {
                                return strtolower($tx->status_pembayaran) !== 'selesai';
                            });
                        @endphp

                        @if($pesananAktif->isEmpty())
                            <div class="empty-content">
                                <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.5"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path></svg>
                                <p>Tidak ada paket atau pesanan aktif saat ini gess</p>
                            </div>
                        @else
                            @foreach($pesananAktif as $tx)
                                <div class="acc-card" style="border-color: rgba(255,255,255,0.08); background: rgba(255,255,255,0.01);">
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-10">
                                        <div>
                                            <span style="color: #666; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Order ID</span>
                                            <div class="fw-bold text-white fs-5">#{{ str_pad($tx->id_transaksi, 5, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                        <div class="text-end">
                                            @php 
                                                $dbStatus = strtolower($tx->status_pembayaran); 
                                            @endphp

                                            @if($dbStatus == 'belum_bayar')
                                                <span class="badge-status-premium bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20">
                                                    <i class="bi bi-wallet2"></i> Belum Bayar
                                                </span>
                                            @elseif($dbStatus == 'lunas' || $dbStatus == 'cek_uang')
                                                <span class="badge-status-premium bg-secondary bg-opacity-10 text-muted border border-secondary border-opacity-20">
                                                    <i class="bi bi-hourglass"></i> Pesanan Sedang Diproses
                                                </span>
                                            @elseif($dbStatus == 'dikemas')
                                                <span class="badge-status-premium bg-warning bg-opacity-10 text-warning border border-warning border-opacity-20">
                                                    <i class="bi bi-box-seam"></i> Pesanan Sedang Dikemas
                                                </span>
                                            @elseif($dbStatus == 'dalam_perjalanan')
                                                <span class="badge-status-premium bg-info bg-opacity-10 text-info border border-info border-opacity-20">
                                                    <i class="bi bi-truck"></i> Sedang Dalam Pengiriman
                                                </span>
                                            @else
                                                <span class="badge-status-premium bg-secondary bg-opacity-10 text-muted border border-secondary border-opacity-20">
                                                    <i class="bi bi-hourglass-split"></i> {{ $tx->status_pembayaran }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @php
                                        $isJakarta = Str::contains(strtolower($tx->alamat ?? ''), 'jakarta');
                                        $hariEstimasi = $isJakarta ? 1 : 3;
                                        $teksEstimasi = $isJakarta ? '1 - 2 Hari (Sameday/Nextday Jakarta)' : '3 - 4 Hari Kerja';
                                    @endphp
                                    <div class="order-timeline-box">
                                        <div class="timeline-item-info">
                                            <span class="title">Tanggal Pemesanan</span>
                                            <span class="value"><i class="bi bi-calendar3 me-1 text-white-50"></i> {{ \Carbon\Carbon::parse($tx->tanggal)->format('d M Y H:i') }} WIB</span>
                                        </div>
                                        <div class="timeline-item-info">
                                            <span class="title">Estimasi Paket Sampai (Ke: {{ $isJakarta ? 'DKI Jakarta' : 'Luar Kota' }})</span>
                                            <span class="value" style="color: #a3cfbb;"><i class="bi bi-speedometer2 me-1"></i> {{ \Carbon\Carbon::parse($tx->tanggal)->addDays($hariEstimasi)->format('d M Y') }} &bull; <small>({{ $teksEstimasi }})</small></span>
                                        </div>
                                    </div>

                                    <div class="my-3">
                                        @foreach($tx->detail as $dt)
                                            <div class="order-product-item">
                                                <img src="{{ asset('assets/img/produk/' . ($dt->produk->poto ?? 'default.jpg')) }}" alt="Produk" class="order-product-img">
                                                <div class="flex-grow-1">
                                                    <h6 class="text-white mb-0 fw-medium fs-6">{{ $dt->produk->nama ?? 'Produk Terhapus' }}</h6>
                                                    <span class="text-muted small">Ukuran: <strong class="text-white-50">{{ $dt->ukuran ?? '-' }}</strong> &bull; Jumlah: <strong class="text-white-50">{{ $dt->jumlah }}x</strong></span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="card-footer-action-row">
                                        <div class="price-summary-block">
                                            <span class="text-muted small">Total Pembayaran</span>
                                            <span class="text-white fw-bold fs-5">Rp {{ number_format($tx->total_harga, 0, ',', '.') }}</span>
                                        </div>
                                        <div>
                                            {{-- Tombol menyala gess jika status bernilai 'dalam_perjalanan' --}}
                                            @if($dbStatus == 'dalam_perjalanan')
                                                {{-- Form POST diarahkan langsung ke route sah web.php kamu --}}
                                                <form action="{{ route('checkout.konfirmasi_terima', $tx->id_transaksi) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin paket sudah sampai tujuan?')">
                                                    @csrf
                                                    <button type="submit" class="btn-action-premium btn-premium-success">
                                                        <i class="bi bi-box-seam-fill"></i> Sudah Diterima
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn-action-premium btn-premium-disabled" disabled>
                                                    <i class="bi bi-hourglass-split"></i> Paket Sedang Disiapkan
                                                </button>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div id="wishlist-content" class="tab-pane">
                        @if($wishlistItems->isEmpty())
                            <div class="empty-content">
                                <p>Your Wishlist is Empty</p>
                            </div>
                        @else
                            <div class="row g-3">
                                @foreach($wishlistItems as $item)
                                    @if($item->produk)
                                    <div class="col-6 col-md-4">
                                        <div class="acc-card" style="position: relative; background: #0a0a0a; border-radius: 12px; padding: 15px;">
                                            <img src="{{ asset('assets/img/produk/'.$item->produk->poto) }}" style="width: 100%; border-radius: 8px; aspect-ratio: 1/1; object-fit: cover;">
                                            <div style="padding-top: 12px;">
                                                <h4 style="font-size: 14px; margin: 0; color: #fff;">{{ $item->produk->nama }}</h4>
                                                <p style="font-size: 13px; color: #888; margin: 5px 0;">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach {{-- DI SINI SUDAH DI-FIX JADI @endforeach YANG BENAR GESS --}}
                            </div>
                        @endif
                    </div>

                </div>
            @else
                <div class="promo-box">
                    <div>
                        <h3 style="margin: 0 0 10px 0;">Enjoy Special Discounts</h3>
                        <p style="margin: 0; color: #888;">Login to track your orders.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-pane");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
                tabcontent[i].classList.remove("active");
            }
            tablinks = document.getElementsByClassName("tab-item");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }
            document.getElementById(tabName).style.display = "block";
            document.getElementById(tabName).classList.add("active");
            if (evt) evt.currentTarget.classList.add("active");
        }

        window.onload = function() {
            openTab(null, 'orders-content');
            document.getElementById("orders-tab-btn").classList.add("active");
        };
    </script>
</x-app-layout>