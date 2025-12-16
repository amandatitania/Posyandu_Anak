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
        Schema::create('sarans', function (Blueprint $table) {
            $table->id();

            // User yang mengirim saran (boleh null kalau mau izinkan anonim)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Nama pengirim (opsional, kalau mau bisa isi nama manual)
            $table->string('nama')->nullable();

            // Isi saran / kritik / masukan
            $table->text('isi');

            // Status tindak lanjut saran: contoh 'baru', 'diproses', 'selesai'
            $table->string('status')->default('baru');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sarans');
    }
};
