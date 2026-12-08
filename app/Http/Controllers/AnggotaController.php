<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Divisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AnggotaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $divisiId = $request->integer('divisi');

        $anggotas = Anggota::query()
            ->with('divisi')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($query) use ($q) {
                    $query->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('nomor_anggota', 'like', "%{$q}%");
                });
            })
            ->when($divisiId > 0, fn ($query) => $query->where('divisi_id', $divisiId))
            ->latest()
            ->get();

        return view('anggota.index', [
            'anggotas' => $anggotas,
            'divisis' => Divisi::orderBy('nama_divisi')->get(),
            'q' => $q,
            'divisiId' => $divisiId,
        ]);
    }

    public function create(): View
    {
        return view('anggota.create', [
            'divisis' => Divisi::orderBy('nama_divisi')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['foto_wajah'] = $request->file('foto_wajah')->store('wajah', 'public');

        Anggota::create($validated);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Anggota $anggota): View
    {
        $anggota->load('divisi');

        return view('anggota.show', [
            'anggota' => $anggota,
            'qrCode' => QrCode::size(192)->margin(1)->generate($anggota->qr_token),
        ]);
    }

    public function edit(Anggota $anggota): View
    {
        return view('anggota.edit', [
            'anggota' => $anggota,
            'divisis' => Divisi::orderBy('nama_divisi')->get(),
        ]);
    }

    public function update(Request $request, Anggota $anggota): RedirectResponse
    {
        $validated = $this->validated($request, $anggota);
        $oldPhoto = $anggota->foto_wajah;

        if ($request->hasFile('foto_wajah')) {
            $validated['foto_wajah'] = $request->file('foto_wajah')->store('wajah', 'public');
        }

        $anggota->update($validated);

        if (isset($validated['foto_wajah'])) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota): RedirectResponse
    {
        $anggota->delete();
        Storage::disk('public')->delete($anggota->foto_wajah);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    private function validated(Request $request, ?Anggota $anggota = null): array
    {
        return $request->validate([
            'divisi_id' => ['required', 'integer', 'exists:divisis,id'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_wa' => ['required', 'string', 'max:20'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'foto_wajah' => [
                $anggota ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'divisi_id.required' => 'Divisi wajib dipilih.',
            'divisi_id.exists' => 'Divisi tidak valid.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
            'no_wa.required' => 'Nomor WA wajib diisi.',
            'no_wa.max' => 'Nomor WA maksimal 20 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'foto_wajah.required' => 'Foto wajah wajib diunggah.',
            'foto_wajah.image' => 'Foto wajah harus berupa gambar.',
            'foto_wajah.mimes' => 'Foto wajah harus berformat JPG, JPEG, atau PNG.',
            'foto_wajah.max' => 'Ukuran foto wajah maksimal 2 MB.',
        ]);
    }
}
