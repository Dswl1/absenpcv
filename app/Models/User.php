<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'divisi_id',
        'nomor_anggota',
        'jenis_kelamin',
        'no_wa',
        'qr_token',
        'foto_wajah',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (! $user->divisi_id) {
                return;
            }

            $tahun = now('Asia/Jakarta')->format('Y');
            $terakhir = static::where('nomor_anggota', 'like', "PCV-{$tahun}-%")
                ->pluck('nomor_anggota')
                ->map(fn (string $nomor) => (int) \Illuminate\Support\Str::afterLast($nomor, '-'))
                ->max();

            $user->nomor_anggota = sprintf('PCV-%s-%03d', $tahun, ((int) $terakhir) + 1);
            $user->qr_token = (string) \Illuminate\Support\Str::uuid();
        });
    }

    public function getNamaLengkapAttribute(): ?string
    {
        return $this->attributes['name'] ?? null;
    }

    public function setNamaLengkapAttribute(string $value): void
    {
        $this->attributes['name'] = $value;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }

    public function createdKegiatans(): HasMany
    {
        return $this->hasMany(Kegiatan::class, 'created_by');
    }
}
