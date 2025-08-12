<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Arsip;
use App\Models\Kategori;
use App\Models\LogAktifitas;
use App\Models\DownloadRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\StatusPermintaanAkses;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $notifikasi = auth()->user()->notifications; // ← Tambahkan di sini

        $kategori = Kategori::where('jenis', 'biasa')->get();

        $query = Arsip::with('kategori')
            ->whereHas('kategori', function ($q) {
                $q->where('jenis', 'biasa');
            })
            ->orderBy('tanggal_upload', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_file', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $semuaDokumen = $query->get();

        $dokumenTerbaru = Arsip::with('kategori')
            ->whereHas('kategori', function ($q) {
                $q->where('jenis', 'biasa');
            })
            ->orderBy('tanggal_upload', 'desc')
            ->take(3)
            ->get();

            $unreadNotifications = auth()->user()->unreadNotifications;
        // Tandai notifikasi sudah dibaca, jika ingin (opsional)
        auth()->user()->unreadNotifications()
            ->where('type', StatusPermintaanAkses::class)
            ->get()
            ->markAsRead();

        return view('karyawan.index', compact('dokumenTerbaru', 'semuaDokumen', 'kategori', 'notifikasi'));
    }




    public function markNotif(Request $request)
    {
        auth()->user()->unreadNotifications()
            ->where('type', StatusPermintaanAkses::class)
            ->get()
            ->markAsRead();

        return back();
    }
    
    public function kirimNotifikasi($arsip_id)
    {
        $arsip = Arsip::findOrFail('arsip_id');
        $user = User::find('karyawan_id'); // cari user tujuan notifikasi

        $user->notify(new StatusPermintaanAkses('diterima', $arsip));
    }

 
    public function upload(Request $request)
    {
        $request->validate([
            'nama_file' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'file' => 'required|mimes:pdf|max:2048',
        ]);

        $file = $request->file('file');
        $namaFileUnik = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/arsip', $namaFileUnik);

        Arsip::create([
            'nama_file' => $request->nama_file,
            'kategori_id' => $request->kategori_id,
            'file' => $namaFileUnik,
            'tanggal_upload' => now(),
            'status' => 'approved', 
            'user_id' => auth()->id(), 
            'akses_terbuka' => $request->filled('akses_terbuka') ? 1 : 0
        ]);

        $this->catatLog('Mengunggah Dokumen', (object)[
            'nama_file' => $request->nama_file
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil diunggah.');
    }







    public function myDownloadRequests()
    {
        $requests = DownloadRequest::where('user_id', auth()->id())->with('arsip')->latest()->get();
        return view('karyawan.download_requests', compact('requests'));
    }



    

    public function preview($id)
    {
        $arsip = Arsip::findOrFail($id);

        // Cek apakah file benar-benar ada sebelum mencatat log
        $filePath = storage_path('app/public/arsip/' . $arsip->file);
        if (!file_exists($filePath)) {
            return abort(404, 'File tidak ditemukan.');
        }

        $this->catatLog('Melihat Arsip', $arsip);

        return response()->file($filePath);
    }






   public function download($id)
    {
        $userId = auth()->id();

        $permintaan = \App\Models\PermintaanAkses::where('arsip_id', $id)
                        ->where('user_id', $userId)
                        ->where('status', 'diterima')
                        ->first();

        if (!$permintaan) {
            return back()->with('error', 'Permintaan akses belum diterima.');
        }

        $arsip = Arsip::findOrFail($id);

        $filePath = storage_path('app/public/arsip/' . $arsip->file);
        if (!file_exists($filePath)) {
            return abort(404, 'File tidak ditemukan.');
        }

        $this->catatLog('Mengunduh Dokumen', $arsip);

        return response()->download($filePath);
    }




    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'password' => 'nullable|string|min:6|confirmed',
            'photo' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/profile_photos', $filename);
            $user->photo = 'storage/profile_photos/' . $filename;
        }

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Tidak ada update name dan email di sini
        $user->save();

        return redirect()->route('karyawan.index')->with('success', 'Data berhasil diperbarui.');
    }




    public function show($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        // Jika bukan pemilik dokumen dan status bukan 'approved', tolak akses
        if (auth()->id() !== $dokumen->user_id && $dokumen->status !== 'approved') {
            return redirect()->back()->with('error', 'Dokumen terkunci');
        }

        return view('dokumen.show', compact('dokumen'));
    }




    public function logs()
    {
        $logs = LogAktifitas::with('user')->latest()->get();
        return view('admin.logs', compact('logs'));
    }






    private function catatLog($aksi, $arsip)
    {
        LogAktifitas::create([
            'user_id' => Auth::id(),
            'nama_file' => $arsip->nama_file,
            'aksi' => $aksi,
            'waktu' => now(),
        ]);
    }

    public function cekStatus()
    {
        $userId = auth()->id();

        $permintaan = \DB::table('permintaan_akses')
            ->where('user_id', $userId)
            ->latest()
            ->first();

        // Kalau tidak ada permintaan
        if (!$permintaan) {
            return response()->json(['status' => 'none']);
        }

        // Kalau status bukan pending dan belum dilihat, kirim data
        if ($permintaan->status !== 'pending' && $permintaan->sudah_dilihat == 0) {
            // Update jadi sudah dilihat
            \DB::table('permintaan_akses')
                ->where('id', $permintaan->id)
                ->update(['sudah_dilihat' => 1]);

            return response()->json([
                'status' => $permintaan->status,
                'keterangan' => $permintaan->keterangan ?? '',
            ]);
        }

        return response()->json(['status' => 'pending']);
    }

}

