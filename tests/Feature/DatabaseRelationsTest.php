<?php

namespace Tests\Feature;

use App\Models\Divisi;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_form_creates_a_user_with_a_role(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $divisi = Divisi::create(['nama_divisi' => 'Fotografi']);

        $this->actingAs(User::factory()->create())
            ->post(route('anggota.store'), [
                'divisi_id' => $divisi->id,
                'name' => 'Budi Santoso',
                'email' => 'budi@example.test',
                'password' => 'password-kuat',
                'password_confirmation' => 'password-kuat',
                'role' => 'anggota',
                'jenis_kelamin' => 'L',
                'no_wa' => '081200000000',
                'status' => 'aktif',
                'foto_wajah' => \Illuminate\Http\UploadedFile::fake()->image('wajah.jpg'),
            ])
            ->assertRedirect(route('anggota.index'));

        $user = User::where('email', 'budi@example.test')->firstOrFail();

        $this->assertSame('anggota', $user->role);
        $this->assertSame('Budi Santoso', $user->name);
        $this->assertTrue(Hash::check('password-kuat', $user->password));
        $this->assertNotNull($user->nomor_anggota);
        $this->assertFalse(Schema::hasTable('anggotas'));
        foreach (['kegiatans_users', 'kegiatan_user', 'anggota_kegiatan'] as $table) {
            $this->assertFalse(Schema::hasTable($table));
        }
    }

    public function test_schedule_creator_comes_from_authenticated_user_not_request_input(): void
    {
        $admin = User::factory()->create();
        $otherAdmin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('kegiatan.store'), [
                'nama_kegiatan' => 'Workshop Fotografi',
                'lokasi' => 'Studio PCV',
                'tanggal' => '2026-12-10',
                'jam_buka_absen' => '08:00',
                'batas_terlambat' => '08:15',
                'jam_tutup_absen' => '10:00',
                'created_by' => $otherAdmin->id,
            ])
            ->assertRedirect(route('kegiatan.index'));

        $kegiatan = Kegiatan::firstOrFail();

        $this->assertDatabaseHas('kegiatans', ['id' => $kegiatan->id, 'created_by' => $admin->id]);
        $this->assertTrue($kegiatan->creator->is($admin));
        $this->assertTrue($admin->createdKegiatans->contains($kegiatan));
        $this->actingAs($admin)
            ->get(route('kegiatan.index'))
            ->assertOk()
            ->assertSee('Admin pembuat: ' . $admin->name);
    }

    public function test_non_admin_accounts_cannot_access_admin_routes(): void
    {
        $anggota = User::factory()->create(['role' => 'anggota']);

        $this->actingAs($anggota)
            ->get(route('dashboard'))
            ->assertForbidden();

        $this->post(route('logout'))
            ->assertRedirect(route('login'));
    }
}
