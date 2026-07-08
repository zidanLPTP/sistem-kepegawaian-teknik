<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PengajuanSuratTugas;
use App\Models\PengajuanPangkatGolongan;
use App\Models\PengajuanJabatanFungsional;

class DashboardController extends Controller
{
    public function index()
    {
        $id_pengguna = Auth::id();

        // Ambil Total Data untuk Chart.js
        $totalSuratTugas = PengajuanSuratTugas::where('id_pengguna', $id_pengguna)->count();
        $totalPangkat = PengajuanPangkatGolongan::where('id_pengguna', $id_pengguna)->count();
        $totalJabfung = PengajuanJabatanFungsional::where('id_pengguna', $id_pengguna)->count();

        // Ambil Status Karir Saat Ini (Yang sudah Disetujui Pimpinan)
        $pangkatSekarang = PengajuanPangkatGolongan::where('id_pengguna', $id_pengguna)
            ->where('status_verifikasi', 'Disetujui_Pimpinan')
            ->orderBy('terhitung_mulai_tanggal', 'desc')->first();

        $jabfungSekarang = PengajuanJabatanFungsional::where('id_pengguna', $id_pengguna)
            ->where('status_verifikasi', 'Disetujui_Pimpinan')
            ->orderBy('terhitung_mulai_tanggal', 'desc')->first();


        // Ambil maksimal 3 data terbaru dari masing-masing tabel, format jadi object yang seragam
        $st = PengajuanSuratTugas::where('id_pengguna', $id_pengguna)->orderBy('tanggal_pengajuan', 'desc')->take(3)->get()->map(function ($item) {
            return (object) ['id_tampil' => '#ST-0' . $item->id_surat_tugas, 'jenis' => 'Surat Tugas', 'tanggal' => $item->tanggal_pengajuan, 'status' => $item->status_persetujuan];
        });

        $pk = PengajuanPangkatGolongan::where('id_pengguna', $id_pengguna)->orderBy('terhitung_mulai_tanggal', 'desc')->take(3)->get()->map(function ($item) {
            return (object) ['id_tampil' => '#PK-0' . $item->id_pangkat, 'jenis' => 'Pangkat', 'tanggal' => $item->terhitung_mulai_tanggal, 'status' => $item->status_verifikasi];
        });

        $jf = PengajuanJabatanFungsional::where('id_pengguna', $id_pengguna)->orderBy('terhitung_mulai_tanggal', 'desc')->take(3)->get()->map(function ($item) {
            return (object) ['id_tampil' => '#JF-0' . $item->id_jabatan_fungsional, 'jenis' => 'Jabfung', 'tanggal' => $item->terhitung_mulai_tanggal, 'status' => $item->status_verifikasi];
        });

        // ambil 5 teratas
        $aktivitasTerbaru = $st->concat($pk)->concat($jf)->sortByDesc('tanggal')->take(5);

        return view('dashboard', compact(
            'totalSuratTugas',
            'totalPangkat',
            'totalJabfung',
            'pangkatSekarang',
            'jabfungSekarang',
            'aktivitasTerbaru'
        ));
    }
}