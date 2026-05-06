<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman form login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Autentikasi user dengan standar bawaan Laravel.
     */
    public function login(Request $request)
    {
        // 1. Validasi form
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Auth attempt
        if (Auth::attempt($credentials)) {
            // 3. Jika berhasil, regenerate session & redirect
            $request->session()->regenerate();
            
            if (in_array(Auth::user()->role, ['dosen', 'mahasiswa'])) {
                return redirect()->intended(route('perhitungan.index'));
            }
            return redirect()->intended('/dashboard');
        }

        // 4. Jika gagal, kembalikan dengan pesan error spesifik
        return back()->withErrors([
            'username' => 'Kredensial tidak valid.',
        ])->onlyInput('username');
    }

    /**
     * Proses logout user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Mengamankan data sesi secara lengkap
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
