<?php
namespace App\Exports;

use App\Models\Arsip;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ArsipExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Arsip::all([
           'no_dokumen',
            'nama_file',
            'kategori_id',
            'file',
            'tanggal_upload',
            'deskripsi',
        ]);
    }

    public function headings(): array
    {
        return [
            'no_dokumen',
            'nama_file',
            'kategori_id',
            'file',
            'tanggal_upload',
            'deskripsi',
        ];
    }
}
