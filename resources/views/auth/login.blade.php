<x-guest-layout>
    <div class="space-y-8">
        <div class="text-center flex flex-col items-center">
            <p class="text-[10px] uppercase tracking-[0.5em] text-gray-400 mb-2">Member Access</p>
            <p class="text-xs uppercase tracking-[0.2em] text-gray-500">Poseidon Reprisal</p>
            <h1 class="text-4xl font-black tracking-tight text-white mt-4">Login</h1>
            <p class="mt-3 text-sm text-gray-400">Masuk untuk melihat pesanan, keranjang, dan akses pre-order eksklusif.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            <div class="space-y-2">
                <label for="email" class="text-xs uppercase tracking-widest text-gray-400 ml-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 px-5 text-white focus:ring-2 focus:ring-white/20 focus:border-white/30 transition-all outline-none" placeholder="aziz@gmail.com" />
            </div>

            <div class="space-y-2">
                <label for="password" class="text-xs uppercase tracking-widest text-gray-400 ml-1">Password</label>
                <input id="password" type="password" name="password" required class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 px-5 text-white focus:ring-2 focus:ring-white/20 focus:border-white/30 transition-all outline-none" />
            </div>

            <div class="flex items-center justify-between text-xs text-gray-400">
                <label class="flex items-center gap-2 cursor-pointer hover:text-white transition">
                    <input type="checkbox" name="remember" class="rounded border-white/10 bg-white/5 text-white focus:ring-0" />
                    Remember me
                </label>
                <a href="javascript:void(0)" onclick="kirimBantuanReset()" class="text-red-500 hover:text-red-400 transition underline">Lupa password?? Mau reset?</a>
            </div>

            <button type="submit" class="w-full rounded-2xl bg-white text-black py-4 text-sm font-bold uppercase tracking-widest hover:bg-gray-200 transition-all active:scale-[0.98]">
                Login
            </button>
        </form>

        <p class="text-center text-xs text-gray-500">
            Belum punya akun? <a href="{{ route('register') }}" class="text-white underline underline-offset-4 font-bold">Daftar sekarang</a>
        </p>
    </div>

    <script>
    function kirimBantuanReset() {
        // 1. Ambil nilai email yang diketik oleh pelanggan
        let emailInput = document.getElementById('email').value.trim();

        // 2. Validasi apabila input email masih kosong
        if (emailInput === '') {
            alert('Silakan ketik Email Anda terlebih dahulu di kolom login, agar Admin tahu akun mana yang ingin di-reset!');
            document.getElementById('email').focus();
            return;
        }

        // 3. Konfirmasi ulang ke pelanggan
        let yakin = confirm("Apakah Anda yakin ingin meminta Admin mereset password untuk email: " + emailInput + "?");
        
        if (yakin) {
            // ⚠️ SILAKAN GANTI nomor ini dengan nomor WhatsApp Admin tokomu (awali dengan 62)
            let nomorAdmin = "6283178429415"; 
            
            // Format template pesan otomatis untuk Admin
            let teksPesan = "Halo Admin Poseidon, saya lupa password akun saya. Tolong bantu reset password untuk akun dengan email: *" + emailInput + "*";
            
            // Encode teks ke format URL aman
            let urlWA = "https://api.whatsapp.com/send?phone=" + nomorAdmin + "&text=" + encodeURIComponent(teksPesan);
            
            // Alihkan user ke WhatsApp web/aplikasi di tab baru
            window.open(urlWA, '_blank');
        }
    }
    </script>
</x-guest-layout>