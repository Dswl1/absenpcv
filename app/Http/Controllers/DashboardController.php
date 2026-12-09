<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Divisi;
use App\Models\Kegiatan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'totalAnggota' => User::whereNotNull('nomor_anggota')->count(),
            'totalAnggotaAktif' => User::whereNotNull('nomor_anggota')->where('status', 'aktif')->count(),
            'totalDivisi' => Divisi::count(),
            'anggotaTerbaru' => User::with('divisi')->whereNotNull('nomor_anggota')->latest()->limit(5)->get(),
            'sesiAktif' => Kegiatan::where('status_sesi', 'dibuka')
                ->get()
                ->first(fn (Kegiatan $kegiatan) => $kegiatan->isAbsenTerbuka()),
        ]);
    }
}
