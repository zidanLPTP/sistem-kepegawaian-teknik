<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    public function getNameAttribute()
    {
        return $this->nama_pengguna ?: 'Pengguna';
    }
    // Konfigurasi Tabel & Primary Key
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;
    use Notifiable;

    protected $fillable = ['nama_pengguna', 'kata_sandi', 'status_akun', 'foto_profil'];
    protected $hidden = ['kata_sandi'];

    // Konfigurasi Kolom Password untuk Login
    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }


    // Relasi One-to-One ke Biodata
    public function biodata()
    {
        return $this->hasOne(Biodata::class, 'id_pengguna', 'id_pengguna');
    }

    // Relasi Many-to-Many ke Peran 
    // Relasi Many-to-Many ke Peran (Role)
    public function peran()
    {

        return $this->belongsToMany(
            Peran::class,
            'pengguna_peran',
            'id_pengguna',
            'id_peran'
        );
    }

    // Relasi One-to-Many ke Surat Tugas
    public function suratTugas()
    {
        return $this->hasMany(PengajuanSuratTugas::class, 'id_pengguna', 'id_pengguna');
    }
}