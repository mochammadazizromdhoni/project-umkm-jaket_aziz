<nav x-data="{ open: false, searchOpen: false, userMenuOpen: false }" class="bg-black border-b border-gray-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ Auth::check() && Auth::user()->role == 'admin' ? route('admin.dashboard') : route('pelanggan.index') }}" class="flex items-center gap-2 text-white hover:text-gray-200 transition">
                    <x-application-logo class="block h-8 w-auto fill-current text-white" />
                    <span class="text-lg font-bold tracking-widest">POSEIDON</span>
                </a>
            </div>

            <div class="hidden sm:flex items-center gap-8">
                @if(Auth::check() && Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-100 hover:text-white text-sm font-medium transition uppercase tracking-wider {{ request()->routeIs('admin.dashboard') ? 'text-white border-b-2 border-white' : '' }}">Dashboard Admin</a>
                @endif
            </div>

            <div class="hidden sm:flex items-center gap-5">
                @if(Auth::check() && Auth::user()->role == 'admin')
                    <div class="relative" @click.away="userMenuOpen = false">
                        <button @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-2 text-gray-300 hover:text-white transition focus:outline-none">
                            <span class="text-sm font-semibold">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 transition-transform duration-200" :class="{'rotate-180': userMenuOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="userMenuOpen" class="absolute right-0 mt-2 w-48 bg-[#111] border border-gray-800 rounded-md shadow-lg py-1 z-[100]" style="display: none;">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-gray-900 transition flex items-center gap-2">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('pelanggan.index') }}" class="text-white hover:text-gray-400 transition" title="Home">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21.75h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21.75h7.5" />
                        </svg>
                    </a>
                    <a href="{{ route('account.index') }}" class="text-white hover:text-gray-400 transition" title="My Account">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </a>
                    <a href="{{ route('keranjang.index') }}" class="relative text-white hover:text-gray-400 transition" title="Cart">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </a>
                    <button @click="searchOpen = true" class="text-white hover:text-gray-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    </button>
                @endif
            </div>
        </div>
    </div>
</nav>