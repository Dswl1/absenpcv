<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Divisi extends Model
{
    protected $table = 'divisis';

    public $timestamps = false;

    protected $fillable = [
        'nama_divisi',
    ];

    public function anggotas(): HasMany
    {
        return $this->hasMany(Anggota::class);
    }
}
