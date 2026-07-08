<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanPangkatGolongan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PangkatController extends Controller
{
    public function index()
    {
        $riwayatPangkat = PengajuanPangkatGolongan::where('id_pengguna', Auth::id())
            ->orderBy('id_pangkat', 'desc')
            ->get();

        return view('kepangkatan.index', compact('riwayatPangkat'));
    }

    public function store(Request $request)
    {
        // Validasi Input
        $request->validate([
            'nama_pangkat' => 'required|string|max:50',
            'golongan_ruang' => 'required|string|max:10',
            'sk_cpns' => 'required|file|mimes:pdf|max:2048',
            'sk_pns' => 'required|file|mimes:pdf|max:2048',
            'pak' => 'required|file|mimes:pdf|max:2048',
            'publikasi' => 'required|file|mimes:pdf|max:2048',
        ], [
            'sk_cpns.mimes' => 'SK CPNS harus berupa file PDF.',
            'sk_pns.mimes' => 'SK PNS harus berupa file PDF.',
            'pak.mimes' => 'PAK harus berupa file PDF.',
            'publikasi.mimes' => 'Publikasi harus berupa file PDF.',
            'sk_cpns.max' => 'Ukuran file SK CPNS maksimal 2 MB.',
            'sk_pns.max' => 'Ukuran file SK PNS maksimal 2 MB.',
            'pak.max' => 'Ukuran file PAK maksimal 2 MB.',
            'publikasi.max' => 'Ukuran file Publikasi maksimal 2 MB.',
        ]);

        // Proses Upload File
        $berkas = [];
        foreach(['sk_cpns', 'sk_pns', 'pak', 'publikasi'] as $jenis) {
            if ($request->hasFile($jenis)) {
                $file = $request->file($jenis);
                $nama_file = strtoupper($jenis) . '_' . Auth::id() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $berkas[$jenis] = $file->storeAs('berkas_kepangkatan', $nama_file, 'public');
            }
        }

        // Simpan ke Database
        PengajuanPangkatGolongan::create([
            'id_pengguna' => Auth::id(),
            'nama_pangkat' => $request->nama_pangkat,
            'golongan_ruang' => $request->golongan_ruang,
            'berkas_pendukung_surat_keputusan' => json_encode($berkas),
            'status_verifikasi' => 'Draf',
        ]);

        return redirect()->route('kepangkatan.index')->with('success', 'Pengajuan Kenaikan Pangkat berhasil disimpan sebagai Draf!');
    }

    public function create()
    {
        $id_pengguna = Auth::id();

        // Cek Pengajuan Aktif: Cegah Dosen mengajukan > 1 pangkat di saat bersamaan
        $pengajuanAktif = PengajuanPangkatGolongan::where('id_pengguna', $id_pengguna)
            ->whereIn('status_verifikasi', ['Draf', 'Diajukan', 'Diverifikasi_Operator'])
            ->exists();

        if ($pengajuanAktif) {
            return redirect()->route('kepangkatan.index')
                ->with('error', 'Akses ditolak! Selesaikan terlebih dahulu pengajuan Anda yang sedang diproses.');
        }

        // Cek Pangkat Terakhir: Cari pangkat yang sudah 'Disetujui_Pimpinan'
        $pangkatTerakhir = PengajuanPangkatGolongan::where('id_pengguna', $id_pengguna)
            ->where('status_verifikasi', 'Disetujui_Pimpinan')
            ->orderBy('id_pangkat', 'desc')
            ->first();

        // Aturan Hierarki: Array tingkatan golongan ruang (urutan dari rendah ke tinggi)
        $hierarkiGolongan = [
            'III/a' => 'Penata Muda',
            'III/b' => 'Penata Muda Tingkat I',
            'III/c' => 'Penata',
            'III/d' => 'Penata Tingkat I',
            'IV/a' => 'Pembina',
            'IV/b' => 'Pembina Tingkat I',
            'IV/c' => 'Pembina Utama Muda',
            'IV/d' => 'Pembina Utama Madya',
            'IV/e' => 'Pembina Utama'
        ];

        // Cari posisi index golongan saat ini
        $kumpulanGolongan = array_keys($hierarkiGolongan);
        $indexSekarang = -1;

        if ($pangkatTerakhir) {
            $indexSekarang = array_search($pangkatTerakhir->golongan_ruang, $kumpulanGolongan);
        }

        return view('kepangkatan.create', compact('pangkatTerakhir', 'hierarkiGolongan', 'kumpulanGolongan', 'indexSekarang'));
    }

    public function edit($id)
    {
        $pangkat = PengajuanPangkatGolongan::where('id_pengguna', Auth::id())->findOrFail($id);
        
        $id_pengguna = Auth::id();
        $pangkatTerakhir = PengajuanPangkatGolongan::where('id_pengguna', $id_pengguna)
            ->where('status_verifikasi', 'Disetujui_Pimpinan')
            ->orderBy('id_pangkat', 'desc')
            ->first();

        $hierarkiGolongan = [
            'III/a' => 'Penata Muda',
            'III/b' => 'Penata Muda Tingkat I',
            'III/c' => 'Penata',
            'III/d' => 'Penata Tingkat I',
            'IV/a' => 'Pembina',
            'IV/b' => 'Pembina Tingkat I',
            'IV/c' => 'Pembina Utama Muda',
            'IV/d' => 'Pembina Utama Madya',
            'IV/e' => 'Pembina Utama'
        ];

        $kumpulanGolongan = array_keys($hierarkiGolongan);
        $indexSekarang = -1;

        if ($pangkatTerakhir) {
            $indexSekarang = array_search($pangkatTerakhir->golongan_ruang, $kumpulanGolongan);
        }

        return view('kepangkatan.edit', compact('pangkat', 'pangkatTerakhir', 'hierarkiGolongan', 'kumpulanGolongan', 'indexSekarang'));
    }

    public function update(Request $request, $id)
    {
        $pangkat = PengajuanPangkatGolongan::where('id_pengguna', Auth::id())->findOrFail($id);

        $request->validate([
            'nama_pangkat' => 'required|string|max:50',
            'golongan_ruang' => 'required|string|max:10',
            'sk_cpns' => 'nullable|file|mimes:pdf|max:2048',
            'sk_pns' => 'nullable|file|mimes:pdf|max:2048',
            'pak' => 'nullable|file|mimes:pdf|max:2048',
            'publikasi' => 'nullable|file|mimes:pdf|max:2048',
        ], [
            'sk_cpns.mimes' => 'SK CPNS harus berupa file PDF.',
            'sk_pns.mimes' => 'SK PNS harus berupa file PDF.',
            'pak.mimes' => 'PAK harus berupa file PDF.',
            'publikasi.mimes' => 'Publikasi harus berupa file PDF.',
            'sk_cpns.max' => 'Ukuran file SK CPNS maksimal 2 MB.',
            'sk_pns.max' => 'Ukuran file SK PNS maksimal 2 MB.',
            'pak.max' => 'Ukuran file PAK maksimal 2 MB.',
            'publikasi.max' => 'Ukuran file Publikasi maksimal 2 MB.',
        ]);

        // Ambil data file lama
        $berkas_lama = json_decode($pangkat->berkas_pendukung_surat_keputusan, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            // Backwards compatibility jika data lama bukan array json
            $berkas_lama = ['sk_cpns' => $pangkat->berkas_pendukung_surat_keputusan];
        }

        $berkas = $berkas_lama ?: [];

        foreach(['sk_cpns', 'sk_pns', 'pak', 'publikasi'] as $jenis) {
            if ($request->hasFile($jenis)) {
                // Hapus file lama jika ada
                if (isset($berkas[$jenis]) && Storage::disk('public')->exists($berkas[$jenis])) {
                    Storage::disk('public')->delete($berkas[$jenis]);
                }
                
                $file = $request->file($jenis);
                $nama_file = strtoupper($jenis) . '_' . Auth::id() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $berkas[$jenis] = $file->storeAs('berkas_kepangkatan', $nama_file, 'public');
            }
        }
        
        $pangkat->berkas_pendukung_surat_keputusan = json_encode($berkas);

        $pangkat->nama_pangkat = $request->nama_pangkat;
        $pangkat->golongan_ruang = $request->golongan_ruang;
        $pangkat->save();

        return redirect()->route('kepangkatan.index')->with('success', 'Draf Kenaikan Pangkat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pangkat = PengajuanPangkatGolongan::where('id_pengguna', Auth::id())->findOrFail($id);
        
        if ($pangkat->berkas_pendukung_surat_keputusan) {
            $berkas = json_decode($pangkat->berkas_pendukung_surat_keputusan, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($berkas)) {
                foreach($berkas as $path) {
                    if ($path && Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
            } else {
                Storage::disk('public')->delete($pangkat->berkas_pendukung_surat_keputusan);
            }
        }
        $pangkat->delete();

        return redirect()->route('kepangkatan.index')->with('success', 'Draf Kenaikan Pangkat berhasil dihapus!');
    }

    public function ajukan($id)
    {
        $pangkat = PengajuanPangkatGolongan::where('id_pengguna', Auth::id())->findOrFail($id);
        
        if ($pangkat->status_verifikasi !== 'Draf') {
            return back()->with('error', 'Akses ditolak! Hanya pengajuan berstatus Draf yang dapat diajukan.');
        }

        $pangkat->status_verifikasi = 'Diajukan';
        $pangkat->save();

        return redirect()->route('kepangkatan.index')->with('success', 'Pengajuan Kenaikan Pangkat berhasil diteruskan untuk diverifikasi!');
    }
}