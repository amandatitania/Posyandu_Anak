<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('imunisasis', function (Blueprint $table) {
            $table->id();

            // 🔗 Relasi ke tabel anak & master imunisasi
            $table->foreignId('anak_id')->constrained('anaks')->onDelete('cascade');
            $table->foreignId('data_imunisasi_id')->constrained('data_imunisasis')->onDelete('cascade');

            // 📅 Data pelaksanaan imunisasi
            $table->date('tanggal')->nullable();                         // tanggal imunisasi dilakukan
            $table->string('petugas', 100)->nullable();                   // nama bidan/kader
            $table->enum('status', ['berhasil', 'tertunda', 'gagal'])->default('berhasil');
            $table->text('keterangan')->nullable();                       // catatan tambahan (misal anak demam, ditunda, dll)

            // 📷 Bukti foto opsional
            $table->string('foto_bukti')->nullable();

            // 🕒 Timestamp standar Laravel
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('imunisasis');
    }
};
