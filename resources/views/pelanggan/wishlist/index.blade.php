<x-app-layout>
    <style>
        .wishlist-wrapper { background: #000; color: #fff; min-height: 100vh; font-family: 'Inter', sans-serif; padding: 40px 20px; }
        .wishlist-container { max-width: 1000px; margin: 0 auto; }
        .wishlist-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .wishlist-header h2 { font-size: 28px; font-weight: 700; }
        .wishlist-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .wishlist-card { background: #111; border: 1px solid #222; border-radius: 18px; overflow: hidden; transition: transform 0.2s ease, border-color 0.2s ease; }
        .wishlist-card:hover { transform: translateY(-3px); border-color: #333; }
        .wishlist-card img { width: 100%; height: 320px; object-fit: cover; display: block; }
        .wishlist-body { padding: 18px; }
        .wishlist-name { font-size: 16px; font-weight: 600; color: #fff; margin-bottom: 8px; line-height: 1.3; }
        .wishlist-price { color: #999; margin-bottom: 15px; }
        .wishlist-actions { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .btn-view { color: #fff; text-decoration: underline; font-size: 0.94rem; }
        .btn-remove { background: #d32f2f; color: #fff; border: none; border-radius: 10px; padding: 8px 12px; cursor: pointer; transition: background 0.2s ease; }
        .btn-remove:hover { background: #b92a2a; }
        .empty-state { text-align: center; padding: 80px 20px; color: #888; }
        .empty-state h4 { color: #fff; margin-bottom: 10px; }
    </style>

    <div class="wishlist-wrapper">
        <div class="wishlist-container">
            <div class="wishlist-header">
                <h2>Wishlist Saya</h2>
                <a href="{{ route('pelanggan.index') }}" class="btn-view">Kembali ke Produk</a>
            </div>

            @if($wishlistItems->isEmpty())
                <div class="empty-state">
                    <h4>Wishlist kosong</h4>
                    <p>Tekan ikon hati pada produk untuk menambahkannya ke wishlist.</p>
                </div>
            @else
                <div class="wishlist-grid">
                    @foreach($wishlistItems as $item)
                        @if($item->produk)
                        <div class="wishlist-card">
                            <img src="{{ asset('assets/img/produk/'.$item->produk->poto) }}" alt="{{ $item->produk->nama }}">
                            <div class="wishlist-body">
                                <div class="wishlist-name">{{ $item->produk->nama }}</div>
                                <div class="wishlist-price">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</div>
                                <div class="wishlist-actions">
                                    <a href="{{ route('pelanggan.produk.show', $item->produk->id) }}" class="btn-view">Lihat Produk</a>
                                    <form method="POST" action="{{ route('wishlist.remove', $item->produk->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-remove">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
