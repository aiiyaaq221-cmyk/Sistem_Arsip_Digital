<?php

namespace App\Models;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Arsip extends Model
{
    use HasFactory;

    protected $table = 'arsip';

    protected $fillable = [
        'no_dokumen',
        'nama_file',
        'kategori_id',
        'akses_terbuka',
        'file',
        'tanggal_upload',
        'deskripsi',
    ];


    protected static function booted()
    {
        static::creating(function ($arsip) {
            $lastId = self::max('id') + 1;
            $arsip->no_dokumen = 'ARS-' . str_pad($lastId, 3, '0', STR_PAD_LEFT);
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
