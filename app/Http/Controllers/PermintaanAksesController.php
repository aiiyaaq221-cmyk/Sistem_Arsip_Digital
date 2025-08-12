<?php
namespace App\Http\Controllers;

use App\Models\PermintaanAkses;
use App\Models\Arsip;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Notifications\StatusPermintaanAkses;

class PermintaanAksesController extends Controller
{
    public function index()
    {
        $karyawan_id = Auth::id(); // Mengambil ID karyawan yang sedang login
        $user = User::find($karyawan_id); // (Opsional jika tidak digunakan)

        $permintaan = PermintaanAkses::with(['user', 'arsip'])
            ->latest()
            ->get();

        return view('admin.permintaan.index', compact('permintaan'));
    }



    public function kirimPermintaan($arsipId)
    {
        $arsip = Arsip::findOrFail($arsipId);
        
        $sudahAda = PermintaanAkses::where('user_id', Auth::id())
                    ->where('arsip_id', $arsipId)->where('status', 'pending')->exists();

        if ($sudahAda) {
            return back()->with('info', 'Permintaan sudah dikirim.');
        }

        PermintaanAkses::create([
            'user_id' => Auth::id(),
            'arsip_id' => $arsipId,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Permintaan akses berhasil dikirim.');
    }



    public function updateStatus($id, $status)
    {
        $permintaan = PermintaanAkses::findOrFail($id);
        $dokumen = Arsip::findOrFail($permintaan->arsip_id);
        $user = User::findOrFail($permintaan->user_id);

        
        $permintaan->status = $status;
        $permintaan->save();

        
        $user->notify(new StatusPermintaanAkses($status, $dokumen));

        return back()->with('success', 'Status berhasil diperbarui dan notifikasi dikirim.');
    }

}


