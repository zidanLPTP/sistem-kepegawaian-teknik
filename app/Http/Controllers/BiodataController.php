<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;
use App\Models\Pengguna;
use App\Helpers\LogAktivitasHelper;

class BiodataController extends Controller
{
    public function index()
    {
        // Tampilkan biodata, KECUALI biodata milik pengguna dengan role Admin
        $biodata = Biodata::with('pengguna')->whereHas('pengguna', function ($query) {
            $query->whereDoesntHave('peran', function ($q) {
                $q->where('nama_peran', 'Admin');
            });
        })->get();
        
        return view('biodata.index', compact('biodata'));
    }

    public function create()
    {
        // Cari pengguna yang belum punya biodata, dan BUKAN Admin
        $penggunaTersedia = Pengguna::whereDoesntHave('biodata')
            ->whereDoesntHave('peran', function ($q) {
                $q->where('nama_peran', 'Admin');
            })->get();
            
        return view('biodata.create', compact('penggunaTersedia'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pengguna' => 'required|exists:pengguna,id_pengguna|unique:biodata,id_pengguna',
            'nip' => 'required|string|max:50',
            'nidn' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'nomor_telepon' => 'required|string|max:20',
            'nomor_telepon_darurat' => 'nullable|string|max:20',
            'jurusan' => 'required|string|max:50',
            'program_studi' => 'required|string|max:50',
        ]);

        Biodata::create($validated);

        LogAktivitasHelper::catat('CREATE', 'Operator menambahkan Biodata untuk Pengguna ID: ' . $validated['id_pengguna'] . ' (' . $validated['nama_lengkap'] . ')');

        return redirect()->route('biodata.index')->with('success', 'Data diri berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $biodata = Biodata::with('pengguna')->findOrFail($id);
        
        // Mencegah operator mengedit data dirinya sendiri
        if ($biodata->id_pengguna == auth()->id()) {
            return redirect()->route('biodata.index')->with('error', 'Akses ditolak: Anda tidak dapat mengedit data diri Anda sendiri. Silakan hubungi Admin.');
        }

        return view('biodata.edit', compact('biodata'));
    }

    public function update(Request $request, $id)
    {
        $biodata = Biodata::findOrFail($id);

        if ($biodata->id_pengguna == auth()->id()) {
            return redirect()->route('biodata.index')->with('error', 'Akses ditolak: Anda tidak dapat mengedit data diri Anda sendiri.');
        }

        $validated = $request->validate([
            'nip' => 'required|string|max:50',
            'nidn' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'nomor_telepon' => 'required|string|max:20',
            'nomor_telepon_darurat' => 'nullable|string|max:20',
            'jurusan' => 'required|string|max:50',
            'program_studi' => 'required|string|max:50',
        ]);

        $biodata->update($validated);

        LogAktivitasHelper::catat('UPDATE', 'Operator mengubah Biodata Pengguna ID: ' . $biodata->id_pengguna . ' (' . $validated['nama_lengkap'] . ')');

        return redirect()->route('biodata.index')->with('success', 'Data diri berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $biodata = Biodata::findOrFail($id);
        
        if ($biodata->id_pengguna == auth()->id()) {
            return redirect()->route('biodata.index')->with('error', 'Akses ditolak: Anda tidak dapat menghapus data diri Anda sendiri.');
        }

        $info = $biodata->id_pengguna . ' (' . $biodata->nama_lengkap . ')';
        $biodata->delete();

        LogAktivitasHelper::catat('DELETE', 'Operator menghapus Biodata Pengguna ID: ' . $info);

        return redirect()->route('biodata.index')->with('success', 'Data diri berhasil dihapus!');
    }
}
