<x-app-layout>
    <div class="min-h-screen bg-[#05070d] text-white">
        <style>
            .profile-card {
                background: rgba(255,255,255,0.04);
                border: 1px solid rgba(255,255,255,0.08);
                box-shadow: 0 24px 80px rgba(0,0,0,0.18);
            }
            .profile-card h2,
            .profile-card h3,
            .profile-card p,
            .profile-card label,
            .profile-card span {
                color: #f8f9fb;
            }
            .profile-card .text-gray-900 { color: #fff !important; }
            .profile-card .text-gray-600 { color: rgba(255,255,255,0.65) !important; }
            .profile-card .bg-white { background: rgba(255,255,255,0.06) !important; }
            .profile-card .border-gray-200 { border-color: rgba(255,255,255,0.12) !important; }
            .profile-card .border-gray-300 { border-color: rgba(255,255,255,0.12) !important; }
            .profile-card .shadow-sm { box-shadow: 0 10px 30px rgba(0,0,0,0.12) !important; }
            .profile-card .rounded-lg { border-radius: 24px !important; }
            .profile-card .text-gray-500 { color: rgba(255,255,255,0.55) !important; }
            .profile-card input, .profile-card textarea {
                background: rgba(255,255,255,0.08) !important;
                color: #fff !important;
                border-color: rgba(255,255,255,0.12) !important;
            }
            .profile-card input::placeholder,
            .profile-card textarea::placeholder {
                color: rgba(255,255,255,0.55) !important;
            }
            .profile-card .btn-primary,
            .profile-card .bg-black {
                background: #f8f9fb !important;
                color: #05070d !important;
            }
            .profile-card .btn-danger {
                background: #dc3545 !important;
                border-color: #dc3545 !important;
            }
            .profile-card .text-sm { color: rgba(255,255,255,0.75) !important; }
            .profile-header {
                border: 1px solid rgba(255,255,255,0.08);
                background: rgba(255,255,255,0.04);
                border-radius: 2rem;
                padding: 1.5rem;
            }
            .profile-header h1 { font-size: 2.25rem; line-height: 1.05; }
            .icon-card {
                display: inline-flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.55rem;
                padding: 1rem;
                border-radius: 24px;
                border: 1px solid rgba(255,255,255,0.08);
                background: rgba(255,255,255,0.04);
                text-decoration: none;
                color: #fff;
                transition: transform .2s ease, border-color .2s ease, background .2s ease;
            }
            .icon-card:hover,
            .icon-card.active {
                transform: translateY(-2px);
                border-color: rgba(255,255,255,0.16);
                background: rgba(255,255,255,0.08);
            }
            .icon-card span { font-size: 0.75rem; color: rgba(255,255,255,0.75); }
            .profile-action {
                border-radius: 999px;
                background: rgba(255,255,255,0.06);
                border: 1px solid rgba(255,255,255,0.12);
                color: #fff;
                padding: 0.85rem 1.25rem;
            }
            .profile-action:hover { background: rgba(255,255,255,0.1); }
        </style>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="mb-10 grid gap-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="space-y-4">
                        <a href="{{ route('pelanggan.index') }}" class="inline-flex items-center gap-3 text-white text-sm uppercase tracking-[0.35em]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            POSEIDON
                        </a>
                        <div class="profile-header">
                            <p class="text-xs uppercase tracking-[0.32em] text-white/50 mb-3">Buyer - Account Information</p>
                            <h1 class="text-4xl font-black tracking-tight">My Profile Info</h1>
                            <p class="text-sm text-white/60 max-w-2xl mt-3">Kelola profil, lihat status pesanan, dan perbarui keamanan akun Anda dengan desain yang rapi.</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-4 gap-3 w-full sm:w-auto">
                        <a href="{{ route('profile.edit') }}" class="icon-card active"><i class="bi bi-person text-xl"></i><span>Profile</span></a>
                        <a href="{{ route('pelanggan.riwayat') }}" class="icon-card"><i class="bi bi-clock-history text-xl"></i><span>Orders</span></a>
                        <a href="{{ route('keranjang.index') }}" class="icon-card"><i class="bi bi-bag text-xl"></i><span>Cart</span></a>
                        <form method="POST" action="{{ route('logout') }}" class="icon-card p-0">
                            @csrf
                            <button type="submit" class="w-full h-full inline-flex flex-col items-center justify-center gap-2 text-white">
                                <i class="bi bi-box-arrow-right text-xl"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <aside class="lg:col-span-4 profile-card rounded-[32px] p-6">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-16 h-16 rounded-3xl bg-white/10 flex items-center justify-center text-white text-2xl font-black">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
                            <div>
                                <p class="text-sm uppercase tracking-[0.24em] text-white/50 mb-1">Akun</p>
                                <h2 class="text-xl font-semibold">{{ Auth::user()->name }}</h2>
                                <p class="text-sm text-white/60">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="rounded-3xl border border-white/10 p-4">
                                <p class="text-xs uppercase tracking-[0.24em] text-white/50 mb-2">Role</p>
                                <p class="font-semibold">{{ Auth::user()->role }}</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 p-4">
                                <p class="text-xs uppercase tracking-[0.24em] text-white/50 mb-2">Telepon</p>
                                <p>{{ Auth::user()->hp ?? '-' }}</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 p-4">
                                <p class="text-xs uppercase tracking-[0.24em] text-white/50 mb-2">Alamat</p>
                                <p>{{ Auth::user()->alamat ?? 'Belum diisi' }}</p>
                            </div>
                        </div>
                    </aside>

                    <main class="lg:col-span-8 space-y-6">
                        <div class="profile-card rounded-[32px] p-6">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                                <div>
                                    <p class="text-sm uppercase tracking-[0.24em] text-white/50 mb-2">Profile Info</p>
                                    <h2 class="text-2xl font-semibold">My Profile Info</h2>
                                </div>
                                <a href="{{ route('pelanggan.riwayat') }}" class="profile-action">Lihat Riwayat Pesanan</a>
                            </div>
                            @include('profile.partials.update-profile-information-form')
                        </div>

                        <div class="profile-card rounded-[32px] p-6">
                            <div class="mb-8">
                                <p class="text-sm uppercase tracking-[0.24em] text-white/50 mb-2">Security</p>
                                <h2 class="text-2xl font-semibold">Update Password</h2>
                            </div>
                            @include('profile.partials.update-password-form')
                        </div>

                        <div class="rounded-[32px] p-6 border border-red-500/20 bg-[#220c0f]">
                            <div class="mb-6">
                                <p class="text-sm uppercase tracking-[0.24em] text-red-300/70 mb-2">Danger Zone</p>
                                <h2 class="text-2xl font-semibold text-red-100">Delete Account</h2>
                                <p class="text-white/70">Jika ingin menghapus akun, pastikan sudah mem-backup data penting.</p>
                            </div>
                            @include('profile.partials.delete-user-form')
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
