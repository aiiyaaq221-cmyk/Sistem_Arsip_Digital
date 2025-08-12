<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next): Response
    {
        // // Cek apakah user login
        // if (Auth::check()) {
        //     // Jika user tidak aktif, logout dan arahkan ke login dengan pesan
        //     if (!Auth::user()->is_active) {
        //         Auth::logout();
        //         return redirect()->route('login')->with('error', 'Akun Anda sedang dinonaktifkan.');
        //     }

        //     // Lanjut jika role-nya admin
        //     if (Auth::user()->role == 'admin') {
        //         return $next($request);
        //     }
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request); // lanjut ke request berikutnya
        }

        // Jika bukan admin, redirect atau beri response error
        return redirect()->route('login')->with('error', 'Anda tidak memiliki akses.');
    }
        

        // Jika tidak memenuhi kondisi, tolak akses
    //     abort(401);
    // }
}
