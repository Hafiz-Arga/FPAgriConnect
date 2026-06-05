<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pengirim_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('penerima_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('pesan');

            $table->boolean('is_read')->default(false);

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};