<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_counts_and_five_latest_members(): void
    {
        $user = User::factory()->create();
        $fotografi = Divisi::create(['nama_divisi' => 'Fotografi']);
        Divisi::create(['nama_divisi' => 'Videografi']);

        $members = collect(range(1, 6))->map(function (int $i) use ($fotografi) {
            $anggota = Anggota::create([
                'divisi_id' => $fotografi->id,
                'nomor_anggota' => 'PCV-' . $i,
                'nama_lengkap' => 'Anggota ' . $i,
                'jenis_kelamin' => $i % 2 === 0 ? 'L' : 'P',
                'no_wa' => '08120000000' . $i,
                'foto_wajah' => 'wajah/anggota-' . $i . '.png',
                'status' => $i <= 4 ? 'aktif' : 'nonaktif',
            ]);

            $createdAt = now()->subDays(7 - $i);
            $anggota->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();

            return $anggota;
        });

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Anggota Terbaru')
            ->assertViewHas('totalAnggota', 6)
            ->assertViewHas('totalAnggotaAktif', 4)
            ->assertViewHas('totalDivisi', 2)
            ->assertViewHas('anggotaTerbaru', function ($latest) use ($members) {
                return $latest->count() === 5
                    && $latest->first()->is($members->last())
                    && ! $latest->contains(fn (Anggota $anggota) => $anggota->is($members->first()));
            });
    }
}
