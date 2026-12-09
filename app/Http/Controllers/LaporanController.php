<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Divisi;
use App\Models\Kegiatan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        [$divisi, $status, $tanggalAwal, $tanggalAkhir] = $this->filters($request);
        $jenis = $this->jenis($request);

        return view('laporan.index', array_merge($this->data($jenis, $divisi, $status, $tanggalAwal, $tanggalAkhir), [
            'divisis' => Divisi::orderBy('nama_divisi')->get(),
        ]));
    }

    public function cetak(Request $request): Response
    {
        [$divisi, $status, $tanggalAwal, $tanggalAkhir] = $this->filters($request);
        $jenis = $this->jenis($request);
        $tanggalCetak = now('Asia/Jakarta');

        $pdf = Pdf::loadView('laporan.pdf', array_merge($this->data($jenis, $divisi, $status, $tanggalAwal, $tanggalAkhir), [
            'tanggalCetak' => $tanggalCetak,
        ]))->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-'.$jenis.'-'.$tanggalCetak->format('Ymd-His').'.pdf');
    }

    private function data(string $jenis, ?Divisi $divisi, string $status, ?Carbon $tanggalAwal, ?Carbon $tanggalAkhir): array
    {
        return [
            'jenis' => $jenis,
            'divisi' => $divisi,
            'status' => $status,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'anggotas' => $jenis === 'anggota' ? $this->query($divisi, $status, $tanggalAwal, $tanggalAkhir)->get() : collect(),
            'daftarDivisi' => $jenis === 'divisi'
                ? Divisi::withCount('users')->orderBy('nama_divisi')->get()
                : collect(),
            'kegiatans' => $jenis === 'kegiatan'
                ? Kegiatan::query()
                    ->when($tanggalAwal, fn (Builder $query) => $query->whereDate('tanggal', '>=', $tanggalAwal->toDateString()))
                    ->when($tanggalAkhir, fn (Builder $query) => $query->whereDate('tanggal', '<=', $tanggalAkhir->toDateString()))
                    ->orderByDesc('tanggal')
                    ->orderByDesc('jam_buka_absen')
                    ->get()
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
        $tanggalAwal = $this->tanggal($request->query('tanggal_awal'));
        $tanggalAkhir = $this->tanggal($request->query('tanggal_akhir'));

        if (! in_array($status, ['aktif', 'nonaktif'], true)) {
            $status = '';
        }

        if ($tanggalAwal && $tanggalAkhir && $tanggalAwal->gt($tanggalAkhir)) {
            [$tanggalAwal, $tanggalAkhir] = [$tanggalAkhir, $tanggalAwal];
        }

        return [$divisi, $status, $tanggalAwal, $tanggalAkhir];
    }

    private function tanggal(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! Carbon::hasFormat($value, 'Y-m-d')) {
            return null;
        }

        return Carbon::createFromFormat('Y-m-d', $value, 'Asia/Jakarta')->startOfDay();
    }

    private function query(?Divisi $divisi, string $status, ?Carbon $tanggalAwal, ?Carbon $tanggalAkhir): Builder
    {
        return User::query()
            ->whereNotNull('nomor_anggota')
            ->with('divisi')
            ->when($divisi, fn (Builder $query) => $query->whereBelongsTo($divisi))
            ->when($status !== '', fn (Builder $query) => $query->where('status', $status))
            ->when($tanggalAwal, fn (Builder $query) => $query->where('created_at', '>=', $tanggalAwal->copy()->utc()))
            ->when($tanggalAkhir, fn (Builder $query) => $query->where('created_at', '<', $tanggalAkhir->copy()->addDay()->utc()))
            ->orderBy('divisi_id')
            ->orderBy('name');
    }
}
