<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Produk: ' . $produk->nama) }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                        <input 
                            type="text" 
                            id="nama" 
                            name="nama" 
                            value="{{ old('nama', $produk->nama) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent"
                            required
                        >
                        @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select 
                            id="kategori" 
                            name="kategori" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent"
                            required
                        >
                            @foreach(\App\Models\Kategori::all() as $k)
                                <option value="{{ $k->nama }}" {{ old('kategori', $produk->kategori) == $k->nama ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">Harga Jual (Rp)</label>
                            <input 
                                type="number" 
                                id="harga" 
                                name="harga" 
                                value="{{ old('harga', $produk->harga) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent"
                                required
                            >
                            @error('harga') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="diskon" class="block text-sm font-medium text-gray-700 mb-2">Diskon (%)</label>
                            <input 
                                type="number" 
                                id="diskon" 
                                name="diskon" 
                                min="0" 
                                max="100"
                                value="{{ old('diskon', $produk->diskon ?? 0) }}"
                                placeholder="Contoh: 20"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent"
                            >
                            @error('diskon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">Stok Produk</label>
                            <input 
                                type="number" 
                                id="stok" 
                                name="stok" 
                                min="0"
                                value="{{ old('stok', $produk->stok) }}"
                                placeholder="Contoh: 50"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent"
                                required
                            >
                            @error('stok') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 -mt-2">
                        <div></div>
                        <small class="text-gray-400 text-xs block">Ubah ke 0 jika masa promo diskon sudah berakhir.</small>
                        <small class="text-gray-400 text-xs block">Isi 0 jika produk sedang kosong/habis gess.</small>
                    </div>

                    <div>
                        <label for="poto" class="block text-sm font-medium text-gray-700 mb-2">Foto Produk</label>
                        @if($produk->poto)
                            <div class="mb-3">
                                <img src="{{ asset('assets/img/produk/' . $produk->poto) }}" alt="Preview" class="h-32 w-32 object-cover rounded-md border shadow-sm">
                                <span class="text-xs text-gray-500 mt-1 block">Foto saat ini</span>
                            </div>
                        @endif
                        <input 
                            type="file" 
                            id="poto" 
                            name="poto" 
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-black file:text-white hover:file:bg-gray-800"
                        >
                        <p class="text-gray-400 text-xs mt-1">Kosongkan jika tidak ingin mengubah foto gess.</p>
                        @error('poto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea 
                            id="deskripsi" 
                            name="deskripsi" 
                            rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent"
                            required
                        >{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                        @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="detail" class="block text-sm font-medium text-gray-700 mb-2">Detail Produk</label>
                        <textarea 
                            id="detail" 
                            name="detail" 
                            rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent"
                            placeholder="Detail bahan, ukuran, fit, dll."
                        >{{ old('detail', $produk->detail) }}</textarea>
                        @error('detail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <a href="{{ route('admin.produk') }}" class="px-4 py-2 bg-gray-200 text-gray-800 font-bold text-xs uppercase tracking-wider rounded-md hover:bg-gray-300 transition">
                            Batal
                        </a>
                        <button 
                            type="submit" 
                            class="px-5 py-2 bg-black text-white font-bold text-xs uppercase tracking-wider rounded-md hover:bg-gray-800 transition shadow"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>