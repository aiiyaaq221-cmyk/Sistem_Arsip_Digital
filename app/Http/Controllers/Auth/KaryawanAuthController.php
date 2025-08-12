<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KaryawanAuthController extends Controller
{
    // Tampilkan form login karyawan
    public function showKaryawanLogin()
    {
        return view('auth.karyawan-login');
    }

    // Proses login karyawan
    public function karyawanLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cek login dengan role karyawan
        if (Auth::attempt(array_merge($credentials, ['role' => 'karyawan']))) {
            $request->session()->regenerate();

            return redirect()->intended('karyawan.index'); // Ganti sesuai dashboard karyawan
        }

        return back()->withErrors([
            'email' => 'Email atau password salah, atau bukan karyawan.',
        ])->onlyInput('email');
    }

    // Logout karyawan (optional)
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('karyawan-login');
    }
}
