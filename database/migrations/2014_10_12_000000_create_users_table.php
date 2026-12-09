<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'anggota'])->default('anggota');
            $table->foreignId('divisi_id')->nullable()->constrained('divisis')->cascadeOnDelete();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('nomor_anggota')->nullable()->unique();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('no_wa')->nullable();
            $table->string('qr_token')->nullable()->unique();
            $table->string('foto_wajah')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->nullable()->default('aktif');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
