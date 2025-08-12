<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Karyawan
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
    {
    //     if (Auth::check()) {
    //         if (!Auth::user()->is_active) {
    //             Auth::logout();
    //             return redirect()->route('login')->with('error', 'Akun Anda sedang dinonaktifkan.');
    //         }

    //         if (Auth::user()->role === 'karyawan') {
    //             return $next($request);
    //         }
     if (auth()->check() && auth()->user()->role === 'karyawan') {
            return $next($request); 
        }

        // Jika bukan karyawan, redirect atau beri response error
        return redirect()->route('login')->with('error', 'Anda tidak memiliki akses.');
        }

    //     abort(401);
    // }
}
