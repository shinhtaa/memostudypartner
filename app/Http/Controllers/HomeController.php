<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Materi;
use App\Models\Soal;
use App\Models\User;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $totalMateri  = Materi::count();
            $totalSoal    = Soal::count();
            $totalSiswa   = User::where('role', 'siswa')->count();
            $materiTerbaru = Materi::orderBy('urutan_bab', 'asc')->take(5)->get();

            return view('admin.admin', compact('totalMateri', 'totalSoal', 'totalSiswa', 'materiTerbaru'));
        }

        return view('home');
    }
}