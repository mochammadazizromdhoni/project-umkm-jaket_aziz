<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Data Pelanggan Terdaftar') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-black text-white rounded-lg shadow-md flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-white font-bold">&times;</button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    @if($pelanggan->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="border-b-2 border-black bg-gray-50">
                                <tr>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700">Username</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700">Nama Lengkap</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700">Email Resmi</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700">No HP / WhatsApp</th>
                                    <th class="py-3 px-4 text-xs font-bold uppercase text-gray-700 text-center">Aksi Keamanan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($pelanggan as $p)
                                <tr>
                                    <td class="py-4 px-4 bg-gray-50 text-gray-800 font-medium">
                                        {{ $p->username ? '@'.$p->username : '-' }}
                                    </td>

                                    <td class="py-4 px-4 font-semibold text-gray-900">{{ $p->nama ?? $p->name }}</td>
                                    
                                    <td class="py-4 px-4 text-gray-600 font-mono text-xs">{{ $p->email }}</td>
                                    
                                    <td class="py-4 px-4 text-gray-700 font-mono">
                                        {{ $p->hp ?? $p->no_hp ?? '-' }}
                                    </td>
                                    
                                    <td class="py-4 px-4 text-center">
                                        <button 
                                            x-data="" 
                                            x-on:click.prevent="$dispatch('open-modal', 'reset-password-{{ $p->id }}')"
                                            class="bg-black hover:bg-gray-800 text-white text-xs font-bold py-1.5 px-3 rounded transition shadow-sm uppercase tracking-wider"
                                        >
                                            🔑 Reset Password
                                        </button>
                                    </td>
                                </tr>

                                <x-modal name="reset-password-{{ $p->id }}" focusable>
                                    <div class="p-6">
                                        <h3 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5 uppercase tracking-wide">
                                            Reset Password Keamanan Akun
                                        </h3>
                                        
                                        <div class="mb-5 p-4 bg-red-50 text-sm text-red-800 rounded-xl border border-red-200 space-y-2">
                                            <p class="font-bold">⚠️ PERINGATAN SISTEM:</p>
                                            <p>Anda akan mereset paksa kata sandi milik pelanggan: <strong class="text-black underline">{{ $p->nama ?? $p->name }}</strong> ({{ $p->email }}).</p>
                                            <p class="text-xs text-gray-600 bg-white p-2 rounded border mt-2 font-mono">Setelah tombol ditekan, password akun terkait akan langsung berubah otomatis menjadi: <span class="font-bold text-red-600 bg-red-100 px-1 rounded">12345678</span></p>
                                        </div>

                                        <form action="{{ route('admin.pelanggan.reset_password', $p->id) }}" method="POST">
                                            @csrf
                                            
                                            <div class="flex justify-end gap-2 mt-6 pt-4 border-t">
                                                <x-secondary-button x-on:click="$dispatch('close')">
                                                    Batal
                                                </x-secondary-button>
                                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold text-xs uppercase tracking-widest rounded transition shadow">
                                                    Ya, Eksekusi Reset!
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </x-modal>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-base">Belum ada pelanggan terdaftar dalam database gess.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>