<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Models\Arsip;
use ZipArchive;
use League\Csv\Writer;
use Illuminate\Support\Str;

class ArsipBackupController extends Controller
{
    public function downloadBackup()
    {
        $arsip = Arsip::all();
        if ($arsip->isEmpty()) {
            return back()->with('error', 'Data arsip kosong.');
        }

        $backupPath = storage_path('app/backup_web');
        $fileCsvPath = $backupPath . '/arsip.csv';
        $filesDir = $backupPath . '/files';

        // Bersihkan dan buat ulang folder
        if (file_exists($backupPath)) {
            \File::deleteDirectory($backupPath);
        }
        \File::makeDirectory($filesDir, 0777, true);

        // Buat file CSV
        $csv = Writer::createFromPath($fileCsvPath, 'w+');
        $csv->insertOne(['no_dokumen', 'nama_file', 'kategori_id', 'file', 'tanggal_upload', 'deskripsi']);

        foreach ($arsip as $item) {
            $csv->insertOne([
                $item->no_dokumen,
                $item->nama_file,
                $item->kategori_id,
                $item->file,
                $item->tanggal_upload,
                $item->deskripsi,
            ]);

            // Salin file PDF
            $sourcePath = storage_path('app/public/arsip/' . $item->file);
            $destPath = $filesDir . '/' . $item->file;
            if (file_exists($sourcePath)) {
                copy($sourcePath, $destPath);
            }
        }

        // Buat file ZIP
        $zipFileName = 'arsip_backup_' . now()->format('Ymd_His') . '.zip';
        $zipFilePath = storage_path('app/' . $zipFileName);

        $zip = new ZipArchive;
        if ($zip->open($zipFilePath, ZipArchive::CREATE) === TRUE) {
            $zip->addFile($fileCsvPath, 'arsip.csv');

            $pdfFiles = \File::files($filesDir);
            foreach ($pdfFiles as $file) {
                $zip->addFile($file->getRealPath(), 'files/' . $file->getFilename());
            }

            $zip->close();
        }

        // Kirim file ZIP sebagai download
        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    }
}
