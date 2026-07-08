<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanSuratTugas extends Model
{
    protected $table = 'pengajuan_surat_tugas';
    protected $primaryKey = 'id_surat_tugas';
    public $timestamps = false;
    protected $guarded = ['id_surat_tugas'];

    // Relasi balik ke Pemilik (Pengguna)
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    // Relasi Polymorphic ke Riwayat Verifikasi
    public function riwayatVerifikasi()
    {
        return $this->morphMany(
            RiwayatVerifikasi::class,
            'referensi',
            'nama_tabel_referensi',
            'id_data_referensi',
            'id_surat_tugas'
        );
    }
}

