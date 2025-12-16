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
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();

            // Judul pengumuman
            $table->string('judul');

            // Isi / konten pengumuman
            $table->text('isi');

            // Tanggal pengumuman dipublikasikan (opsional)
            $table->date('tanggal_publikasi')->nullable();

            // Status tayang (publish / draft)
            $table->boolean('is_published')->default(true);

            // Admin yang membuat pengumuman (opsional)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
