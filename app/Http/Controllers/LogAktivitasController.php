<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\LogAktivitas;

class LogAktivitasController extends Controller
{
    public function index()
    {
        $logs = LogAktivitas::with('pengguna')->latest('id_log')->get();
        return view('log.index', compact('logs'));
    }
}
