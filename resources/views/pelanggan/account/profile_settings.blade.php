<x-app-layout>
    <style>
        /* WRAPPER UTAMA - Background Hitam Pekat */
        .settings-wrapper {
            background-color: #000000;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            padding: 50px 20px;
            color: #ffffff;
        }

        .settings-container {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 300px 1fr; /* Mempertahankan struktur 2 kolom kamu */
            gap: 20px;
        }

        /* Card Style - Hitam dengan border halus */
        .settings-card {
            background: #0a0a0a;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            padding: 30px;
        }

        /* Sidebar Navigasi (Kiri) */
        .sidebar-settings h2 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #ffffff;
        }

        .nav-settings {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-settings li {
            margin-bottom: 15px;
        }

        .nav-settings a {
            text-decoration: none;
            font-size: 15px;
            color: #ffffff;
            font-weight: 500;
            transition: 0.3s;
            cursor: pointer;
            opacity: 0.6; /* Membuat teks tidak terlalu mencolok jika tidak aktif */
        }

        /* Menu aktif tetap terang, lainnya redup */
        .nav-settings a.active {
            opacity: 1 !important;
            font-weight: 700;
        }

        .nav-settings a:hover {
            opacity: 1;
        }

        /* Form Content (Kanan) */
        .content-settings h2 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #ffffff;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #888;
            margin-bottom: 5px;
            font-weight: 500;
        }

        /* Input & Select Custom Dark */
        .form-control-custom, .select-custom {
            width: 100%;
            border: 1px solid #222;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
            color: #ffffff;
            background: #111;
            outline: none;
            transition: 0.3s;
        }

        .form-control-custom:focus {
            border-color: #444;
        }

        /* Tombol Save - Putih Kontras */
        .btn-save-main {
            margin-top: 20px;
            background: #ffffff;
            color: #000000;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-save-main:hover {
            background: #dddddd;
        }

        /* Delete Section */
        .btn-delete {
            border: 1px solid #ff4d4d;
            color: #ff4d4d;
            background: transparent;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            cursor: pointer;
            margin-bottom: 20px;
        }
        .form-readonly {
            background: #050505;
            border-color: #1a1a1a;
            color: #555;
            cursor: not-allowed;
        }
        .empty-state-box {
            border: 1px dashed #222;
            border-radius: 8px;
            padding: 50px;
            text-align: center;
        }

        /* STYLING TAMBAHAN UNTUK ORDER HISTORY (DARK THEME) */
        .order-card-custom {
            background: #0f0f0f;
            border: 1px solid #1a1a1a;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .product-item-custom {
            background: #141414;
            border: 1px solid #222;
            border-radius: 10px;
            padding: 15px;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .product-image-custom {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #2a2a2a;
        }
        .status-chip-custom {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: rgba(46, 204, 113, 0.15);
            color: #d4ffd4;
        }
        .text-muted-custom {
            color: #888888;
            font-size: 13px;
        }
        .btn-outline-custom {
            border: 1px solid #333;
            background: transparent;
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-outline-custom:hover {
            background: #ffffff;
            color: #000000;
        }

        /* FIX CSS: Mengunci posisi tombol Lihat Detail tetap di pojok kanan atas area konten */
        .history-header-wrapper {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .btn-lihat-detail-top {
            position: absolute;
            top: 0;
            right: 0;
            background: #ffffff;
            color: #000000;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-lihat-detail-top:hover {
            background: #dddddd;
            color: #000000;
        }

        /* Style Error & Success Alerts */
        .alert-custom {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-danger {
            background-color: rgba(255, 77, 77, 0.15);
            border: 1px solid #ff4d4d;
            color: #ff8080;
        }
        .alert-success {
            background-color: rgba(46, 204, 113, 0.15);
            border: 1px solid #2ecc71;
            color: #99ff99;
        }

        @media (max-width: 768px) {
            .settings-container {
                grid-template-columns: 1fr;
            }
            .product-item-custom {
                flex-direction: column;
                align-items: start;
            }
            .btn-lihat-detail-top {
                position: static;
                margin-top: 15px;
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="settings-wrapper">
        <div class="settings-container">
            
            <div class="settings-card sidebar-settings">
                <h2>My Settings</h2>
                <ul class="nav-settings">
                    <li><a id="link-profile" onclick="switchMenu('profile')" class="active">My Profile Info</a></li>
                    <li><a id="link-account" onclick="switchMenu('account')">Account Information</a></li>
                    <li><a id="link-history" onclick="switchMenu('history')">Order History</a></li>
                    <li style="margin-top: 30px; border-top: 1px solid #222; padding-top: 20px;">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a style="color: #ff4d4d; opacity: 1;" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                        </form>
                    </li>
                </ul>
            </div>

            <div class="settings-card content-settings">
                
                @if ($errors->any())
                    <div class="alert-custom alert-danger">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status') === 'password-updated')
                    <div class="alert-custom alert-success">
                        Password berhasil diperbarui gess! Silakan gunakan password baru saat login nanti.
                    </div>
                @endif
                
                <div id="section-profile" class="menu-section">
                    <h2>My Profile Info</h2>
                    
                    <div class="form-group">
                        <label>Name (Read Only)</label>
                        <input type="text" class="form-control-custom form-readonly" value="{{ Auth::user()->nama ?? Auth::user()->name }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Email (Read Only)</label>
                        <input type="email" class="form-control-custom form-readonly" value="{{ Auth::user()->email }}" readonly>
                    </div>

                    <hr style="border: 0; border-top: 1px solid #222; margin: 30px 0;">
                    
                    <h2 style="font-size: 18px;">Update Password Keamanan</h2>
                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        @method('put')

                        <div class="form-group">
                            <label>Current Password (Password Saat Ini)</label>
                            <input type="password" name="current_password" class="form-control-custom" placeholder="Type current password" required>
                        </div>

                        <div class="form-group">
                            <label>New Password (Password Baru)</label>
                            <input type="password" name="password" class="form-control-custom" placeholder="Minimal 8 karakter" required>
                        </div>

                        <div class="form-group">
                            <label>Confirm New Password (Ulangi Password Baru)</label>
                            <input type="password" name="password_confirmation" class="form-control-custom" placeholder="Confirm new password" required>
                        </div>

                        <button type="submit" class="btn-save-main">Update Password</button>
                    </form>
                </div>

                <div id="section-account" class="menu-section" style="display: none;">
                    <h2>Buyer - Account Information</h2>
                    <div style="border: 1px solid #222; border-radius: 12px; padding: 25px;">
                        <button class="btn-delete">Delete My Account</button>
                        <p style="font-size: 14px; color: #888; line-height: 1.6; margin-bottom: 10px;">
                            You will lose all your data in our webstore and will not be able to retrieve any content.
                        </p>
                        <p style="color: #ff4d4d; font-size: 14px; font-weight: 500;">This action can't be undone.</p>
                    </div>
                </div>

 {{-- AREA ORDER HISTORY FIX AMAN TOTAL GESS --}}
<div id="section-history" class="menu-section" style="display: none;">
    @php
        // 1. Filter status SELESAI/LUNAS dan SEKALIGUS HAPUS/BUANG ID TRANSAKSI 5 gess!
        $riwayatSelesai = $transaksi->filter(function($t) {
            $statusCocok = strtolower($t->status_pembayaran) === 'selesai' || strtolower($t->status_pembayaran) === 'lunas';
            return $statusCocok && $t->id_transaksi != 5; 
        })->values();
    @endphp

    <div class="history-header-wrapper">
        <div>
            <h2 class="mb-1">Order History</h2>
            <span class="text-muted-custom">Total pesanan selesai: {{ $riwayatSelesai->count() }}</span>
        </div>
        <a href="{{ route('pelanggan.riwayat') }}" class="btn-lihat-detail-top">
            <i class="bi bi-eye-fill"></i> Lihat Detail
        </a>
    </div>

    @if($riwayatSelesai->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 15px;">
            @foreach($riwayatSelesai as $t)
                <div class="order-card-custom">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #1a1a1a; padding-bottom: 12px; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            {{-- 2. Mengubah nomor urut jadi format 01, 02, 03 berurutan gess --}}
                            <span style="font-weight: 700; color: #fff; margin-right: 10px;">
                                #{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="text-muted-custom">{{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y H:i') }} WIB</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <span style="font-weight: 600; color: #fff;">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</span>
                            <span class="status-chip-custom">Selesai</span>
                            <a href="{{ route('pelanggan.cetak_invoice', $t->id_transaksi) }}" target="_blank" class="btn-outline-custom">
                                <i class="bi bi-printer" style="margin-right: 5px;"></i>Invoice
                            </a>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @if($t->detail && $t->detail->count() > 0)
                            @foreach($t->detail as $detail)
                                @if($detail->produk)
                                    @php
                                        $unitPrice = ($detail->produk->diskon ?? 0) > 0
                                            ? $detail->produk->harga - ($detail->produk->harga * $detail->produk->diskon / 100)
                                            : $detail->produk->harga;
                                    @endphp
                                    <div class="product-item-custom">
                                        <img src="{{ asset('assets/img/produk/'.$detail->produk->poto) }}" alt="{{ $detail->produk->nama }}" class="product-image-custom">
                                        <div style="flex: 1;">
                                            <p style="margin: 0 0 4px 0; font-weight: 600; color: #fff;">{{ $detail->produk->nama }}</p>
                                            <p style="margin: 0 0 4px 0;" class="text-muted-custom">{{ $detail->produk->kategori ?? 'Umum' }} • Ukuran {{ $detail->ukuran ?? 'M' }}</p>
                                            <p style="margin: 0;" class="text-muted-custom">Qty: {{ $detail->jumlah }} • Rp {{ number_format($unitPrice, 0, ',', '.') }} / pcs</p>
                                        </div>
                                        <div style="text-align: right;">
                                            <span style="font-weight: 600; color: #fff;">Rp {{ number_format($unitPrice * $detail->jumlah, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="product-item-custom">
                                        <div style="flex: 1;">
                                            <p style="margin: 0; font-weight: 600; color: #ff4d4d;">[Data Produk Terhapus/Tidak Sinkron]</p>
                                            <p style="margin: 0;" class="text-muted-custom">Qty: {{ $detail->jumlah }}</p>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <p style="color: #666; font-size: 13px; font-style: italic; padding: 10px;">Tidak ada rincian item produk untuk pesanan ini gess.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state-box" style="padding: 60px 20px;">
            <div style="margin-bottom: 15px;">
                <i class="bi bi-receipt" style="font-size: 3rem; color: #444;"></i>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px;">Belum Ada Riwayat Pesanan</h3>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Anda belum memiliki transaksi yang berstatus selesai gess.</p>
            <a href="{{ route('pelanggan.index') }}" style="display: inline-block; background: #fff; color: #000; padding: 10px 24px; border-radius: 8px; font-weight: 700; text-decoration: none; font-size: 14px;">Mulai Belanja</a>
        </div>
    @endif
</div>

            </div>
        </div>
    </div>

    <script>
        function switchMenu(menuName) {
            document.querySelectorAll('.menu-section').forEach(el => el.style.display = 'none');
            document.getElementById('section-' + menuName).style.display = 'block';
            
            document.querySelectorAll('.nav-settings a').forEach(el => el.classList.remove('active'));
            document.getElementById('link-' + menuName).classList.add('active');
        }

        // --- SCRIPT TAMBAHAN UNTUK REDIRECT JANGKAR DARI HALAMAN RIWAYAT ---
        document.addEventListener("DOMContentLoaded", function() {
            if (window.location.hash === "#section-history") {
                switchMenu('history');
                setTimeout(function() {
                    const historySection = document.getElementById('section-history');
                    if (historySection) {
                        historySection.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'start' 
                        });
                    }
                }, 100);
            }
        });
    </script>
</x-app-layout>