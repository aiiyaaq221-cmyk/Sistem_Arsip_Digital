<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanAkses extends Model
{
    protected $table = 'permintaan_akses';
    protected $fillable = ['user_id', 'arsip_id', 'status'];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function arsip() {
        return $this->belongsTo(Arsip::class, 'arsip_id');
    }
}

