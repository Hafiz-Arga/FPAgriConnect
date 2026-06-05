<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pembeli_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->decimal('total_harga',15,2);

            $table->enum(
                'status',
                [
                    'Menunggu',
                    'Diproses',
                    'Selesai',
                    'Dibatalkan'
                ]
            )->default('Menunggu');

            $table->timestamp('created_at')
                  ->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};