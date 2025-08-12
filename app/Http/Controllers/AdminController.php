<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Arsip;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $arsipTerbaru = Arsip::with('kategori')
                        ->orderBy('id', 'desc')
                        ->take(5)
                        ->get();

        $totalArsip = Arsip::count();
        $jumlahPengguna = User::count(); 
        $jumlahKategori = Kategori::count();; 

        return view('dashboard', compact(
            'arsipTerbaru',
            'totalArsip',
            'jumlahPengguna',
            'jumlahKategori'
        ));
    }

   

   public function store(Request $request)
    {
        // Auto-format: hapus semua karakter non-digit dari NIP
        $request->merge([
            'nip' => preg_replace('/\D/', '', $request->nip),
        ]);

        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'nip'      => 'required|digits:18|unique:users,nip',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,karyawan',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'nip'      => $request->nip,
            'password' => bcrypt($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->back()->with('success', 'Karyawan berhasil ditambahkan.');
    }




    public function create()
    {
       $karyawans = User::whereIn('role', ['admin', 'karyawan'])->get();
        return view('admin.kelola_karyawan', compact('karyawans'));
    }


    public function update(Request $request, $id)
    {
        // Auto-format: hapus semua karakter non-digit dari NIP
        $request->merge([
            'nip' => preg_replace('/\D/', '', $request->nip),
        ]);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'nip'      => 'required|digits:18|unique:users,nip,' . $id,
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,karyawan',
        ]);

        $karyawan = User::findOrFail($id);

        $karyawan->name  = $request->name;
        $karyawan->email = $request->email;
        $karyawan->nip   = $request->nip;
        $karyawan->role   = $request->role;

        if ($request->filled('password')) {
            $karyawan->password = Hash::make($request->password);
        }

        $karyawan->save();

        return redirect()->route('admin.kelola_karyawan')->with('success', 'Karyawan berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $karyawan = User::findOrFail($id);
        $karyawan->delete();

        return redirect()->route('admin.kelola_karyawan')->with('success', 'Karyawan berhasil dihapus.');
    }
}


