<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\Kegiatan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        [$divisi, $status] = $this->filters($request);
        $jenis = $this->jenis($request);

        return view('laporan.index', array_merge($this->data($jenis, $divisi, $status), [
            'divisis' => Divisi::orderBy('nama_divisi')->get(),
        ]));
    }

    public function cetak(Request $request): Response
    {
        [$divisi, $status] = $this->filters($request);
        $jenis = $this->jenis($request);
        $tanggalCetak = now('Asia/Jakarta');

        $pdf = Pdf::loadView('laporan.pdf', array_merge($this->data($jenis, $divisi, $status), [
            'tanggalCetak' => $tanggalCetak,
        ]))->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-' . $jenis . '-' . $tanggalCetak->format('Ymd-His') . '.pdf');
    }

    private function data(string $jenis, ?Divisi $divisi, string $status): array
    {
        return [
            'jenis' => $jenis,
            'divisi' => $divisi,
            'status' => $status,
            'anggotas' => $jenis === 'anggota' ? $this->query($divisi, $status)->get() : collect(),
            'daftarDivisi' => $jenis === 'divisi'
                ? Divisi::withCount('anggotas')->orderBy('nama_divisi')->get()
                : collect(),
            'kegiatans' => $jenis === 'kegiatan'
                ? Kegiatan::orderByDesc('tanggal')->orderByDesc('jam_buka_absen')->get()
                : collect(),
        ];
    }

    private function jenis(Request $request): string
    {
        $jenis = (string) $request->query('jenis', 'anggota');

        return in_array($jenis, ['anggota', 'divisi', 'kegiatan'], true) ? $jenis : 'anggota';
    }

    private function filters(Request $request): array
    {
        $divisi = Divisi::find($request->integer('divisi'));
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['aktif', 'nonaktif'], true)) {
            $status = '';
        }

        return [$divisi, $status];
    }

    private function query(?Divisi $divisi, string $status): Builder
    {
        return Anggota::query()
            ->with('divisi')
            ->when($divisi, fn (Builder $query) => $query->whereBelongsTo($divisi))
            ->when($status !== '', fn (Builder $query) => $query->where('status', $status))
            ->orderBy('divisi_id')
            ->orderBy('nama_lengkap');
    }
}
