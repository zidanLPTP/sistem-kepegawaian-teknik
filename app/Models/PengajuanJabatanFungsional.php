<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanJabatanFungsional extends Model
{
    protected $table = 'pengajuan_jabatan_fungsional';
    protected $primaryKey = 'id_jabatan_fungsional';
    public $timestamps = false;

    protected $guarded = ['id_jabatan_fungsional'];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function riwayatVerifikasi()
    {
        return $this->hasMany(
            RiwayatVerifikasi::class,
            'id_data_referensi',
            'id_jabatan_fungsional'
        )->where('nama_tabel_referensi', 'pengajuan_jabatan_fungsional');
    }
}