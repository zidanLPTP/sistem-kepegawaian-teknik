<?php

namespace App\Helpers;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class LogAktivitasHelper
{
    /**
     * Catat aktivitas ke database.
     *
     * @param string $tindakan CREATE, UPDATE, DELETE, dll.
     * @param string $deskripsi Penjelasan lengkap aksi.
     * @return void
     */
    public static function catat(string $tindakan, string $deskripsi)
    {
        LogAktivitas::create([
            'id_pengguna' => Auth::id(), // NULL jika dilakukan oleh sistem/belum login
            'tindakan' => strtoupper($tindakan),
            'deskripsi' => $deskripsi,
            'ip_address' => request()->ip(),
        ]);
    }
}
