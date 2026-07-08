<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanSuratTugas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SuratTugasController extends Controller
{
    public function index()
    {
        $suratTugas = PengajuanSuratTugas::where('id_pengguna', Auth::id())
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        return view('surat-tugas.index', compact('suratTugas'));
    }

    public function create()
    {
        return view('surat-tugas.create');
    }

    public function store(Request $request)
    {
        // Validasi Input
        $request->validate([
            'perihal_kegiatan' => 'required|string|max:1000',
            'tanggal_mulai_pelaksanaan' => 'required|date',
            'tanggal_selesai_pelaksanaan' => 'required|date|after_or_equal:tanggal_mulai_pelaksanaan',
            'berkas_lampiran_pendukung' => 'required|array',
            'berkas_lampiran_pendukung.*' => 'file|mimes:pdf|max:2048',
        ], [
            // pesan error
            'tanggal_selesai_pelaksanaan.after_or_equal' => 'Tanggal selesai tidak boleh lebih cepat dari tanggal mulai.',
            'berkas_lampiran_pendukung.*.mimes' => 'Berkas harus berupa file PDF.',
            'berkas_lampiran_pendukung.*.max' => 'Ukuran file PDF maksimal 2 MB per file.',
        ]);

        // Validasi Overlap Tanggal
        // StartA <= EndB AND EndA >= StartB
        $overlap = PengajuanSuratTugas::where('id_pengguna', Auth::id())
            ->where('status_persetujuan', '!=', 'Ditolak') // Boleh mengajukan lagi kalau yang sebelumnya ditolak
            ->where(function ($query) use ($request) {
                $query->where('tanggal_mulai_pelaksanaan', '<=', $request->tanggal_selesai_pelaksanaan)
                      ->where('tanggal_selesai_pelaksanaan', '>=', $request->tanggal_mulai_pelaksanaan);
            })
            ->exists();

        if ($overlap) {
            return back()->withInput()->withErrors([
                'overlap' => 'Gagal! Anda sudah memiliki jadwal Surat Tugas yang tumpang tindih pada rentang tanggal tersebut.'
            ]);
        }

        // 2. Hitung Jumlah Lama Hari Otomatis (Termasuk hari H)
        $mulai = Carbon::parse($request->tanggal_mulai_pelaksanaan);
        $selesai = Carbon::parse($request->tanggal_selesai_pelaksanaan);
        $jumlah_hari = $mulai->diffInDays($selesai) + 1;

        $path_berkas = [];
        if ($request->hasFile('berkas_lampiran_pendukung')) {
            foreach ($request->file('berkas_lampiran_pendukung') as $index => $file) {
                // Format ST_IDUser_Timestamp_Index.pdf
                $nama_file = 'ST_' . Auth::id() . '_' . time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                // Simpan ke storage/app/public/berkas_surat
                $path_berkas[] = $file->storeAs('berkas_surat', $nama_file, 'public');
            }
        }

        // Simpan ke Database
        PengajuanSuratTugas::create([
            'id_pengguna' => Auth::id(),
            'perihal_kegiatan' => $request->perihal_kegiatan,
            'tanggal_pengajuan' => now()->format('Y-m-d'),
            'tanggal_mulai_pelaksanaan' => $request->tanggal_mulai_pelaksanaan,
            'tanggal_selesai_pelaksanaan' => $request->tanggal_selesai_pelaksanaan,
            'jumlah_lama_hari' => $jumlah_hari,
            'berkas_lampiran_pendukung' => empty($path_berkas) ? null : json_encode($path_berkas),
            'status_persetujuan' => 'Draf',
        ]);

        // Kembali ke halaman index 
        return redirect()->route('surat-tugas.index')->with('success', 'Pengajuan Surat Tugas berhasil disimpan sebagai Draf!');
    }

    public function edit($id)
    {
        $suratTugas = PengajuanSuratTugas::where('id_pengguna', Auth::id())->findOrFail($id);
        return view('surat-tugas.edit', compact('suratTugas'));
    }

    public function update(Request $request, $id)
    {
        $suratTugas = PengajuanSuratTugas::where('id_pengguna', Auth::id())->findOrFail($id);

        $request->validate([
            'perihal_kegiatan' => 'required|string|max:1000',
            'tanggal_mulai_pelaksanaan' => 'required|date',
            'tanggal_selesai_pelaksanaan' => 'required|date|after_or_equal:tanggal_mulai_pelaksanaan',
            'berkas_lampiran_pendukung' => 'nullable|array',
            'berkas_lampiran_pendukung.*' => 'file|mimes:pdf|max:2048',
        ], [
            'tanggal_selesai_pelaksanaan.after_or_equal' => 'Tanggal selesai tidak boleh lebih cepat dari tanggal mulai.',
            'berkas_lampiran_pendukung.*.mimes' => 'Berkas harus berupa file PDF.',
            'berkas_lampiran_pendukung.*.max' => 'Ukuran file PDF maksimal 2 MB per file.',
        ]);

        $overlap = PengajuanSuratTugas::where('id_pengguna', Auth::id())
            ->where('id_surat_tugas', '!=', $id)
            ->where('status_persetujuan', '!=', 'Ditolak')
            ->where(function ($query) use ($request) {
                $query->where('tanggal_mulai_pelaksanaan', '<=', $request->tanggal_selesai_pelaksanaan)
                      ->where('tanggal_selesai_pelaksanaan', '>=', $request->tanggal_mulai_pelaksanaan);
            })
            ->exists();

        if ($overlap) {
            return back()->withInput()->withErrors([
                'overlap' => 'Gagal! Anda sudah memiliki jadwal Surat Tugas yang tumpang tindih pada rentang tanggal tersebut.'
            ]);
        }

        $mulai = Carbon::parse($request->tanggal_mulai_pelaksanaan);
        $selesai = Carbon::parse($request->tanggal_selesai_pelaksanaan);
        $jumlah_hari = $mulai->diffInDays($selesai) + 1;

        if ($request->hasFile('berkas_lampiran_pendukung')) {
            // Hapus file lama jika ada
            if (!empty($suratTugas->berkas_lampiran_pendukung)) {
                $old_berkas = json_decode($suratTugas->berkas_lampiran_pendukung, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($old_berkas)) {
                    foreach ($old_berkas as $old_file) {
                        Storage::disk('public')->delete($old_file);
                    }
                } else {
                    Storage::disk('public')->delete($suratTugas->berkas_lampiran_pendukung);
                }
            }

            $path_berkas = [];
            foreach ($request->file('berkas_lampiran_pendukung') as $index => $file) {
                $nama_file = 'ST_' . Auth::id() . '_' . time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                $path_berkas[] = $file->storeAs('berkas_surat', $nama_file, 'public');
            }
            $suratTugas->berkas_lampiran_pendukung = json_encode($path_berkas);
        }

        $suratTugas->perihal_kegiatan = $request->perihal_kegiatan;
        $suratTugas->tanggal_mulai_pelaksanaan = $request->tanggal_mulai_pelaksanaan;
        $suratTugas->tanggal_selesai_pelaksanaan = $request->tanggal_selesai_pelaksanaan;
        $suratTugas->jumlah_lama_hari = $jumlah_hari;
        $suratTugas->save();

        return redirect()->route('surat-tugas.index')->with('success', 'Pengajuan Surat Tugas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $suratTugas = PengajuanSuratTugas::where('id_pengguna', Auth::id())->findOrFail($id);
        if (!empty($suratTugas->berkas_lampiran_pendukung)) {
            $old_berkas = json_decode($suratTugas->berkas_lampiran_pendukung, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($old_berkas)) {
                foreach ($old_berkas as $old_file) {
                    Storage::disk('public')->delete($old_file);
                }
            } else {
                Storage::disk('public')->delete($suratTugas->berkas_lampiran_pendukung);
            }
        }
        $suratTugas->delete();
        
        return redirect()->route('surat-tugas.index')->with('success', 'Pengajuan Surat Tugas berhasil dihapus!');
    }

    public function ajukan($id)
    {
        $suratTugas = PengajuanSuratTugas::where('id_pengguna', Auth::id())->findOrFail($id);
        
        if ($suratTugas->status_persetujuan !== 'Draf') {
            return back()->with('error', 'Akses ditolak! Hanya pengajuan berstatus Draf yang dapat diajukan.');
        }

        $suratTugas->status_persetujuan = 'Diajukan';
        $suratTugas->save();

        return redirect()->route('surat-tugas.index')->with('success', 'Pengajuan Surat Tugas berhasil diteruskan untuk diverifikasi!');
    }
}