<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lahan', function (Blueprint $table) {

            $table->id();

            $table->foreignId('petani_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('komoditas', 50);

            $table->string('luas_lahan', 50);

            $table->date('estimasi_panen');

            $table->text('deskripsi')->nullable();

            $table->text('alamat_lahan')->nullable();

            $table->string('latitude', 50)->nullable();

            $table->string('longitude', 50)->nullable();

            $table->string('link_gmaps')->nullable();

            $table->decimal('harga_min', 15, 2)->nullable();

            $table->decimal('harga_max', 15, 2)->nullable();

            $table->boolean('bisa_nego')->default(true);

            $table->string('foto_lahan')->nullable();

            $table->enum('status_listing', [
                'Buka',
                'Tutup'
            ])->default('Buka');

            $table->timestamp('created_at')->useCurrent();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lahan');
    }
};