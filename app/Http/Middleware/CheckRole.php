<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Mengecek apakah role user ada di dalam daftar role yang diperbolehkan
        // Sesuai tabel tb_user kita yang punya kolom 'role'
        if (in_array($request->user()->role, $roles)) {
            return $next($request);
        }

        // Jika tidak sesuai, kembalikan ke halaman utama
        return redirect('/');
    }
}