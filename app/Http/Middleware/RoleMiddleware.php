<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Tahan setiap permintaan jika argumen Role tidak cocok dengan identitas Auth pengguna.
     * Dapat menerima argumen multiple role pisah koma.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek apakah tabel/kolom role relasi valid terdapat dalam parameter whitelist dari Web Routes
        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Akses Terbatas: Anda ("' . Auth::user()->role . '") tidak memiliki hak eskalasi izin atau hak operasional cukup untuk mengakses modul fungsionalitas laman ini.');
        }

        return $next($request);
    }
}
