<?php

namespace Database\Seeders;

use App\Models\Divisi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pcv.com'],
            ['name' => 'Admin PCV', 'password' => Hash::make('password123'), 'role' => 'admin'],
        );

        $divisis = [
            ['nama_divisi' => 'Digital'],
            ['nama_divisi' => 'Talent'],
            ['nama_divisi' => 'Director'],
            ['nama_divisi' => 'Berita'],
        ];

        foreach ($divisis as $divisi) {
            Divisi::updateOrCreate(['nama_divisi' => $divisi['nama_divisi']], $divisi);
        }
    }
}
