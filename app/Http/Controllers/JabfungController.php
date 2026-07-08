<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanJabatanFungsional;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JabfungController extends Controller
{
    public function index()
    {
        $riwayatJabfung = PengajuanJabatanFungsional::where('id_pengguna', Auth::id())
            ->orderBy('id_jabatan_fungsional', 'desc')
            ->get();

        return view('jabfung.index', compact('riwayatJabfung'));
    }

    public function create()
    {
        $id_pengguna = Auth::id();

        // Cek Pengajuan Gantung
        $pengajuanAktif = PengajuanJabatanFungsional::where('id_pengguna', $id_pengguna)
            ->whereIn('status_verifikasi', ['Draf', 'Diajukan', 'Diverifikasi_Operator'])
            ->exists();

        if ($pengajuanAktif) {
            return redirect()->route('jabfung.index')
                ->with('error', 'Selesaikan terlebih dahulu pengajuan Jabatan Fungsional Anda yang sedang diproses!');
        }

        // Cek Jabfung Terakhir
        $jabfungTerakhir = PengajuanJabatanFungsional::where('id_pengguna', $id_pengguna)
            ->where('status_verifikasi', 'Disetujui_Pimpinan')
            ->orderBy('id_jabatan_fungsional', 'desc')
            ->first();

        // Hierarki Jabatan Fungsional
        $hierarkiJabfung = [
            'Asisten Ahli',
            'Lektor',
            'Lektor Kepala',
            'Guru Besar'
        ];

        $indexSekarang = -1;
        if ($jabfungTerakhir) {
            $indexSekarang = array_search($jabfungTerakhir->nama_jabatan, $hierarkiJabfung);
        }

        return view('jabfung.create', compact('jabfungTerakhir', 'hierarkiJabfung', 'indexSekarang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:50',
            'sk_cpns' => 'required|file|mimes:pdf|max:2048',
            'sk_pns' => 'required|file|mimes:pdf|max:2048',
            'pak' => 'required|file|mimes:pdf|max:2048',
            'publikasi' => 'required|file|mimes:pdf|max:2048',
        ]);

        $berkas = [];
        $dokumen_types = ['sk_cpns', 'sk_pns', 'pak', 'publikasi'];
        foreach ($dokumen_types as $type) {
            if ($request->hasFile($type)) {
                $file = $request->file($type);
                $nama_file = strtoupper($type) . '_' . Auth::id() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $berkas[$type] = $file->storeAs('berkas_jabfung', $nama_file, 'public');
            }
        }

        PengajuanJabatanFungsional::create([
            'id_pengguna' => Auth::id(),
            'nama_jabatan' => $request->nama_jabatan,
            'berkas_pendukung_surat_keputusan' => json_encode($berkas),
            'status_verifikasi' => 'Draf',
        ]);

        return redirect()->route('jabfung.index')->with('success', 'Pengajuan Jabatan Fungsional berhasil disimpan sebagai Draf!');
    }

    public function edit($id)
    {
        $jabfung = PengajuanJabatanFungsional::where('id_pengguna', Auth::id())->findOrFail($id);

        $id_pengguna = Auth::id();
        $jabfungTerakhir = PengajuanJabatanFungsional::where('id_pengguna', $id_pengguna)
            ->where('status_verifikasi', 'Disetujui_Pimpinan')
            ->orderBy('id_jabatan_fungsional', 'desc')
            ->first();

        $hierarkiJabfung = [
            'Asisten Ahli',
            'Lektor',
            'Lektor Kepala',
            'Guru Besar'
        ];

        $indexSekarang = -1;
        if ($jabfungTerakhir) {
            $indexSekarang = array_search($jabfungTerakhir->nama_jabatan, $hierarkiJabfung);
        }

        return view('jabfung.edit', compact('jabfung', 'jabfungTerakhir', 'hierarkiJabfung', 'indexSekarang'));
    }

    public function update(Request $request, $id)
    {
        $jabfung = PengajuanJabatanFungsional::where('id_pengguna', Auth::id())->findOrFail($id);

        $request->validate([
            'nama_jabatan' => 'required|string|max:50',
            'sk_cpns' => 'nullable|file|mimes:pdf|max:2048',
            'sk_pns' => 'nullable|file|mimes:pdf|max:2048',
            'pak' => 'nullable|file|mimes:pdf|max:2048',
            'publikasi' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $berkas = $jabfung->berkas_pendukung_surat_keputusan ? json_decode($jabfung->berkas_pendukung_surat_keputusan, true) : [];
        if (!is_array($berkas)) {
            // Handle old data format (single string)
            $oldFile = $jabfung->berkas_pendukung_surat_keputusan;
            $berkas = ['sk_cpns' => $oldFile];
        }

        $dokumen_types = ['sk_cpns', 'sk_pns', 'pak', 'publikasi'];
        foreach ($dokumen_types as $type) {
            if ($request->hasFile($type)) {
                if (isset($berkas[$type]) && Storage::disk('public')->exists($berkas[$type])) {
                    Storage::disk('public')->delete($berkas[$type]);
                }
                $file = $request->file($type);
                $nama_file = strtoupper($type) . '_' . Auth::id() . '_' . time() . '.' . $file->getClientOriginalExtension();
                $berkas[$type] = $file->storeAs('berkas_jabfung', $nama_file, 'public');
            }
        }

        $jabfung->berkas_pendukung_surat_keputusan = json_encode($berkas);

        $jabfung->nama_jabatan = $request->nama_jabatan;
        $jabfung->save();

        return redirect()->route('jabfung.index')->with('success', 'Draf Jabatan Fungsional berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jabfung = PengajuanJabatanFungsional::where('id_pengguna', Auth::id())->findOrFail($id);
        
        if ($jabfung->berkas_pendukung_surat_keputusan) {
            $berkas = json_decode($jabfung->berkas_pendukung_surat_keputusan, true);
            if (is_array($berkas)) {
                foreach ($berkas as $file) {
                    if (Storage::disk('public')->exists($file)) {
                        Storage::disk('public')->delete($file);
                    }
                }
            } else {
                if (Storage::disk('public')->exists($jabfung->berkas_pendukung_surat_keputusan)) {
                    Storage::disk('public')->delete($jabfung->berkas_pendukung_surat_keputusan);
                }
            }
        }
        $jabfung->delete();

        return redirect()->route('jabfung.index')->with('success', 'Draf Jabatan Fungsional berhasil dihapus!');
    }

    public function ajukan($id)
    {
        $jabfung = PengajuanJabatanFungsional::where('id_pengguna', Auth::id())->findOrFail($id);
        
        if ($jabfung->status_verifikasi !== 'Draf') {
            return back()->with('error', 'Akses ditolak! Hanya pengajuan berstatus Draf yang dapat diajukan.');
        }

        $jabfung->status_verifikasi = 'Diajukan';
        $jabfung->save();

        return redirect()->route('jabfung.index')->with('success', 'Pengajuan Jabatan Fungsional berhasil diteruskan untuk diverifikasi!');
    }
}