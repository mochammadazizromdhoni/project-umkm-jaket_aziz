<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi disesuaikan dengan input form baru (Termasuk menambahkan validasi 'hp')
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'hp' => ['required', 'string', 'max:15'], // <--- Validasi untuk No HP / WhatsApp wajib diisi gess
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Proses Insert ke Database (Menyimpan field 'hp' yang didapat dari form register)
        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
            'hp' => $request->hp, // <--- Menangkap langsung inputan No HP/WhatsApp dari form gess
            'password' => Hash::make($request->password),
            'role' => 'pelanggan', // Memastikan default role saat register adalah pelanggan
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('pelanggan.index', absolute: false));
    }
}