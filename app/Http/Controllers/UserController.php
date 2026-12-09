<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Divisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $divisiId = $request->integer('divisi');

        $anggotas = User::query()
            ->whereNotNull('nomor_anggota')
            ->with('divisi')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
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

        User::create($validated);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(User $anggota): View
    {
        abort_unless($anggota->nomor_anggota, 404);
        $anggota->load('divisi');

        return view('anggota.show', [
            'anggota' => $anggota,
            'qrCode' => QrCode::size(192)->margin(1)->generate($anggota->qr_token),
        ]);
    }

    public function edit(User $anggota): View
    {
        abort_unless($anggota->nomor_anggota, 404);

        return view('anggota.edit', [
            'anggota' => $anggota,
            'divisis' => Divisi::orderBy('nama_divisi')->get(),
        ]);
    }

    public function update(Request $request, User $anggota): RedirectResponse
    {
        abort_unless($anggota->nomor_anggota, 404);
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

    public function destroy(User $anggota): RedirectResponse
    {
        abort_unless($anggota->nomor_anggota, 404);
        $anggota->delete();
        Storage::disk('public')->delete($anggota->foto_wajah);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    private function validated(Request $request, ?User $anggota = null): array
    {
        if (! $request->filled('name') && $request->has('nama_lengkap')) {
            $request->merge(['name' => $request->input('nama_lengkap')]);
        }

        $rules = [
            'divisi_id' => ['required', 'integer', 'exists:divisis,id'],
            'name' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_wa' => ['required', 'string', 'max:20'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'foto_wajah' => [
                $anggota ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ];

        if (! $anggota) {
            $rules += [
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'role' => ['required', Rule::in(['admin', 'anggota'])],
            ];
        }

        return $request->validate($rules, [
            'divisi_id.required' => 'Divisi wajib dipilih.',
            'divisi_id.exists' => 'Divisi tidak valid.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Hak akses wajib dipilih.',
            'role.in' => 'Hak akses tidak valid.',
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
