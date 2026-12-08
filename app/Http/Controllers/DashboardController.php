<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\Kegiatan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'totalAnggota' => Anggota::count(),
            'totalAnggotaAktif' => Anggota::where('status', 'aktif')->count(),
            'totalDivisi' => Divisi::count(),
            'anggotaTerbaru' => Anggota::with('divisi')->latest()->limit(5)->get(),
            'sesiAktif' => Kegiatan::where('status_sesi', 'dibuka')
                ->get()
                ->first(fn (Kegiatan $kegiatan) => $kegiatan->isAbsenTerbuka()),
        ]);
    }
}
