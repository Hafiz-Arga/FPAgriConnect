<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('minat_lahan', function (Blueprint $table) {

            $table->id();

            $table->foreignId('lahan_id')
                ->constrained('lahan')
                ->cascadeOnDelete();

            $table->foreignId('pembeli_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('pesan_singkat')->nullable();

            $table->enum('status_peminat', [
                'Menunggu',
                'Dipilih',
                'Dikonfirmasi',
                'Ditolak'
            ])->default('Menunggu');

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('minat_lahan');
    }
};