<x-guest-layout>
    <div class="space-y-8">
        <div class="text-center">
            <p class="text-xs uppercase tracking-[0.45em] text-gray-400 mb-4">Poseidon Reprisal</p>
            <h1 class="text-4xl font-black tracking-tight text-white">Create Account</h1>
            <p class="mt-3 text-sm text-gray-300">Buat akun untuk mendapatkan poin, voucher gratis, dan akses news drop lebih awal.</p>
        </div>

        <div class="space-y-4">
            <x-auth-validation-errors class="text-sm text-red-300" :errors="$errors" />
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div class="space-y-2">
                <label for="nama" class="text-sm uppercase tracking-[0.16em] text-gray-300">Your Full Name</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required autofocus autocomplete="name" class="w-full rounded-3xl border border-white/10 bg-white/5 py-3 px-4 text-white placeholder:text-gray-500 focus:outline-none focus:border-white/20" />
                <x-input-error :messages="$errors->get('nama')" class="mt-2 text-sm text-red-300" />
            </div>

            <div class="space-y-2">
                <label for="username" class="text-sm uppercase tracking-[0.16em] text-gray-300">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autocomplete="username" class="w-full rounded-3xl border border-white/10 bg-white/5 py-3 px-4 text-white placeholder:text-gray-500 focus:outline-none focus:border-white/20" />
                <x-input-error :messages="$errors->get('username')" class="mt-2 text-sm text-red-300" />
            </div>

            <div class="space-y-2">
                <label for="email" class="text-sm uppercase tracking-[0.16em] text-gray-300">Your Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-3xl border border-white/10 bg-white/5 py-3 px-4 text-white placeholder:text-gray-500 focus:outline-none focus:border-white/20" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-300" />
            </div>

            <div class="space-y-2">
                <label for="hp" class="text-sm uppercase tracking-[0.16em] text-gray-300">Phone Number / WhatsApp</label>
                <input id="hp" name="hp" type="text" value="{{ old('hp') }}" placeholder="Contoh: 08123456789" class="w-full rounded-3xl border border-white/10 bg-white/5 py-3 px-4 text-white placeholder:text-gray-500 focus:outline-none focus:border-white/20" />
                <x-input-error :messages="$errors->get('hp')" class="mt-2 text-sm text-red-300" />
            </div>

            <div class="space-y-2">
                <label for="password" class="text-sm uppercase tracking-[0.16em] text-gray-300">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-3xl border border-white/10 bg-white/5 py-3 px-4 text-white placeholder:text-gray-500 focus:outline-none focus:border-white/20" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-300" />
            </div>

            <div class="space-y-2">
                <label for="password_confirmation" class="text-sm uppercase tracking-[0.16em] text-gray-300">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-3xl border border-white/10 bg-white/5 py-3 px-4 text-white placeholder:text-gray-500 focus:outline-none focus:border-white/20" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-300" />
            </div>

            <button type="submit" class="w-full rounded-full bg-white text-black py-3 text-sm font-semibold uppercase tracking-[0.15em]">Sign Up</button>
        </form>

        <p class="text-center text-sm text-gray-400">Sudah punya akun? <a href="{{ route('login') }}" class="text-white underline">Login di sini</a></p>
    </div>
</x-guest-layout>