<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DivisiController extends Controller
{
    public function index(): View
    {
        return view('divisi.index', [
            'divisis' => Divisi::withCount('anggotas')->orderBy('nama_divisi')->get(),
        ]);
    }

    public function create(): View
    {
        return view('divisi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Divisi::create($this->validated($request));

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function edit(Divisi $divisi): View
    {
        return view('divisi.edit', ['divisi' => $divisi]);
    }

    public function update(Request $request, Divisi $divisi): RedirectResponse
    {
        $divisi->update($this->validated($request, $divisi));

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Divisi berhasil diperbarui.');
    }

    public function destroy(Divisi $divisi): RedirectResponse
    {
        $divisi->delete();

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Divisi berhasil dihapus.');
    }

    private function validated(Request $request, ?Divisi $divisi = null): array
    {
        return $request->validate([
            'nama_divisi' => [
                'required',
                'string',
                'max:255',
                Rule::unique('divisis', 'nama_divisi')->ignore($divisi),
            ],
        ], [
            'nama_divisi.required' => 'Nama divisi wajib diisi.',
            'nama_divisi.max' => 'Nama divisi maksimal 255 karakter.',
            'nama_divisi.unique' => 'Nama divisi sudah digunakan.',
        ]);
    }
}
