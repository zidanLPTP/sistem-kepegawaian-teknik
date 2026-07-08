<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanPangkatGolongan extends Model
{

    protected $table = 'pengajuan_pangkat_golongan';
    protected $primaryKey = 'id_pangkat';
    public $timestamps = false;

    // Izinkan mass-assignment
    protected $guarded = ['id_pangkat'];

    // Relasi ke Pengguna
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function riwayatVerifikasi()
    {
        return $this->morphMany(
            RiwayatVerifikasi::class,
            'referensi',
            'nama_tabel_referensi',
            'id_data_referensi',
            'id_pangkat'
        );
    }
}