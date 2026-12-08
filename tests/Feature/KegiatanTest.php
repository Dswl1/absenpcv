<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KegiatanTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    private function buatKegiatan(array $atribut = []): Kegiatan
    {
        return Kegiatan::create(array_merge([
            'nama_kegiatan' => 'Workshop Fotografi',
            'lokasi' => 'Studio PCV',
            'tanggal' => '2026-12-08',
            'jam_buka_absen' => '08:00',
            'batas_terlambat' => '08:15',
            'jam_tutup_absen' => '10:00',
            'status_sesi' => 'draft',
        ], $atribut));
    }

    private function dataKegiatan(array $atribut = []): array
    {
        return array_merge([
            'nama_kegiatan' => 'Sharing Session',
            'lokasi' => 'Ruang PCV',
            'tanggal' => '2026-12-10',
            'jam_buka_absen' => '13:00',
            'batas_terlambat' => '13:15',
            'jam_tutup_absen' => '15:00',
        ], $atribut);
    }

    public function test_index_lists_schedules_with_times_and_status_badges(): void
    {
        $this->buatKegiatan(['status_sesi' => 'dibuka']);
        $this->buatKegiatan(['nama_kegiatan' => 'Sharing Session', 'status_sesi' => 'ditutup']);
        $this->buatKegiatan(['nama_kegiatan' => 'Evaluasi', 'status_sesi' => 'draft']);

        $this->actingAsAdmin()
            ->get(route('kegiatan.index'))
            ->assertOk()
            ->assertSee('Workshop Fotografi')
            ->assertSee('Sharing Session')
            ->assertSee('Evaluasi')
            ->assertSee('Buka')
            ->assertSee('Batas Telat')
            ->assertSee('Tutup')
            ->assertSee('08:00')
            ->assertSee('08:15')
            ->assertSee('10:00')
            ->assertSee('Dibuka')
            ->assertSee('Ditutup')
            ->assertSee('Draft')
            ->assertSee('Tutup Sesi')
            ->assertSee('Buka Sesi')
            ->assertSee('data-datatable', false);
    }

    public function test_create_page_loads_with_time_guidance(): void
    {
        $this->actingAsAdmin()
            ->get(route('kegiatan.create'))
            ->assertOk()
            ->assertSee('Tambah Jadwal Kegiatan')
            ->assertSee('Kode Kegiatan')
            ->assertSee('Dibuat otomatis saat disimpan')
            ->assertDontSee('name="kode_kegiatan"', false)
            ->assertSee('Batas Keterlambatan Maksimal')
            ->assertSee('Absen setelah jam ini dihitung terlambat.')
            ->assertSee('Jam Buka Absen')
            ->assertSee('Jam Tutup Absen');
    }

    public function test_store_creates_schedule_with_draft_status(): void
    {
        $this->actingAsAdmin()
            ->post(route('kegiatan.store'), $this->dataKegiatan())
            ->assertRedirect(route('kegiatan.index'))
            ->assertSessionHas('success', 'Jadwal kegiatan berhasil ditambahkan.');

        $kegiatan = Kegiatan::firstOrFail();

        $this->assertSame('KGT-' . now('Asia/Jakarta')->format('Y') . '-001', $kegiatan->kode_kegiatan);
        $this->assertSame('2026-12-10', $kegiatan->tanggal->toDateString());
        $this->assertSame('13:00:00', $kegiatan->jam_buka_absen);
        $this->assertSame('draft', $kegiatan->status_sesi);
    }

    public function test_store_rejects_invalid_time_order(): void
    {
        $this->from(route('kegiatan.create'))
            ->actingAsAdmin()
            ->post(route('kegiatan.store'), $this->dataKegiatan([
                'batas_terlambat' => '12:59',
            ]))
            ->assertRedirect(route('kegiatan.create'))
            ->assertSessionHasErrors(['batas_terlambat' => 'Batas keterlambatan harus sama dengan atau setelah jam buka absen.']);

        $this->from(route('kegiatan.create'))
            ->actingAsAdmin()
            ->post(route('kegiatan.store'), $this->dataKegiatan([
                'jam_tutup_absen' => '13:15',
            ]))
            ->assertRedirect(route('kegiatan.create'))
            ->assertSessionHasErrors(['jam_tutup_absen' => 'Jam tutup absen harus setelah batas keterlambatan.']);

        $this->assertDatabaseCount('kegiatans', 0);
    }

    public function test_kode_kegiatan_is_generated_and_ignores_manual_input(): void
    {
        $first = $this->buatKegiatan(['kode_kegiatan' => 'MANUAL-999']);
        $second = $this->buatKegiatan();
        $tahun = now('Asia/Jakarta')->format('Y');

        $this->assertSame("KGT-{$tahun}-001", $first->kode_kegiatan);
        $this->assertSame("KGT-{$tahun}-002", $second->kode_kegiatan);
    }

    public function test_edit_page_and_update_keep_session_status(): void
    {
        $kegiatan = $this->buatKegiatan(['status_sesi' => 'dibuka']);
        $kode = $kegiatan->kode_kegiatan;

        $this->actingAsAdmin()
            ->get(route('kegiatan.edit', $kegiatan))
            ->assertOk()
            ->assertSee('Edit Jadwal Kegiatan')
            ->assertSee('Workshop Fotografi')
            ->assertSee($kode)
            ->assertSee('value="08:00"', false)
            ->assertSee('Dibuka');

        $this->actingAsAdmin()
            ->put(route('kegiatan.update', $kegiatan), $this->dataKegiatan([
                'nama_kegiatan' => 'Workshop Fotografi Lanjutan',
            ]))
            ->assertRedirect(route('kegiatan.index'))
            ->assertSessionHas('success', 'Jadwal kegiatan berhasil diperbarui.');

        $kegiatan->refresh();

        $this->assertSame('Workshop Fotografi Lanjutan', $kegiatan->nama_kegiatan);
        $this->assertSame($kode, $kegiatan->kode_kegiatan);
        $this->assertSame('dibuka', $kegiatan->status_sesi);
    }

    public function test_status_toggle_opens_and_closes_session(): void
    {
        $kegiatan = $this->buatKegiatan();

        $this->actingAsAdmin()
            ->patch(route('kegiatan.status', $kegiatan))
            ->assertRedirect()
            ->assertSessionHas('success', 'Sesi absensi dibuka.');

        $this->assertSame('dibuka', $kegiatan->refresh()->status_sesi);

        $this->actingAsAdmin()
            ->patch(route('kegiatan.status', $kegiatan))
            ->assertRedirect()
            ->assertSessionHas('success', 'Sesi absensi ditutup.');

        $this->assertSame('ditutup', $kegiatan->refresh()->status_sesi);
    }

    public function test_destroy_deletes_schedule(): void
    {
        $kegiatan = $this->buatKegiatan();

        $this->actingAsAdmin()
            ->delete(route('kegiatan.destroy', $kegiatan))
            ->assertRedirect(route('kegiatan.index'))
            ->assertSessionHas('success', 'Jadwal kegiatan berhasil dihapus.');

        $this->assertModelMissing($kegiatan);
    }

    public function test_is_absen_terbuka_checks_status_date_and_time_window(): void
    {
        $kegiatan = $this->buatKegiatan(['status_sesi' => 'dibuka']);

        Carbon::setTestNow(Carbon::parse('2026-12-08 09:00:00', 'Asia/Jakarta'));
        $this->assertTrue($kegiatan->isAbsenTerbuka());

        Carbon::setTestNow(Carbon::parse('2026-12-08 07:59:59', 'Asia/Jakarta'));
        $this->assertFalse($kegiatan->isAbsenTerbuka());

        Carbon::setTestNow(Carbon::parse('2026-12-08 10:00:01', 'Asia/Jakarta'));
        $this->assertFalse($kegiatan->isAbsenTerbuka());

        Carbon::setTestNow(Carbon::parse('2026-12-09 09:00:00', 'Asia/Jakarta'));
        $this->assertFalse($kegiatan->isAbsenTerbuka());

        Carbon::setTestNow(Carbon::parse('2026-12-08 09:00:00', 'Asia/Jakarta'));
        $kegiatan->status_sesi = 'ditutup';
        $this->assertFalse($kegiatan->isAbsenTerbuka());
    }

    public function test_cek_status_kehadiran_uses_late_boundary(): void
    {
        $kegiatan = $this->buatKegiatan();

        $this->assertSame('hadir', $kegiatan->cekStatusKehadiran(Carbon::parse('2026-12-08 08:15:00', 'Asia/Jakarta')));
        $this->assertSame('terlambat', $kegiatan->cekStatusKehadiran(Carbon::parse('2026-12-08 08:15:01', 'Asia/Jakarta')));
    }

    public function test_dashboard_shows_active_session_only_within_window(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-08 09:00:00', 'Asia/Jakarta'));

        $aktif = $this->buatKegiatan([
            'nama_kegiatan' => 'Sesi Aktif Hari Ini',
            'status_sesi' => 'dibuka',
        ]);

        $draft = $this->buatKegiatan([
            'nama_kegiatan' => 'Sesi Draft',
            'status_sesi' => 'draft',
        ]);

        $this->actingAsAdmin()
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Sesi Absensi Aktif')
            ->assertSee('Sesi Aktif Hari Ini')
            ->assertDontSee($draft->nama_kegiatan)
            ->assertViewHas('sesiAktif', fn ($sesi) => $sesi?->is($aktif));

        Carbon::setTestNow(Carbon::parse('2026-12-08 11:00:00', 'Asia/Jakarta'));

        $this->actingAsAdmin()
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Sesi Absensi Aktif');
    }

    public function test_guests_cannot_manage_schedules(): void
    {
        $this->get(route('kegiatan.index'))->assertRedirect(route('login'));

        $kegiatan = $this->buatKegiatan();

        $this->patch(route('kegiatan.status', $kegiatan))->assertRedirect(route('login'));
    }
}
