<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {

    $table->id();

    $table->foreignId('petani_id')
        ->constrained('users')
        ->cascadeOnDelete();

    $table->string('nama_produk', 100);

    $table->string('kategori', 50)->nullable();

    $table->decimal('harga', 15, 2);

    $table->integer('stok');

    $table->string('satuan', 20)->default('Kg');

    $table->string('foto_produk')->nullable();

    $table->text('deskripsi')->nullable();

    $table->timestamp('created_at')->useCurrent();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};