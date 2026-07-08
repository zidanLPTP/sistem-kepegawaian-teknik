<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogAktivitasHelper;

class PenggunaController extends Controller
{
    public function index()
    {
        // Ambil semua pengguna beserta peran mereka
        $pengguna = Pengguna::with('peran')->get();
        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        $peran = Peran::all();
        return view('pengguna.create', compact('peran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'required|unique:pengguna,nama_pengguna',
            'kata_sandi' => 'required|min:6',
            'peran' => 'required|array'
        ]);

        $pengguna = Pengguna::create([
            'nama_pengguna' => $request->nama_pengguna,
            'kata_sandi' => bcrypt($request->kata_sandi),
            'status_akun' => 'Aktif'
        ]);

        // Sinkronisasi data ke tabel pivot pengguna_peran
        $pengguna->peran()->sync($request->peran);

        LogAktivitasHelper::catat('CREATE', 'Admin membuat akun baru dengan nama: ' . $pengguna->nama_pengguna);

        return redirect()->route('pengguna.index')->with('success', 'Akun Pengguna berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $peran = Peran::all();

        // Ambil array ID peran yang dimiliki pengguna ini
        $peranAktif = $pengguna->peran->pluck('id_peran')->toArray();

        return view('pengguna.edit', compact('pengguna', 'peran', 'peranAktif'));
    }

    public function update(Request $request, $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $request->validate([
            'nama_pengguna' => 'required|unique:pengguna,nama_pengguna,' . $id . ',id_pengguna',
            'peran' => 'required|array'
        ]);

        $dataUpdate = [
            'nama_pengguna' => $request->nama_pengguna,
            'status_akun' => $request->status_akun
        ];

        // Jika form kata sandi diisi, berarti mau ganti password
        if ($request->filled('kata_sandi')) {
            $dataUpdate['kata_sandi'] = bcrypt($request->kata_sandi);
        }

        $pengguna->update($dataUpdate);
        $pengguna->peran()->sync($request->peran);

        LogAktivitasHelper::catat('UPDATE', 'Admin mengedit akun dengan ID ' . $id . ' (' . $pengguna->nama_pengguna . ')');

        return redirect()->route('pengguna.index')->with('success', 'Data Akun berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pengguna = Pengguna::findOrFail($id);

        // Jangan sampai admin menghapus dirinya sendiri yang sedang login
        if ($pengguna->id_pengguna == Auth::id()) {
            return redirect()->route('pengguna.index')->with('error', 'Dilarang menghapus akun Anda sendiri saat sedang login!');
        }

        $namaPengguna = $pengguna->nama_pengguna;
        $pengguna->delete();

        LogAktivitasHelper::catat('DELETE', 'Admin menghapus akun secara permanen: ' . $namaPengguna);

        return redirect()->route('pengguna.index')->with('success', 'Akun berhasil dihapus selamanya!');
    }
}