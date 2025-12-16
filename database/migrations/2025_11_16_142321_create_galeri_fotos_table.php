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
        Schema::create('galeri_fotos', function (Blueprint $table) {
            $table->id();

            // Judul foto / kegiatan
            $table->string('judul');

            // Deskripsi singkat (opsional)
            $table->text('deskripsi')->nullable();

            // Path file foto di storage/public atau folder lain
            // contoh: 'galeri/posyandu-jan-2025.jpg'
            $table->string('path_foto');

            // Tanggal kegiatan / foto diambil (opsional)
            $table->date('tanggal')->nullable();

            // Status publish: apakah ditampilkan ke warga?
            $table->boolean('is_published')->default(true);

            // (Opsional) admin yang mengunggah foto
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
        Schema::dropIfExists('galeri_fotos');
    }
};
