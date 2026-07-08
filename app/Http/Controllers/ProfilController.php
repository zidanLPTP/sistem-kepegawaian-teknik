<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    // Halaman Profil Saya
    public function index()
    {
        // Load pengguna yang sedang login beserta relasi biodata dan peran
        $user = Auth::user()->load(['biodata', 'peran']);
        return view('profil.index', compact('user'));
    }

    // Halaman Edit Profil
    public function edit()
    {
        $user = Auth::user()->load(['biodata', 'peran']);
        return view('profil.edit', compact('user'));
    }

    // Update Profil
    public function update(Request $request)
    {
        $user = Auth::user();
        $isOperator = session('active_role_name') == 'Operator';
        $hasBiodata = $user->biodata()->exists();

        $rules = [
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nomor_telepon' => 'required|string|max:20',
            'nomor_telepon_darurat' => 'nullable|string|max:20',
            'jurusan' => 'nullable|string|max:50',
            'program_studi' => 'nullable|string|max:50',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];

        // NIP, NIDN, dan Tanggal Lahir hanya bisa diisi/edit jika Operator atau belum pernah isi Biodata
        if ($isOperator || !$hasBiodata) {
            $rules['nip'] = 'nullable|string|max:50';
            $rules['nidn'] = 'nullable|string|max:50';
            $rules['tanggal_lahir'] = 'required|date';
        }

        $validated = $request->validate($rules);

        // Upload Foto Profil (ke tabel pengguna)
        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->foto_profil);
            }
            $path = $request->file('foto_profil')->store('profile_pictures', 'public');
            $user->update(['foto_profil' => $path]);
        }
        
        // Hapus foto_profil dari array divalidasi agar tidak error saat create/update biodata
        unset($validated['foto_profil']);

        if ($hasBiodata) {
            $user->biodata->update($validated);
        } else {
            $validated['id_pengguna'] = $user->id_pengguna;
            \App\Models\Biodata::create($validated);
        }

        return redirect()->route('profil.index')->with('success', 'Biodata profil berhasil diperbarui!');
    }

    // Halaman Direktori Pegawai khusus Operator
    public function direktori(Request $request)
    {
        $query = Pengguna::with(['biodata', 'peran']);

        // Fitur Pencarian by Username atau Nama Lengkap atau NIP
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pengguna', 'like', "%{$search}%")
                  ->orWhereHas('biodata', function($qBio) use ($search) {
                      $qBio->where('nama_lengkap', 'like', "%{$search}%")
                           ->orWhere('nip', 'like', "%{$search}%");
                  });
            });
        }

        // Fitur Filter by Role
        if ($request->filled('role') && $request->role != 'Semua') {
            $role = $request->role;
            $query->whereHas('peran', function($qRole) use ($role) {
                $qRole->where('nama_peran', $role);
            });
        }

        $pegawai = $query->get();
        $peranList = Peran::all();

        return view('profil.direktori', compact('pegawai', 'peranList'));
    }
}
