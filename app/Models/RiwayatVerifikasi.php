<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatVerifikasi extends Model
{
    protected $table = 'riwayat_verifikasi';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;

    protected $guarded = ['id_riwayat'];

    // Relasi balik ke Pengguna (Untuk tahu siapa Operator/Kajur yang memberi catatan)
    public function aktor()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna_operator', 'id_pengguna');
    }
}