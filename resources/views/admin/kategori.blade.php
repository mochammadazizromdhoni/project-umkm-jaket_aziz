<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Kelola Kategori Produk') }}
            </h2>
            
            <button 
                x-data="" 
                x-on:click.prevent="$dispatch('open-modal', 'tambah-kategori')"
                class="bg-white text-black px-4 py-2 rounded-md font-bold uppercase tracking-widest text-xs hover:bg-gray-200 transition shadow-md"
            >
                + Tambah Kategori
            </button>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-black text-white rounded-lg shadow-md flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-white font-bold">&times;</button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    @if($kategori->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="border-b-2 border-black bg-gray-50">
                                <tr>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700">Nama Kategori</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700">Deskripsi</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($kategori as $k)
                                <tr>
                                    <td class="py-4 px-4 font-semibold text-gray-900">{{ $k->nama }}</td>
                                    <td class="py-4 px-4 text-gray-600">
                                        {{ $k->deskripsi ?? '-' }}
                                    </td>
                                    <td class="py-4 px-4 text-center space-x-2">
                                        <a href="{{ route('admin.kategori.edit', $k->id) }}" class="bg-black hover:bg-gray-800 text-white text-xs font-bold py-1.5 px-3 rounded transition shadow-sm">
                                            📝 Edit
                                        </a>
                                        <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $k->nama }} gess? Semua produk dalam kategori ini mungkin akan terpengaruh.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-1.5 px-3 rounded transition shadow-sm">
                                                🗑️ Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-base">Belum ada kategori produk yang terdaftar gess.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <x-modal name="tambah-kategori" focusable>
        <div class="p-6">
            <h2 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5 uppercase tracking-wide">
                {{ __('Tambah Kategori Baru') }}
            </h2>

            <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="nama" class="block text-xs font-bold uppercase text-gray-700 mb-2">Nama Kategori</label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        placeholder="Contoh: T-Shirt, Outerwear, Accessories"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent"
                        required
                    >
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-bold uppercase text-gray-700 mb-2">Deskripsi (Opsional)</label>
                    <textarea 
                        id="deskripsi" 
                        name="deskripsi" 
                        rows="3"
                        placeholder="Deskripsi singkat tentang kategori ini..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent"
                    ></textarea>
                    @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-2 mt-6 pt-4 border-t">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Batal') }}
                    </x-secondary-button>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-black text-white text-xs font-bold uppercase tracking-widest rounded hover:bg-gray-800 transition shadow">
                        Tambah Kategori
                    </button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>