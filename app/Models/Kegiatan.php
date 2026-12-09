<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Kegiatan extends Model
{
    protected $table = 'kegiatans';

    protected $fillable = [
        'nama_kegiatan',
        'lokasi',
        'tanggal',
        'jam_buka_absen',
        'batas_terlambat',
        'jam_tutup_absen',
        'status_sesi',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Kegiatan $kegiatan) {
            $tahun = now('Asia/Jakarta')->format('Y');
            $terakhir = static::where('kode_kegiatan', 'like', "KGT-{$tahun}-%")
                ->pluck('kode_kegiatan')
                ->map(fn (string $kode) => (int) Str::afterLast($kode, '-'))
                ->max();

            // shortcut: urut dari kode terakhir per tahun; unique index menjaga bentrok saat simpan bersamaan.
            $kegiatan->kode_kegiatan = sprintf('KGT-%s-%03d', $tahun, ((int) $terakhir) + 1);
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isAbsenTerbuka(): bool
    {
        $now = now('Asia/Jakarta');

        if ($this->status_sesi !== 'dibuka' || ! $this->tanggal->isSameDay($now)) {
            return false;
        }

        $jamSekarang = $now->format('H:i:s');
        $buka = Carbon::parse($this->jam_buka_absen)->format('H:i:s');
        $tutup = Carbon::parse($this->jam_tutup_absen)->format('H:i:s');

        return $jamSekarang >= $buka && $jamSekarang <= $tutup;
    }

    public function cekStatusKehadiran(Carbon $waktuAbsen): string
    {
        $batas = Carbon::parse($this->batas_terlambat)->format('H:i:s');

        return $waktuAbsen->format('H:i:s') <= $batas ? 'hadir' : 'terlambat';
    }
}
