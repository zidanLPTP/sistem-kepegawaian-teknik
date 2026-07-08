<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanSuratTugas;
use App\Models\PengajuanPangkatGolongan;
use App\Models\PengajuanJabatanFungsional;
use App\Helpers\LogAktivitasHelper;

class VerifikasiController extends Controller
{
    public function index()
    {
        // Tarik semua data dari semua dosen yang statusnya 'Diajukan'
        $suratTugas = PengajuanSuratTugas::with('pengguna')->where('status_persetujuan', 'Diajukan')->get();
        $pangkat = PengajuanPangkatGolongan::with('pengguna')->where('status_verifikasi', 'Diajukan')->get();
        $jabfung = PengajuanJabatanFungsional::with('pengguna')->where('status_verifikasi', 'Diajukan')->get();

        return view('operator.verifikasi', compact('suratTugas', 'pangkat', 'jabfung'));
    }

    public function proses(Request $request, $jenis, $id)
    {
        $aksi = $request->input('aksi');
        $catatan = $request->input('catatan');

        $statusBaru = ($aksi == 'verifikasi') ? 'Diverifikasi_Operator' : 'Ditolak';
        $namaTabel = '';
        $idReferensi = $id;

        // Update Status Dokumen
        if ($jenis == 'surat-tugas') {
            $data = PengajuanSuratTugas::findOrFail($id);
            $data->update(['status_persetujuan' => $statusBaru]);
            $namaTabel = 'pengajuan_surat_tugas';
        } elseif ($jenis == 'pangkat') {
            $data = \App\Models\PengajuanPangkatGolongan::findOrFail($id);
            $data->update(['status_verifikasi' => $statusBaru]);
            $namaTabel = 'pengajuan_pangkat_golongan';
        } elseif ($jenis == 'jabfung') {
            $data = \App\Models\PengajuanJabatanFungsional::findOrFail($id);
            $data->update(['status_verifikasi' => $statusBaru]);
            $namaTabel = 'pengajuan_jabatan_fungsional';
        }

        // Simpan Jejak ke Tabel Riwayat Verifikasi
        \App\Models\RiwayatVerifikasi::create([
            'id_pengguna_operator' => \Illuminate\Support\Facades\Auth::id(),
            'nama_tabel_referensi' => $namaTabel,
            'id_data_referensi'   => $idReferensi,
            'status_baru'         => $statusBaru,
            'catatan_tindakan'    => $catatan ?? 'Telah diperiksa oleh Operator.',
            'tanggal_verifikasi'  => now(),
        ]);

        // 3. Tembakkan Notifikasi ke Dosen Pemilik Dokumen
        $pesanNotif = "Dokumen " . strtoupper(str_replace('-', ' ', $jenis)) . " Anda telah " . str_replace('_', ' ', $statusBaru) . " oleh Operator.";
        $urlNotif = route($jenis == 'surat-tugas' ? 'surat-tugas.index' : ($jenis == 'pangkat' ? 'kepangkatan.index' : 'jabfung.index'));

        $data->pengguna->notify(new \App\Notifications\UpdateStatusPengajuan(
            $pesanNotif,
            $urlNotif,
            $catatan,
            $statusBaru
        ));

        // Catat di Log Audit
        LogAktivitasHelper::catat('VERIFY', 'Operator melakukan ' . $aksi . ' pada dokumen ' . $jenis . ' milik ID ' . $data->id_pengguna . ' dengan status: ' . $statusBaru);

        $pesan = ($aksi == 'verifikasi') ? 'Dokumen diteruskan ke Pimpinan!' : 'Dokumen DITOLAK beserta catatannya.';
        return redirect()->route('verifikasi.index')->with('success', $pesan);
    }
}