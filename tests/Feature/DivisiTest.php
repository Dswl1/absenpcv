<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DivisiTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    private function anggota(Divisi $divisi, string $nomor): Anggota
    {
        return Anggota::create([
            'divisi_id' => $divisi->id,
            'nomor_anggota' => $nomor,
            'nama_lengkap' => 'Anggota ' . $nomor,
            'jenis_kelamin' => 'L',
            'no_wa' => '081200000000',
            'foto_wajah' => 'wajah/' . $nomor . '.png',
            'status' => 'aktif',
        ]);
    }

    public function test_index_lists_divisions_with_member_counts(): void
    {
        $fotografi = Divisi::create(['nama_divisi' => 'Fotografi']);
        $videografi = Divisi::create(['nama_divisi' => 'Videografi']);
        $this->anggota($fotografi, 'PCV-001');
        $this->anggota($fotografi, 'PCV-002');
        $this->anggota($videografi, 'PCV-003');

        $this->actingAsAdmin()
            ->get(route('divisi.index'))
            ->assertOk()
            ->assertSee('Data Divisi')
            ->assertSee('Fotografi')
            ->assertSee('Videografi')
            ->assertDontSee('Kode Divisi')
            ->assertViewHas('divisis', function ($divisis) use ($fotografi, $videografi) {
                return $divisis->firstWhere('id', $fotografi->id)->anggotas_count === 2
                    && $divisis->firstWhere('id', $videografi->id)->anggotas_count === 1;
            });
    }

    public function test_create_page_loads(): void
    {
        $this->actingAsAdmin()
            ->get(route('divisi.create'))
            ->assertOk()
            ->assertSee('Tambah Divisi')
            ->assertSee('Nama Divisi')
            ->assertDontSee('Kode Divisi');
    }

    public function test_store_creates_division(): void
    {
        $this->actingAsAdmin()
            ->post(route('divisi.store'), [
                'nama_divisi' => 'Desain Grafis',
            ])
            ->assertRedirect(route('divisi.index'))
            ->assertSessionHas('success', 'Divisi berhasil ditambahkan.');

        $this->assertDatabaseHas('divisis', [
            'nama_divisi' => 'Desain Grafis',
        ]);
    }

    public function test_store_requires_nama_divisi(): void
    {
        $this->from(route('divisi.create'))
            ->actingAsAdmin()
            ->post(route('divisi.store'), ['nama_divisi' => ''])
            ->assertRedirect(route('divisi.create'))
            ->assertSessionHasErrors(['nama_divisi' => 'Nama divisi wajib diisi.']);

        $this->assertDatabaseCount('divisis', 0);
    }

    public function test_store_rejects_duplicate_nama_divisi(): void
    {
        Divisi::create(['nama_divisi' => 'Fotografi']);

        $this->from(route('divisi.create'))
            ->actingAsAdmin()
            ->post(route('divisi.store'), ['nama_divisi' => 'Fotografi'])
            ->assertRedirect(route('divisi.create'))
            ->assertSessionHasErrors(['nama_divisi' => 'Nama divisi sudah digunakan.']);

        $this->assertDatabaseCount('divisis', 1);
    }

    public function test_update_ignores_its_own_name_but_rejects_another_division(): void
    {
        $fotografi = Divisi::create(['nama_divisi' => 'Fotografi']);
        $videografi = Divisi::create(['nama_divisi' => 'Videografi']);

        $this->actingAsAdmin()
            ->put(route('divisi.update', $fotografi), ['nama_divisi' => 'Fotografi'])
            ->assertRedirect(route('divisi.index'))
            ->assertSessionHasNoErrors();

        $this->from(route('divisi.edit', $videografi))
            ->actingAsAdmin()
            ->put(route('divisi.update', $videografi), ['nama_divisi' => 'Fotografi'])
            ->assertRedirect(route('divisi.edit', $videografi))
            ->assertSessionHasErrors(['nama_divisi' => 'Nama divisi sudah digunakan.']);
    }

    public function test_edit_page_loads(): void
    {
        $divisi = Divisi::create(['nama_divisi' => 'Fotografi']);

        $this->actingAsAdmin()
            ->get(route('divisi.edit', $divisi))
            ->assertOk()
            ->assertSee('Edit Divisi')
            ->assertSee('Fotografi')
            ->assertDontSee('Kode Divisi');
    }

    public function test_update_changes_division_name(): void
    {
        $divisi = Divisi::create(['nama_divisi' => 'Fotografi']);

        $this->actingAsAdmin()
            ->put(route('divisi.update', $divisi), [
                'nama_divisi' => 'Fotografi & Video',
            ])
            ->assertRedirect(route('divisi.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Divisi berhasil diperbarui.');

        $this->assertDatabaseHas('divisis', [
            'id' => $divisi->id,
            'nama_divisi' => 'Fotografi & Video',
        ]);
    }

    public function test_destroy_deletes_division(): void
    {
        $divisi = Divisi::create(['nama_divisi' => 'Humas']);

        $this->actingAsAdmin()
            ->delete(route('divisi.destroy', $divisi))
            ->assertRedirect(route('divisi.index'))
            ->assertSessionHas('success', 'Divisi berhasil dihapus.');

        $this->assertModelMissing($divisi);
    }

    public function test_guests_cannot_manage_divisions(): void
    {
        $this->get(route('divisi.index'))->assertRedirect(route('login'));
    }
}
