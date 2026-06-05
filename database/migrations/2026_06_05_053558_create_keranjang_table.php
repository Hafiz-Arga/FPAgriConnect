<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pembeli_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('produk_id')
                  ->constrained('produk')
                  ->cascadeOnDelete();

            $table->integer('jumlah');

            $table->timestamp('created_at')
                  ->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang');
    }
};