<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function authenticate(Request $request)
    {
        // Validasi input 
        $credentials = $request->validate([
            'nama_pengguna' => ['required', 'string'],
            'kata_sandi' => ['required', 'string'],
        ]);

        // Proses Login
        if (Auth::attempt(['nama_pengguna' => $credentials['nama_pengguna'], 'password' => $credentials['kata_sandi']])) {

            // Jika berhasil
            $request->session()->regenerate();
            $user = Auth::user();
            // Cek apakah user punya peran, jika ya, simpan peran pertamanya sebagai Session aktif
            if ($user->peran->count() > 0) {
                $peranPertama = $user->peran->first();
                $request->session()->put('active_role_id', $peranPertama->id_peran);
                $request->session()->put('active_role_name', $peranPertama->nama_peran);
            }

            // diarahkan ke dashboard, sementara ke home dulu
            return redirect()->intended('dashboard');
        }

        // 4. Jika gagal (SweetAlert)
        return back()->withErrors([
            'login_gagal' => 'Nama pengguna atau kata sandi tidak cocok dengan data kami.',
        ])->onlyInput('nama_pengguna');
    }

    public function switchRole(Request $request, $id_peran)
    {
        $user = Auth::user();

        // Pastikan user benar-benar memiliki peran yang mau di-switch
        $roleValid = $user->peran->where('id_peran', $id_peran)->first();

        if ($roleValid) {
            $request->session()->put('active_role_id', $roleValid->id_peran);
            $request->session()->put('active_role_name', $roleValid->nama_peran);
        }

        // Kembali ke halaman sebelumnya
        return redirect()->back();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}