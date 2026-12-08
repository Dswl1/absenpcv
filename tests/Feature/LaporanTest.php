<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\Kegiatan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    private Divisi $fotografi;

    private Divisi $videografi;

    private Anggota $budi;

    private Anggota $siti;

    private Anggota $rina;

    protected function setUp(): void
    {
        parent::setUp();

        $this->fotografi = Divisi::create(['nama_divisi' => 'Fotografi']);
        $this->videografi = Divisi::create(['nama_divisi' => 'Videografi']);

        $this->budi = $this->buatAnggota($this->fotografi, 'PCV-001', 'Budi Santoso', 'L', 'aktif');
        $this->siti = $this->buatAnggota($this->fotografi, 'PCV-002', 'Siti Aminah', 'P', 'nonaktif');
        $this->rina = $this->buatAnggota($this->videografi, 'PCV-003', 'Rina Wijaya', 'P', 'aktif');
    }

    private function buatAnggota(Divisi $divisi, string $nomor, string $nama, string $jk, string $status): Anggota
    {
        return Anggota::create([
            'divisi_id' => $divisi->id,
            'nomor_anggota' => $nomor,
            'nama_lengkap' => $nama,
            'jenis_kelamin' => $jk,
            'no_wa' => '081200000000',
            'foto_wajah' => 'wajah/uji.jpg',
            'status' => $status,
        ]);
    }

    private function actingAsAdmin(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    private function buatKegiatan(array $atribut = []): Kegiatan
    {
        return Kegiatan::create(array_merge([
            'nama_kegiatan' => 'Workshop Fotografi',
            'lokasi' => 'Studio PCV',
            'tanggal' => '2026-12-10',
            'jam_buka_absen' => '08:00',
            'batas_terlambat' => '08:15',
            'jam_tutup_absen' => '10:00',
            'status_sesi' => 'dibuka',
        ], $atribut));
    }

    public function test_index_shows_filter_form_and_all_members(): void
    {
        $this->actingAsAdmin()
            ->get(route('laporan.index'))
            ->assertOk()
            ->assertSee('Laporan Anggota')
            ->assertSee('Semua Divisi')
            ->assertSee('Semua Status')
            ->assertSee('Tanggal Awal')
            ->assertSee('Tanggal Akhir')
            ->assertSee('Cetak PDF')
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Aminah')
            ->assertSee('Rina Wijaya')
            ->assertSee('3 anggota')
            ->assertViewHas('anggotas', fn ($anggotas) => $anggotas->count() === 3);
    }

    public function test_index_filters_members_by_division_and_status(): void
    {
        $this->actingAsAdmin()
            ->get(route('laporan.index', ['divisi' => $this->fotografi->id, 'status' => 'aktif']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah')
            ->assertDontSee('Rina Wijaya')
            ->assertSee('1 anggota')
            ->assertViewHas('anggotas', fn ($anggotas) => $anggotas->count() === 1 && $anggotas->first()->is($this->budi));

        $this->actingAsAdmin()
            ->get(route('laporan.index', ['divisi' => $this->fotografi->id]))
            ->assertOk()
            ->assertViewHas('anggotas', fn ($anggotas) => $anggotas->count() === 2);
    }

    public function test_index_filters_members_by_registration_date(): void
    {
        $this->budi->forceFill(['created_at' => Carbon::parse('2026-12-01 10:00:00', 'Asia/Jakarta')->utc()])->save();
        $this->siti->forceFill(['created_at' => Carbon::parse('2026-12-05 10:00:00', 'Asia/Jakarta')->utc()])->save();
        $this->rina->forceFill(['created_at' => Carbon::parse('2026-12-10 10:00:00', 'Asia/Jakarta')->utc()])->save();

        $this->actingAsAdmin()
            ->get(route('laporan.index', [
                'tanggal_awal' => '2026-12-04',
                'tanggal_akhir' => '2026-12-08',
            ]))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertDontSee('Budi Santoso')
            ->assertDontSee('Rina Wijaya')
            ->assertSee('1 anggota')
            ->assertSee('04 Des 2026 - 08 Des 2026')
            ->assertViewHas('anggotas', fn ($anggotas) => $anggotas->count() === 1 && $anggotas->first()->is($this->siti));

        $this->actingAsAdmin()
            ->get(route('laporan.index', [
                'tanggal_awal' => '2026-12-08',
                'tanggal_akhir' => '2026-12-04',
            ]))
            ->assertViewHas('anggotas', fn ($anggotas) => $anggotas->count() === 1 && $anggotas->first()->is($this->siti));
    }

    public function test_invalid_filters_fall_back_to_all_members(): void
    {
        $this->actingAsAdmin()
            ->get(route('laporan.index', ['divisi' => 999999, 'status' => 'tidak-valid', 'tanggal_awal' => 'bukan-tanggal']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Aminah')
            ->assertSee('Rina Wijaya')
            ->assertViewHas('anggotas', fn ($anggotas) => $anggotas->count() === 3);
    }

    public function test_index_shows_division_report(): void
    {
        $this->actingAsAdmin()
            ->get(route('laporan.index', ['jenis' => 'divisi']))
            ->assertOk()
            ->assertSee('Laporan Divisi')
            ->assertSee('Fotografi')
            ->assertSee('Videografi')
            ->assertSee('2 divisi')
            ->assertDontSee('Budi Santoso')
            ->assertViewHas('daftarDivisi', fn ($divisis) => $divisis->count() === 2);
    }

    public function test_index_shows_kegiatan_report(): void
    {
        $kegiatan = $this->buatKegiatan();

        $this->actingAsAdmin()
            ->get(route('laporan.index', ['jenis' => 'kegiatan']))
            ->assertOk()
            ->assertSee('Laporan Kegiatan')
            ->assertSee($kegiatan->kode_kegiatan)
            ->assertSee('Workshop Fotografi')
            ->assertSee('Studio PCV')
            ->assertSee('Dibuka')
            ->assertSee('1 kegiatan')
            ->assertDontSee('Budi Santoso')
            ->assertViewHas('kegiatans', fn ($kegiatans) => $kegiatans->count() === 1);
    }

    public function test_index_filters_kegiatan_by_date_range(): void
    {
        $awal = $this->buatKegiatan(['nama_kegiatan' => 'Workshop Awal', 'tanggal' => '2026-12-10']);
        $akhir = $this->buatKegiatan(['nama_kegiatan' => 'Workshop Akhir', 'tanggal' => '2026-12-20']);

        $this->actingAsAdmin()
            ->get(route('laporan.index', [
                'jenis' => 'kegiatan',
                'tanggal_awal' => '2026-12-15',
                'tanggal_akhir' => '2026-12-31',
            ]))
            ->assertOk()
            ->assertSee('Workshop Akhir')
            ->assertDontSee('Workshop Awal')
            ->assertSee('1 kegiatan')
            ->assertSee('15 Des 2026 - 31 Des 2026')
            ->assertViewHas('kegiatans', fn ($kegiatans) => $kegiatans->count() === 1 && $kegiatans->first()->is($akhir));
    }

    public function test_invalid_report_type_falls_back_to_members(): void
    {
        $this->actingAsAdmin()
            ->get(route('laporan.index', ['jenis' => 'tidak-valid']))
            ->assertOk()
            ->assertSee('Laporan Anggota')
            ->assertSee('Budi Santoso')
            ->assertSee('3 anggota');
    }

    public function test_pdf_view_contains_kop_table_and_signature(): void
    {
        $html = view('laporan.pdf', [
            'anggotas' => collect([$this->budi]),
            'divisi' => $this->fotografi,
            'status' => 'aktif',
            'tanggalAwal' => Carbon::parse('2026-12-01', 'Asia/Jakarta'),
            'tanggalAkhir' => Carbon::parse('2026-12-08', 'Asia/Jakarta'),
            'tanggalCetak' => now('Asia/Jakarta'),
        ])->render();

        $this->assertStringContainsString('PHOS CREATIVE VISUAL', $html);
        $this->assertStringContainsString('Laporan Data Master Anggota', $html);
        $this->assertStringContainsString('Dicetak:', $html);
        $this->assertStringContainsString('Nomor Anggota', $html);
        $this->assertStringContainsString('Tanggal Daftar', $html);
        $this->assertStringContainsString('01 Des 2026 - 08 Des 2026', $html);
        $this->assertStringContainsString('Budi Santoso', $html);
        $this->assertStringContainsString('Fotografi', $html);
        $this->assertStringContainsString('Pengurus PCV', $html);
    }

    public function test_pdf_division_report_lists_divisions_and_member_counts(): void
    {
        $html = view('laporan.pdf', [
            'jenis' => 'divisi',
            'divisi' => null,
            'status' => '',
            'daftarDivisi' => Divisi::withCount('anggotas')->orderBy('nama_divisi')->get(),
            'tanggalCetak' => now('Asia/Jakarta'),
        ])->render();

        $this->assertStringContainsString('Laporan Data Divisi', $html);
        $this->assertStringContainsString('Jumlah Anggota', $html);
        $this->assertStringContainsString('Fotografi', $html);
        $this->assertStringContainsString('Total: 2 divisi', $html);
        $this->assertStringContainsString('Pengurus PCV', $html);
    }

    public function test_pdf_kegiatan_report_lists_schedules_and_times(): void
    {
        $kegiatan = $this->buatKegiatan();

        $html = view('laporan.pdf', [
            'jenis' => 'kegiatan',
            'divisi' => null,
            'status' => '',
            'kegiatans' => collect([$kegiatan]),
            'tanggalCetak' => now('Asia/Jakarta'),
        ])->render();

        $this->assertStringContainsString('Laporan Data Jadwal Kegiatan', $html);
        $this->assertStringContainsString($kegiatan->kode_kegiatan, $html);
        $this->assertStringContainsString('Workshop Fotografi', $html);
        $this->assertStringContainsString('Studio PCV', $html);
        $this->assertStringContainsString('08:00', $html);
        $this->assertStringContainsString('08:15', $html);
        $this->assertStringContainsString('10:00', $html);
        $this->assertStringContainsString('Total: 1 kegiatan', $html);
        $this->assertStringContainsString('Pengurus PCV', $html);
    }

    public function test_cetak_accepts_non_member_report_type(): void
    {
        $this->buatKegiatan();

        $response = $this->actingAsAdmin()
            ->get(route('laporan.cetak', ['jenis' => 'kegiatan']));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('laporan-kegiatan-', $response->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_cetak_endpoint_returns_pdf(): void
    {
        $response = $this->actingAsAdmin()
            ->get(route('laporan.cetak', ['divisi' => $this->videografi->id, 'status' => 'aktif']));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_guests_cannot_access_reports(): void
    {
        $this->get(route('laporan.index'))->assertRedirect(route('login'));
        $this->get(route('laporan.cetak'))->assertRedirect(route('login'));
    }
}
