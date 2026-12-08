<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Anggota extends Model
{
    protected $table = 'anggotas';

    protected $fillable = [
        'divisi_id',
        'nama_lengkap',
        'jenis_kelamin',
        'no_wa',
        'foto_wajah',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (Anggota $anggota) {
            $tahun = now('Asia/Jakarta')->format('Y');
            $terakhir = static::where('nomor_anggota', 'like', "PCV-{$tahun}-%")
                ->pluck('nomor_anggota')
                ->map(fn (string $nomor) => (int) Str::afterLast($nomor, '-'))
                ->max();

            // shortcut: urut dari nomor terakhir per tahun; unique index menjaga bentrok saat simpan bersamaan.
            $anggota->nomor_anggota = sprintf('PCV-%s-%03d', $tahun, ((int) $terakhir) + 1);

            if (blank($anggota->qr_token)) {
                $anggota->qr_token = (string) Str::uuid();
            }
        });
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }
}
