<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AnggotaTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    private function buatDivisi(string $nama): Divisi
    {
        return Divisi::create(['nama_divisi' => $nama]);
    }

    private function buatAnggota(Divisi $divisi, array $atribut = []): Anggota
    {
        $foto = 'wajah/' . Str::uuid() . '.jpg';
        Storage::disk('public')->put($foto, 'foto');

        return Anggota::create(array_merge([
            'divisi_id' => $divisi->id,
            'nama_lengkap' => 'Anggota Uji',
            'jenis_kelamin' => 'L',
            'no_wa' => '081200000000',
            'foto_wajah' => $foto,
            'status' => 'aktif',
        ], $atribut));
    }

    private function dataAnggota(Divisi $divisi, array $atribut = []): array
    {
        return array_merge([
            'divisi_id' => $divisi->id,
            'nama_lengkap' => 'Anggota Baru',
            'jenis_kelamin' => 'P',
            'no_wa' => '081200000001',
            'email' => 'anggota-baru@example.test',
            'password' => 'password-kuat',
            'password_confirmation' => 'password-kuat',
            'role' => 'anggota',
            'status' => 'aktif',
        ], $atribut);
    }

    public function test_index_searches_by_name_and_filters_by_division(): void
    {
        Storage::fake('public');

        $fotografi = $this->buatDivisi('Fotografi');
        $videografi = $this->buatDivisi('Videografi');

        $budiSantoso = $this->buatAnggota($fotografi, ['nama_lengkap' => 'Budi Santoso']);
        $this->buatAnggota($videografi, ['nama_lengkap' => 'Siti Aminah']);
        $budiHartono = $this->buatAnggota($videografi, ['nama_lengkap' => 'Budi Hartono']);

        $this->actingAsAdmin()
            ->get(route('anggota.index', ['q' => 'Budi', 'divisi' => $videografi->id]))
            ->assertOk()
            ->assertSee('Budi Hartono')
            ->assertDontSee('Budi Santoso')
            ->assertDontSee('Siti Aminah')
            ->assertViewHas('anggotas', fn ($anggotas) => $anggotas->count() === 1 && $anggotas->first()->is($budiHartono));

        $this->actingAsAdmin()
            ->get(route('anggota.index', ['q' => $budiSantoso->nomor_anggota]))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Budi Hartono')
            ->assertViewHas('anggotas', fn ($anggotas) => $anggotas->count() === 1 && $anggotas->first()->is($budiSantoso));
    }

    public function test_create_page_loads(): void
    {
        $this->buatDivisi('Fotografi');

        $this->actingAsAdmin()
            ->get(route('anggota.create'))
            ->assertOk()
            ->assertSee('Tambah Anggota')
            ->assertDontSee('name="nomor_anggota"', false)
            ->assertSee('Foto Wajah')
            ->assertSee('Email Login')
            ->assertSee('Hak Akses')
            ->assertSee('password_confirmation')
            ->assertSee('Fotografi');
    }

    public function test_store_creates_member_with_qr_token_and_photo(): void
    {
        Storage::fake('public');
        $divisi = $this->buatDivisi('Fotografi');

        $this->actingAsAdmin()
            ->post(route('anggota.store'), $this->dataAnggota($divisi, [
                'foto_wajah' => UploadedFile::fake()->image('wajah.jpg', 160, 160),
            ]))
            ->assertRedirect(route('anggota.index'))
            ->assertSessionHas('success', 'Anggota berhasil ditambahkan.');

        $anggota = Anggota::whereNotNull('nomor_anggota')->firstOrFail();

        $this->assertSame('Anggota Baru', $anggota->nama_lengkap);
        $this->assertSame('PCV-' . now('Asia/Jakarta')->format('Y') . '-001', $anggota->nomor_anggota);
        $this->assertTrue(Str::isUuid($anggota->qr_token));
        $this->assertStringStartsWith('wajah/', $anggota->foto_wajah);
        Storage::disk('public')->assertExists($anggota->foto_wajah);
    }

    public function test_store_requires_photo(): void
    {
        Storage::fake('public');
        $divisi = $this->buatDivisi('Fotografi');

        $this->from(route('anggota.create'))
            ->actingAsAdmin()
            ->post(route('anggota.store'), $this->dataAnggota($divisi))
            ->assertRedirect(route('anggota.create'))
            ->assertSessionHasErrors([
                'foto_wajah' => 'Foto wajah wajib diunggah.',
            ]);

        $this->assertDatabaseMissing('users', ['email' => 'anggota-baru@example.test']);
    }

    public function test_nomor_anggota_is_generated_and_ignores_manual_input(): void
    {
        Storage::fake('public');
        $divisi = $this->buatDivisi('Fotografi');

        $first = $this->buatAnggota($divisi, ['nomor_anggota' => 'MANUAL-999']);
        $second = $this->buatAnggota($divisi);
        $tahun = now('Asia/Jakarta')->format('Y');

        $this->assertSame("PCV-{$tahun}-001", $first->nomor_anggota);
        $this->assertSame("PCV-{$tahun}-002", $second->nomor_anggota);
    }

    public function test_show_displays_profile_and_qr_code(): void
    {
        Storage::fake('public');
        $divisi = $this->buatDivisi('Fotografi');
        $anggota = $this->buatAnggota($divisi, ['nama_lengkap' => 'Budi Santoso']);

        $this->actingAsAdmin()
            ->get(route('anggota.show', $anggota))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee($anggota->nomor_anggota)
            ->assertSee('Fotografi')
            ->assertSee('QR Code Anggota')
            ->assertSee($anggota->qr_token)
            ->assertSee('<svg', false);
    }

    public function test_edit_page_loads(): void
    {
        Storage::fake('public');
        $divisi = $this->buatDivisi('Fotografi');
        $anggota = $this->buatAnggota($divisi, ['nama_lengkap' => 'Budi Santoso']);

        $this->actingAsAdmin()
            ->get(route('anggota.edit', $anggota))
            ->assertOk()
            ->assertSee('Edit Anggota')
            ->assertSee('Budi Santoso')
            ->assertSee('Foto saat ini');
    }

    public function test_update_keeps_qr_token_and_photo_when_not_replaced(): void
    {
        Storage::fake('public');
        $divisi = $this->buatDivisi('Fotografi');
        $anggota = $this->buatAnggota($divisi, ['nama_lengkap' => 'Nama Lama']);
        $qrToken = $anggota->qr_token;
        $foto = $anggota->foto_wajah;
        $nomor = $anggota->nomor_anggota;

        $this->actingAsAdmin()
            ->put(route('anggota.update', $anggota), $this->dataAnggota($divisi, [
                'nama_lengkap' => 'Nama Baru',
                'status' => 'nonaktif',
            ]))
            ->assertRedirect(route('anggota.index'))
            ->assertSessionHas('success', 'Anggota berhasil diperbarui.');

        $anggota->refresh();

        $this->assertSame('Nama Baru', $anggota->nama_lengkap);
        $this->assertSame('nonaktif', $anggota->status);
        $this->assertSame($nomor, $anggota->nomor_anggota);
        $this->assertSame($qrToken, $anggota->qr_token);
        $this->assertSame($foto, $anggota->foto_wajah);
        Storage::disk('public')->assertExists($foto);
    }

    public function test_update_replaces_photo_and_deletes_old_file(): void
    {
        Storage::fake('public');
        $divisi = $this->buatDivisi('Fotografi');
        $anggota = $this->buatAnggota($divisi);
        $qrToken = $anggota->qr_token;
        $fotoLama = $anggota->foto_wajah;

        $this->actingAsAdmin()
            ->put(route('anggota.update', $anggota), $this->dataAnggota($divisi, [
                'foto_wajah' => UploadedFile::fake()->image('wajah-baru.png', 160, 160),
            ]))
            ->assertRedirect(route('anggota.index'));

        $anggota->refresh();

        $this->assertNotSame($fotoLama, $anggota->foto_wajah);
        $this->assertSame($qrToken, $anggota->qr_token);
        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($anggota->foto_wajah);
    }

    public function test_destroy_deletes_member_and_photo(): void
    {
        Storage::fake('public');
        $divisi = $this->buatDivisi('Fotografi');
        $anggota = $this->buatAnggota($divisi);
        $foto = $anggota->foto_wajah;

        $this->actingAsAdmin()
            ->delete(route('anggota.destroy', $anggota))
            ->assertRedirect(route('anggota.index'))
            ->assertSessionHas('success', 'Anggota berhasil dihapus.');

        $this->assertModelMissing($anggota);
        Storage::disk('public')->assertMissing($foto);
    }

    public function test_guests_cannot_manage_members(): void
    {
        $this->get(route('anggota.index'))->assertRedirect(route('login'));
    }
}
