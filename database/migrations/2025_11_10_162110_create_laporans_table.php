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
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();

            // Informasi laporan umum
            $table->string('judul'); // Judul laporan
            $table->string('kategori')->nullable(); // Penimbangan / Imunisasi / Event / dll
            $table->text('ringkasan')->nullable(); // Ringkasan isi laporan

            // Periode laporan
            $table->date('periode_mulai')->nullable();
            $table->date('periode_selesai')->nullable();

            // File lampiran (jika laporan manual)
            $table->string('file_path')->nullable(); // Lokasi file di storage
            $table->string('file_ext', 10)->nullable(); // Ekstensi file (pdf, docx, dll)
            $table->unsignedBigInteger('file_size')->nullable(); // Ukuran file dalam byte

            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            // Soft delete agar laporan bisa dipulihkan jika dihapus
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
