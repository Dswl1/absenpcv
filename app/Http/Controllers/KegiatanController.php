<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(): View
    {
        return view('kegiatan.index', [
            'kegiatans' => Kegiatan::with('creator')->orderByDesc('tanggal')->orderByDesc('jam_buka_absen')->get(),
        ]);
    }

    public function create(): View
    {
        return view('kegiatan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $kegiatan = new Kegiatan($this->validated($request));
        $kegiatan->creator()->associate($request->user());
        $kegiatan->save();

        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        return view('kegiatan.edit', ['kegiatan' => $kegiatan]);
    }

    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $kegiatan->update($this->validated($request));

        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $kegiatan->delete();

        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }

    public function status(Kegiatan $kegiatan): RedirectResponse
    {
        $dibuka = $kegiatan->status_sesi === 'dibuka';

        $kegiatan->update(['status_sesi' => $dibuka ? 'ditutup' : 'dibuka']);

        return back()->with('success', $dibuka ? 'Sesi absensi ditutup.' : 'Sesi absensi dibuka.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam_buka_absen' => ['required', 'date_format:H:i'],
            'batas_terlambat' => ['required', 'date_format:H:i', 'after_or_equal:jam_buka_absen'],
            'jam_tutup_absen' => ['required', 'date_format:H:i', 'after:batas_terlambat'],
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'nama_kegiatan.max' => 'Nama kegiatan maksimal 255 karakter.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
            'tanggal.required' => 'Tanggal kegiatan wajib diisi.',
            'tanggal.date' => 'Tanggal kegiatan tidak valid.',
            'jam_buka_absen.required' => 'Jam buka absen wajib diisi.',
            'jam_buka_absen.date_format' => 'Format jam buka absen tidak valid (HH:MM).',
            'batas_terlambat.required' => 'Batas keterlambatan wajib diisi.',
            'batas_terlambat.date_format' => 'Format batas keterlambatan tidak valid (HH:MM).',
            'batas_terlambat.after_or_equal' => 'Batas keterlambatan harus sama dengan atau setelah jam buka absen.',
            'jam_tutup_absen.required' => 'Jam tutup absen wajib diisi.',
            'jam_tutup_absen.date_format' => 'Format jam tutup absen tidak valid (HH:MM).',
            'jam_tutup_absen.after' => 'Jam tutup absen harus setelah batas keterlambatan.',
        ]);
    }
}
