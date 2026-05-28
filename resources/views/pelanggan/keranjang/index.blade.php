<x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
        .cart-container {
            background: #000;
            color: #fff;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            padding-bottom: 140px;
        }

        /* Tampilan Keranjang Kosong */
        .empty-cart-section {
            text-align: center;
            padding: 100px 0 60px;
        }
        .empty-cart-section h2 {
            font-size: 24px;
            letter-spacing: 5px;
            margin-bottom: 40px;
            font-weight: 300;
            text-transform: uppercase;
        }
        .empty-msg { 
            font-size: 18px; 
            margin-bottom: 8px; 
            font-weight: 500;
        }
        .empty-submsg { 
            color: #777; 
            font-size: 14px; 
            margin-bottom: 35px; 
        }
        
        .empty-cart-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        
        .btn-continue {
            background: transparent;
            color: #fff;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            display: inline-block;
            border: 1px solid #fff;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-continue:hover {
            background: #fff;
            color: #000;
        }

        .btn-login-cart {
            background: #1a1a1a;
            color: #fff;
            padding: 12px 45px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            display: inline-block;
            border: 1px solid #1a1a1a;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-login-cart:hover {
            background: #333;
            border-color: #333;
        }

        /* Cart Item Styling */
        .cart-item {
            display: flex;
            padding: 30px 0;
            border-bottom: 1px solid #141414;
            gap: 24px;
            align-items: center;
        }
        .product-img {
            width: 100px;
            height: 125px;
            object-fit: cover;
            border-radius: 6px;
            background: #111;
        }

        /* Qty Counter Lonjong di list utama */
        .qty-control {
            display: flex;
            align-items: center;
            border: 1px solid #222;
            border-radius: 25px;
            padding: 2px 6px;
            background: #000;
        }
        .qty-btn {
            background: none;
            border: none;
            color: #fff;
            cursor: pointer;
            padding: 4px 10px;
            font-size: 16px;
            font-weight: bold;
            transition: 0.2s;
        }
        .qty-btn:hover {
            color: #888;
        }
        .qty-value {
            padding: 0 8px; 
            font-size: 14px; 
            font-weight: 600;
            min-width: 25px;
            text-align: center;
        }

        /* Recently Ordered Grid */
        .recent-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .recent-card {
            text-decoration: none;
            color: #fff;
            display: flex;
            flex-direction: column;
            transition: 0.3s;
        }
        .recent-card:hover {
            opacity: 0.85;
        }
        .recent-img-container {
            position: relative;
            aspect-ratio: 1/1;
            overflow: hidden;
            border-radius: 6px;
            background: #111;
        }
        .recent-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Tombol Keranjang Bulat Putih dengan Logo Tas */
        .add-to-cart-icon {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: #fff;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000 !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
            z-index: 10;
            transition: 0.2s;
        }
        .add-to-cart-icon:hover {
            transform: scale(1.08);
        }

        /* ======================================================== */
        /* MODAL ADD TO CART CUSTOM - SEKARANG TEMA HITAM (DARK)    */
        /* ======================================================== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75); /* Gelap sedikit lebih tebal */
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            backdrop-filter: blur(5px);
        }
        .modal-box {
            background: #0a0a0a; /* Box Modal Hitam Elegan */
            color: #ffffff; /* Teks Utama Putih */
            width: 100%;
            max-width: 480px;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #1c1c1c; /* Border tipis gelap agar tidak mati */
            box-shadow: 0 10px 40px rgba(0,0,0,0.7);
            position: relative;
            animation: modalFadeIn 0.3s ease;
        }
        @keyframes modalFadeIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .modal-header h3 {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
        }
        .close-modal-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #fff; /* Tombol X jadi putih */
            opacity: 0.7;
            transition: 0.2s;
        }
        .close-modal-btn:hover {
            opacity: 1;
        }
        .modal-product-info {
            display: flex;
            background: #121212; /* Background info produk jadi abu-abu sangat gelap */
            padding: 12px;
            border-radius: 12px;
            gap: 15px;
            align-items: center;
            margin-bottom: 20px;
            border: 1px solid #1a1a1a;
        }
        .modal-product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .modal-product-details p {
            margin: 0;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
            color: #e0e0e0; /* Teks produk putih abu-abu */
        }
        .modal-label {
            font-size: 13px;
            font-weight: 600;
            color: #ff4d4d; /* Tetap merah menyala untuk kontras aksen */
            margin-bottom: 10px;
        }
        
        /* Size Box Options */
        .size-container {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .size-box {
            border: 1px solid #262626; /* Border box ukuran gelap */
            background: #121212;
            color: #fff;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.2s;
            min-width: 50px;
            text-align: center;
        }
        .size-box:hover {
            border-color: #ffffff; /* Hover berubah border putih */
            background: #1a1a1a;
        }
        .size-box.selected {
            border-color: #ffffff;
            background: #ffffff; /* Saat terpilih, box jadi putih pekat */
            color: #000000; /* Teks di dalam box yang dipilih jadi hitam */
        }

        /* Error Message "Please select size" */
        .size-error-msg {
            display: none;
            background: #241212; /* Background error gelap */
            color: #ff6b6b;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #3b1818;
            font-size: 13px;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        /* Qty Counter Modal Kotak Segi Empat */
        .modal-qty-container {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            border-top: 1px solid #1c1c1c; /* Garis pembatas atas gelap */
            padding-top: 20px;
        }
        .modal-qty-control {
            display: flex;
            align-items: center;
            border: 1px solid #262626;
            border-radius: 4px;
            overflow: hidden;
            background: #121212;
        }
        .modal-qty-btn {
            background: #121212;
            color: #fff;
            border: none;
            width: 36px;
            height: 36px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.2s;
        }
        .modal-qty-btn:hover {
            background: #222222;
        }
        .modal-qty-value {
            width: 45px;
            color: #fff;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            border-left: 1px solid #262626;
            border-right: 1px solid #262626;
            line-height: 36px;
            background: #0a0a0a;
        }

        /* Tombol Submit Utama Putih Bersih (Kontras Tinggi) */
        .btn-modal-submit {
            width: 100%;
            background: #ffffff; /* Diubah jadi putih agar dominan dan mudah dilihat */
            color: #000000; /* Teks tombol hitam */
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-modal-submit:hover {
            background: #cccccc; /* Redup sedikit saat hover */
        }

        /* Sticky Footer Modern */
        .sticky-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #000000;
            color: #ffffff;
            padding: 20px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 -5px 25px rgba(0,0,0,0.15);
        }
    </style>

    <div class="cart-container">
        <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 40px;">
            
            @if(Auth::check() && isset($keranjang) && $keranjang->count() > 0)
                <div style="text-align: center; padding: 60px 0 20px;">
                    <h2 style="letter-spacing: 6px; font-weight: 300;">CART</h2>
                </div>

                @foreach($keranjang as $item)
                <div class="cart-item">
                    <img src="{{ asset('assets/img/produk/' . $item->produk->poto) }}" class="product-img">
                    
                    <div style="flex-grow: 1;">
                        <span style="font-size: 10px; color: #666; letter-spacing: 1px; font-weight: 600;">PRE ORDER</span>
                        <h4 style="font-size: 15px; margin: 4px 0 6px; font-weight: 500; letter-spacing: 0.5px;">{{ $item->produk->nama }}</h4>
                        <p style="font-size: 13px; color: #777; margin: 0;">Size: {{ $item->ukuran ?? 'M' }}</p>
                        <p style="font-size: 15px; font-weight: 600; margin-top: 12px; letter-spacing: 0.5px;">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</p>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: flex-end; gap: 20px; min-width: 320px;">
                        
                        <a href="#" style="color: #777; font-size: 13px; text-decoration: none; border-bottom: 1px solid #444; padding-bottom: 1px; white-space: nowrap; transition: 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#777'">
                            Move to wishlist
                        </a>
                        
                        <form action="{{ route('keranjang.delete', $item->id_keranjang) }}" method="POST" style="margin: 0;">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #777; font-size: 13px; border-bottom: 1px solid #444; padding: 0 0 1px 0; cursor: pointer; white-space: nowrap; transition: 0.2s;" onmouseover="this.style.color='#ff4d4d'; this.style.borderColor='#ff4d4d'" onmouseout="this.style.color='#777'; this.style.borderColor='#444'" onclick="return confirm('Hapus item ini?')">
                                Remove
                            </button>
                        </form>

                        <form action="{{ route('keranjang.update', $item->id_keranjang) }}" method="POST" class="qty-form" style="margin: 0;">
                            @csrf
                            @method('PATCH')
                            <div class="qty-control">
                                <button type="button" class="qty-btn" onclick="updateQty(this, -1)">−</button>
                                <span class="qty-value">{{ $item->jumlah }}</span>
                                <input type="hidden" name="jumlah" class="qty-input" value="{{ $item->jumlah }}">
                                <button type="button" class="qty-btn" onclick="updateQty(this, 1)">+</button>
                            </div>
                        </form>

                    </div>
                </div>
                @endforeach

            @else
                <div class="empty-cart-section">
                    <h2>Cart</h2>
                    <p class="empty-msg">Your cart is empty</p>
                    <p class="empty-submsg">Discover products or log in to pick up where you left off.</p>
                    
                    <div class="empty-cart-actions">
                        <a href="{{ url('/') }}" class="btn-continue">Continue Shopping</a>
                        @if(!Auth::check())
                            <a href="{{ route('account.index') }}" class="btn-login-cart">Login</a>
                        @endif
                    </div>
                </div>
            @endif

<div style="margin-top: 90px; padding-bottom: 50px;">
    <h4 style="font-size: 13px; margin-bottom: 25px; font-weight: 600; color: #fff; text-transform: uppercase; letter-spacing: 2px;">Recently Ordered</h4>
    <div class="recent-grid">
        @php $recent = \App\Models\Produk::latest()->take(5)->get(); @endphp
        @foreach($recent as $p)
        <div class="recent-card" 
             style="cursor: pointer;"
             data-id="{{ $p->id }}"
             data-nama="{{ $p->nama }}"
             data-poto="{{ asset('assets/img/produk/' . $p->poto) }}">
            
            <div class="recent-img-container" style="position: relative;">
                
                <a href="/produk/{{ $p->id }}" style="display: block;">
                    <img src="{{ asset('assets/img/produk/' . $p->poto) }}" class="recent-img" style="width: 100%; display: block;">
                </a>
                
                <div class="add-to-cart-icon" onclick="event.preventDefault(); handleBagClick(this);">
                    <i class="bi bi-bag-plus" style="font-size: 15px;"></i>
                </div>
            </div>

            <p style="font-size: 13px; margin: 12px 0 4px; font-weight: 400; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; white-space: normal; line-height: 1.4;">
                <a href="/produk/{{ $p->id }}" style="color: #fff; text-decoration: none;">
                    {{ $p->nama }}
                </a>
            </p>
            
            <p style="font-size: 13px; color: #777; font-weight: 500; margin: 0;">
                Rp {{ number_format($p->harga, 0, ',', '.') }}
            </p>
        </div>
        @endforeach
    </div>
</div>

    <div class="modal-overlay" id="sizeModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Add to Cart</h3>
                <button class="close-modal-btn" onclick="closeSizeModal()"><i class="bi bi-x-lg"></i></button>
            </div>

            <div class="modal-product-info">
                <img id="modalImg" src="" class="modal-product-img">
                <div class="modal-product-details">
                    <p id="modalTitle"></p>
                </div>
            </div>

            <div class="modal-label">Size</div>
            <div class="size-container">
                <div class="size-box" onclick="selectSize(this, 'S')">S</div>
                <div class="size-box" onclick="selectSize(this, 'M')">M</div>
                <div class="size-box" onclick="selectSize(this, 'L')">L</div>
                <div class="size-box" onclick="selectSize(this, 'XL')">XL</div>
                <div class="size-box" onclick="selectSize(this, 'XXL')">XXL</div>
            </div>

            <div class="size-error-msg" id="sizeError">
                <i class="bi bi-exclamation-triangle"></i> Please select size
            </div>

            <div class="modal-qty-container">
                <div class="modal-qty-control">
                    <button type="button" class="modal-qty-btn" onclick="changeModalQty(-1)">−</button>
                    <div class="modal-qty-value" id="modalQtyDisplay">1</div>
                    <button type="button" class="modal-qty-btn" onclick="changeModalQty(1)">+</button>
                </div>
            </div>

            <button type="button" class="btn-modal-submit" onclick="submitAddToCart()">Add to Cart</button>
        </div>
    </div>

    @if(Auth::check() && isset($keranjang) && $keranjang->count() > 0)
    <div class="sticky-footer" style="background-color: #000; color: #fff; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #222;">
        <div>
            <p style="font-size: 12px; color: #777; margin: 0; text-transform: uppercase; letter-spacing: 0.5px;">
                Total Price ({{ $keranjang->sum('jumlah') }} items)
            </p>
        </div>

        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
            <p style="font-size: 22px; font-weight: 700; margin: 0; letter-spacing: 0.5px; color: #fff;">
                Rp {{ number_format($keranjang->sum(fn($i) => $i->produk->harga * $i->jumlah), 0, ',', '.') }}
            </p>
            
            <a href="{{ url('/checkout') }}" style="background-color: #111; color: #fff; text-decoration: none; font-size: 13px; font-weight: 600; padding: 12px 35px; border: 1px solid #444; border-radius: 4px; letter-spacing: 1px; text-transform: uppercase; transition: all 0.3s ease; display: inline-block; text-align: center;" onmouseover="this.style.backgroundColor='#fff'; this.style.color='#000'; this.style.borderColor='#fff'" onmouseout="this.style.backgroundColor='#111'; this.style.color='#fff'; this.style.borderColor='#444'">
                Checkout
            </a>
        </div>
    </div>
    @endif

    <script>
        // Variabel penampung data item aktif
        let selectedProductId = null;
        let selectedSizeValue = null;
        let currentModalQty = 1;

        // Membaca data attributes aman saat tombol diklik
        function handleBagClick(buttonElement) {
            const card = buttonElement.closest('.recent-card');
            
            const id = card.getAttribute('data-id');
            const nama = card.getAttribute('data-nama');
            const fotoUrl = card.getAttribute('data-poto');
            
            openSizeModal(id, nama, fotoUrl);
        }

        // Buka Pop-Up Modal & Pasang Data
        function openSizeModal(id, nama, fotoUrl) {
            selectedProductId = id;
            selectedSizeValue = null;
            currentModalQty = 1;

            document.getElementById('modalTitle').innerText = "PRE-ORDER | " + nama;
            document.getElementById('modalImg').src = fotoUrl;
            document.getElementById('modalQtyDisplay').innerText = "1";
            document.getElementById('sizeError').style.display = "none";

            document.querySelectorAll('.size-box').forEach(box => box.classList.remove('selected'));

            // Paksa tampil menggunakan flexbox
            const modal = document.getElementById('sizeModal');
            if (modal) {
                modal.style.setProperty('display', 'flex', 'important');
            }
        }

        // Tutup Pop-Up Modal
        function closeSizeModal() {
            document.getElementById('sizeModal').style.display = "none";
        }

        // Pilihan Ukuran Size S, M, L, XL, XXL
        function selectSize(element, size) {
            selectedSizeValue = size;
            document.getElementById('sizeError').style.display = "none";
            
            document.querySelectorAll('.size-box').forEach(box => box.classList.remove('selected'));
            element.classList.add('selected');
        }

        // Atur Jumlah Counter Qty di Dalam Modal
        function changeModalQty(change) {
            currentModalQty += change;
            if (currentModalQty < 1) currentModalQty = 1;
            document.getElementById('modalQtyDisplay').innerText = currentModalQty;
        }

        // Fungsi Kirim AJAX ke Backend Laravel
        function submitAddToCart() {
            if (!selectedSizeValue) {
                document.getElementById('sizeError').style.display = "flex";
                return;
            }

            fetch(`{{ url('/keranjang/tambah') }}/${selectedProductId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    ukuran: selectedSizeValue,
                    jumlah: currentModalQty
                })
            })
            .then(response => {
                if (response.status === 401) {
                    alert('Silahkan login terlebih dahulu untuk berbelanja!');
                    window.location.href = `{{ route('login') }}`;
                    return;
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success) {
                    closeSizeModal();
                    window.location.reload();
                } else if (data) {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan sistem.');
            });
        }

        // Counter Qty List Item Utama
        function updateQty(button, change) {
            const form = button.closest('.qty-form');
            const input = form.querySelector('.qty-input');
            const display = form.querySelector('.qty-value');
            
            let currentQty = parseInt(input.value) + change;
            
            if (currentQty >= 1) {
                input.value = currentQty;
                display.innerText = currentQty;
                form.submit();
            }
        }
    </script>
</x-app-layout>