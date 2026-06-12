<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $nama_lengkap = $user->nama_depan . ' ' . $user->nama_belakang;
        $waktu_login = session('waktu_login', now()->timezone('Asia/Jakarta')->format('d F Y H:i'));

        return view('dasboard.index', compact('nama_lengkap', 'waktu_login'));
    }
}
