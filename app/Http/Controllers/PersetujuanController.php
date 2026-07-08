<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanSuratTugas;
use App\Models\PengajuanPangkatGolongan;
use App\Models\PengajuanJabatanFungsional;
use App\Helpers\LogAktivitasHelper;

class PersetujuanController extends Controller
{
    public function index()
    {
        // tarik dokumen yang status 'Diverifikasi_Operator'
        $suratTugas = PengajuanSuratTugas::with('pengguna')->where('status_persetujuan', 'Diverifikasi_Operator')->get();
        $pangkat = PengajuanPangkatGolongan::with('pengguna')->where('status_verifikasi', 'Diverifikasi_Operator')->get();
        $jabfung = PengajuanJabatanFungsional::with('pengguna')->where('status_verifikasi', 'Diverifikasi_Operator')->get();

        return view('pimpinan.persetujuan', compact('suratTugas', 'pangkat', 'jabfung'));
    }

    public function proses(Request $request, $jenis, $id)
    {
        // Menangkap 'setuju' atau 'tolak'
        $aksi = $request->input('aksi');

        // Status final birokrasi
        $statusBaru = ($aksi == 'setuju') ? 'Disetujui_Pimpinan' : 'Ditolak';

        if ($jenis == 'surat-tugas') {
            $data = PengajuanSuratTugas::findOrFail($id);
            $data->update(['status_persetujuan' => $statusBaru]);
        } elseif ($jenis == 'pangkat') {
            $data = PengajuanPangkatGolongan::findOrFail($id);
            $updateData = ['status_verifikasi' => $statusBaru];
            if ($aksi == 'setuju') $updateData['terhitung_mulai_tanggal'] = now()->toDateString();
            $data->update($updateData);
        } elseif ($jenis == 'jabfung') {
            $data = PengajuanJabatanFungsional::findOrFail($id);
            $updateData = ['status_verifikasi' => $statusBaru];
            if ($aksi == 'setuju') $updateData['terhitung_mulai_tanggal'] = now()->toDateString();
            $data->update($updateData);
        }

        // 3. Tembakkan Notifikasi ke Dosen Pemilik Dokumen
        $pesanNotif = "Dokumen " . strtoupper(str_replace('-', ' ', $jenis)) . " Anda telah " . str_replace('_', ' ', $statusBaru) . " oleh Pimpinan.";
        $urlNotif = route($jenis == 'surat-tugas' ? 'surat-tugas.index' : ($jenis == 'pangkat' ? 'kepangkatan.index' : 'jabfung.index'));

        $data->pengguna->notify(new \App\Notifications\UpdateStatusPengajuan($pesanNotif, $urlNotif));

        // Catat di Log Audit
        LogAktivitasHelper::catat('APPROVE', 'Pimpinan melakukan ' . $aksi . ' pada dokumen ' . $jenis . ' milik ID ' . $data->id_pengguna . ' dengan status: ' . $statusBaru);

        $pesan = ($aksi == 'setuju') ? 'Palu diketuk! Dokumen RESMI DISETUJUI.' : 'Pengajuan DITOLAK.';

        return redirect()->back()->with('success', $pesan);
    }
}