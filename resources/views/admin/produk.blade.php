<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Manajemen Produk Poseidon') }}
            </h2>
            
            <button 
                x-data="" 
                x-on:click.prevent="$dispatch('open-modal', 'tambah-produk')"
                class="bg-white text-black px-4 py-2 rounded-md font-bold uppercase tracking-widest text-xs hover:bg-gray-200 transition shadow-md"
            >
                + Tambah Produk
            </button>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
@if(session('success'))
    <div class="mb-6 p-4 bg-black text-white rounded-lg shadow-md flex justify-between items-center">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="text-white font-bold text-lg leading-none">&times;</button>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 p-4 bg-red-600 text-white rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-2 border-b border-red-500 pb-2">
            <span class="font-bold uppercase text-xs tracking-wider">⚠️ Gagal Menyimpan Produk:</span>
            <button onclick="this.parentElement.parentElement.remove()" class="text-white font-bold text-lg leading-none">&times;</button>
        </div>
        <ul class="list-disc list-inside text-xs space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    @if($produk->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="border-b-2 border-black bg-gray-50">
                                <tr>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700 style-width: 15%;">Gambar</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700">Nama Produk</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700">Kategori</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700">Harga Normal</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700 text-center">Diskon</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700 text-center">Stok</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach($produk as $p)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4 px-4">
                                        @if($p->poto)
                                            <img src="{{ asset('assets/img/produk/' . $p->poto) }}" alt="{{ $p->nama }}" class="w-16 h-16 object-cover rounded border border-gray-300 shadow-sm">
                                        @else
                                            <div class="w-16 h-16 bg-gray-100 flex items-center justify-center rounded text-gray-400 text-xs italic border">
                                                No Photo
                                            </div>
                                        @endif
                                    </td>
                                    
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-gray-900">{{ $p->nama }}</div>
                                        <div class="text-xs text-gray-500 line-clamp-1 mt-0.5">{{ $p->deskripsi }}</div>
                                    </td>
                                    
                                    <td class="py-4 px-4 font-medium text-gray-600">
                                        {{ $p->kategori }}
                                    </td>
                                    
                                    <td class="py-4 px-4 font-semibold text-gray-900">
                                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                                    </td>
                                    
                                    <td class="py-4 px-4 text-center">
                                        @if($p->diskon > 0)
                                            <span class="px-2 py-0.5 bg-red-100 text-red-800 text-xs font-bold rounded border border-red-200">
                                                🔥 {{ $p->diskon }}% OFF
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs font-medium">-</span>
                                        @endif
                                    </td>
                                    
                                    <td class="py-4 px-4 text-center font-mono font-bold">
                                        @if($p->stok <= 5)
                                            <span class="text-red-600 bg-red-50 px-2 py-0.5 rounded border border-red-200 text-xs">{{ $p->stok }}</span>
                                        @else
                                            <span class="text-gray-900">{{ $p->stok }}</span>
                                        @endif
                                    </td>
                                    
                                    <td class="py-4 px-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.produk.edit', $p->id) }}" class="bg-gray-100 hover:bg-black hover:text-white text-gray-800 text-xs font-bold py-1.5 px-3 rounded uppercase tracking-wider transition">
                                                ✏️ Edit
                                            </a>
                                            
                                            <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ $p->nama }} gess?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-50 text-red-700 hover:bg-red-700 hover:text-white text-xs font-bold py-1.5 px-3 rounded uppercase tracking-wider transition border border-red-200">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg font-medium">Katalog produk toko kamu masih kosong gess.</p>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <x-modal name="tambah-produk" focusable>
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="p-6 text-left">
            @csrf
            <h3 class="text-base font-bold text-gray-900 border-b pb-3 mb-5 uppercase tracking-wider">
                Tambahkan Produk Katalog Baru
            </h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-700">Nama Produk</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="mt-1 block w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" required placeholder="Contoh: Poseidon Black Heavy T-Shirt">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-700">Harga Normal (Rp)</label>
                        <input type="number" name="harga" value="{{ old('harga') }}" class="mt-1 block w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" required placeholder="Contoh: 149000">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-700">Potongan Diskon (%)</label>
                        <input type="number" name="diskon" min="0" max="100" class="mt-1 block w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" placeholder="Opsional (0 - 100)">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-700">Jumlah Stok Awal</label>
                        <input type="number" name="stok" value="{{ old('stok') }}" class="mt-1 block w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" required placeholder="Contoh: 50">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-700">Pilih Kategori</label>
                    <select name="kategori" class="mt-1 block w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" required>
                        <option value="" disabled selected>-- Pilih Kategori Produk --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->nama }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-700">Unggah Foto Produk (Maks. 2MB)</label>
                    <input type="file" name="poto" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-black file:text-white hover:file:bg-gray-800" required>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-700">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="3" class="mt-1 block w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" required placeholder="Tulis deskripsi ringkas produk di sini..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-700">Detail Spesifikasi Produk</label>
                    <textarea name="detail" rows="4" class="mt-1 block w-full border-gray-300 focus:border-black focus:ring-black rounded-md shadow-sm" placeholder="Detail bahan, panduan ukuran, fit baju, dll."></textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3 pt-4 border-t">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Batal
                </x-secondary-button>

                <button type="submit" class="bg-black text-white px-6 py-2 rounded-md font-bold uppercase tracking-widest text-xs hover:bg-gray-800 transition shadow">
                    Simpan Katalog
                </button>
            </div>
        </form>
    </x-modal>
</x-app-layout>