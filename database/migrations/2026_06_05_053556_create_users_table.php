<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            $table->id();

            $table->string('nama_lengkap', 100);

            $table->string('email', 100)->unique();

            $table->string('password', 255);

            $table->enum('role', [
                'Petani',
                'Pembeli',
                'Admin'
            ]);

            $table->string('foto_profil', 255)
                  ->nullable();

            $table->text('alamat_pengiriman')
                  ->nullable();

            $table->enum('status_verifikasi', [
                'Menunggu',
                'Disetujui',
                'Ditolak'
            ])->default('Menunggu');

            $table->timestamp('created_at')
                  ->useCurrent();

            $table->string('remember_token', 255)
                  ->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};