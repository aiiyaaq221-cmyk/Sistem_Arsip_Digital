<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Arsip;
use App\Models\Kategori;
use App\Imports\ArsipImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $query = Arsip::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                 $q->where('file', 'like', '%' . $search . '%')
                    ->orWhere('file', 'like', "%$search%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_upload', $request->tanggal);
        }

        $arsips = $query->orderBy('no_dokumen', 'asc')->get();
        $kategoris = Kategori::all();

        return view('admin.index', compact('arsips', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.create', compact('kategoris'));
    }




   public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_file' => 'required|string|max:255',
                'kategori_id' => 'required|exists:kategori,id',
                'file' => 'required|mimes:pdf|max:2048', 
                'tanggal_upload' => 'required|date',
                'deskripsi' => 'nullable|string',
                'akses_terbuka' => 'nullable|boolean', 
            ], [
                'file.mimes' => 'File harus berformat PDF.',
                'file.max' => 'Ukuran file maksimal 2 MB.',
            ]);

            // Ambil kode kategori
            $kategori = Kategori::findOrFail($request->kategori_id);
            $kodeKategori = strtolower(substr($kategori->nama, 0, 3));

            // Ambil nomor dokumen terakhir
            $maxNumber = DB::table('arsip')
                ->where('no_dokumen', 'like', '%-' . $kodeKategori)
                ->selectRaw("MAX(CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(no_dokumen, '-', 2), '-', -1) AS UNSIGNED)) as max_number")
                ->value('max_number');

            $nextNumber = $maxNumber ? $maxNumber + 1 : 1;
            $noUrut = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $noDokumen = 'ARS-' . $noUrut . '-' . $kodeKategori;

            // Upload file
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('arsip', $fileName, 'public');

            // Simpan data
            Arsip::create([
                'no_dokumen' => $noDokumen,
                'nama_file' => $request->nama_file,
                'file' => $fileName,
                'kategori_id' => $request->kategori_id,
                'akses_terbuka' => $request->filled('akses_terbuka') ? 1 : 0, 
                'tanggal_upload' => $request->tanggal_upload,
                'deskripsi' => $request->deskripsi,
            ]);

            return redirect()->route('admin.index')->with('success', 'Dokumen berhasil diarsipkan.');
        } catch (\Exception $e) {
            return redirect()->route('admin.index')->with('error', 'Terjadi kesalahan saat mengarsipkan dokumen.');
        }
    }







    public function edit($id)
    {
        $arsip = Arsip::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.edit', compact('arsip', 'kategoris'));
    }



    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diterima,ditolak',
            'keterangan' => 'nullable|string'
        ]);

        \DB::table('permintaan_akses')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'keterangan' => $request->keterangan,
                'sudah_dilihat' => 0 // reset supaya karyawan dapat notifikasi lagi
            ]);

        return back()->with('success', 'Status permintaan berhasil diperbarui.');
    }

    public function update(Request $request, $id)
    {
        try {
            $arsip = Arsip::findOrFail($id);

            $request->validate([
                'nama_file' => 'required|string',
                'kategori_id' => 'required|exists:kategori,id',
                'file' => 'nullable|mimes:pdf|max:2048', // hanya PDF
                'tanggal_upload' => 'required|date',
                'deskripsi' => 'nullable|string',
            ], [
                'file.mimes' => 'File harus berformat PDF.',
                'file.max' => 'Ukuran file maksimal 2 MB.',
            ]);

            $data = [
                'nama_file' => $request->nama_file,
                'kategori_id' => $request->kategori_id,
                'tanggal_upload' => $request->tanggal_upload,
                'deskripsi' => $request->deskripsi,
            ];

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = $arsip->no_dokumen . '.pdf'; // langsung pakai .pdf

                if (Storage::disk('public')->exists('arsip/' . $arsip->file)) {
                    Storage::disk('public')->delete('arsip/' . $arsip->file);
                }

                $file->storeAs('arsip', $fileName, 'public');
                $data['file'] = $fileName;
            }

            $arsip->update($data);

            return redirect()->route('admin.index')->with('success', 'Dokumen berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('admin.index')->with('error', 'Terjadi kesalahan saat memperbarui arsip.');
        }
    }





    public function preview($id)
    {
        $arsip = Arsip::findOrFail($id);
        return view('admin.preview', compact('arsip'));
    }



    

   public function download($id)
    {
        $arsip = Arsip::findOrFail($id);

        $filePath = storage_path('app/public/arsip/' . $arsip->file);
        if (!file_exists($filePath)) {
            return abort(404, 'File tidak ditemukan.');
        }

        return response()->download($filePath);
    }



    // public function toggleAktif($id)
    // {
    //     $user = User::findOrFail($id);
    //     $user->is_active = !$user->is_active;
    //     $user->save();

    //     return back()->with('success', 'Status user berhasil diperbarui.');
    // }

    public function downloadpermintaan($id)
    {
        $arsip = Arsip::findOrFail($id);

        if (Auth::user()->role == 'karyawan') {
            $izin = PermintaanAkses::where('user_id', Auth::id())
                ->where('arsip_id', $id)
                ->where('status', 'diterima')
                ->exists();

            if (! $izin) {
                return back()->with('error', 'Anda belum diberi akses untuk mendownload file ini.');
            }
        }

        return Storage::download('app/public/arsip/' . $arsip->file);
    }

}

