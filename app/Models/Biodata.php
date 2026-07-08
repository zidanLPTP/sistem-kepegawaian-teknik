<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    protected $table = 'biodata';
    protected $primaryKey = 'id_biodata';
    public $timestamps = false;
    
    protected $fillable = [
        'id_pengguna',
        'nip',
        'nidn',
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir',
        'nomor_telepon',
        'nomor_telepon_darurat',
        'jurusan',
        'program_studi',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
