<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Poseidon Store | Member Access</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Agar background tetap diam (fixed) saat konten di scroll */
        .bg-fixed-container {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7) contrast(1.1);
            transition: transform 8s linear;
        }

        .swiper-slide-active img {
            transform: scale(1.1);
        }

        .overlay-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.6) 100%);
            z-index: 1;
            pointer-events: none;
        }

        .login-card {
            z-index: 10;
            width: 100%;
            background: rgba(10, 10, 10, 0.65);
            backdrop-filter: blur(8px); /* Koreksi: harusnya backdrop-filter */
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased bg-black">
    
    <div class="bg-fixed-container">
        <div class="swiper topSwiper h-full">
            <div class="swiper-wrapper">
                @for ($i = 1; $i <= 5; $i++)
                <div class="swiper-slide">
                    <img src="{{ asset('assets/img/slider/foto P'.$i.'.jpg') }}">
                </div>
                @endfor
            </div>
        </div>
        <div class="overlay-gradient"></div>
    </div>

    <div class="min-h-screen flex flex-col items-center justify-center py-12 px-4 relative z-10">
        
        <div class="login-card sm:max-w-md mt-6 px-10 py-12 shadow-2xl rounded-3xl relative">
            
            <a href="{{ url('/') }}" class="absolute top-6 right-6 text-gray-400 hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>

            <div class="flex justify-center mb-8">
                <div class="bg-white p-3 rounded-2xl">
                     <x-application-logo class="w-auto h-12" />
                </div>
            </div>
            
            <h2 class="text-center text-sm font-black uppercase tracking-[0.5em] text-white mb-10 border-b border-white/10 pb-5">
                Member Access
            </h2>

            <div class="text-gray-200">
                {{ $slot }}
            </div>
        </div>

        <div class="mt-8 text-white/40 text-[10px] font-medium uppercase tracking-[1em]">
            &copy; {{ date('Y') }} POSEIDON REPRISAL
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Swiper(".topSwiper", {
                loop: true,
                effect: "fade",
                fadeEffect: { crossFade: true },
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                speed: 2500,
            });
        });
    </script>
</body>
</html>