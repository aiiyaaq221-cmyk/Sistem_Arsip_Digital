<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Arsip; 
use League\Csv\Writer;
use SplTempFileObject;

class BackupArsipCommand extends Command
{
    protected $signature = 'arsip:backup';
    protected $description = 'Backup data arsip ke CSV dan salin file PDF ke folder backup';

    public function handle()
    {
        $arsipData = Arsip::all();

        if ($arsipData->isEmpty()) {
            $this->info("Tidak ada data arsip.");
            return;
        }

        $backupPath = storage_path('app/backup');
        $filePath = $backupPath . '/arsip.csv';
        $pdfPath = $backupPath . '/files';

        // Buat folder jika belum ada
        if (!file_exists($pdfPath)) {
            mkdir($pdfPath, 0777, true);
        }

        // Buat CSV
        $csv = Writer::createFromPath($filePath, 'w+');
        $csv->insertOne(['no_dokumen', 'nama_file', 'kategori_id', 'file', 'tanggal_upload', 'deskripsi']);

        foreach ($arsipData as $item) {
            $csv->insertOne([
                $item->no_dokumen,
                $item->nama_file,
                $item->kategori_id,
                $item->file,
                $item->tanggal_upload,
                $item->deskripsi
            ]);

            // Salin file PDF
            $sourcePath = storage_path('app/arsip/' . $item->file);
            $destinationPath = $pdfPath . '/' . $item->file;

            if (file_exists($sourcePath)) {
                copy($sourcePath, $destinationPath);
            } else {
                $this->warn("File tidak ditemukan: {$item->file}");
            }
        }

        $this->info("Backup selesai. File CSV dan PDF disimpan di: $backupPath");
    }
}
