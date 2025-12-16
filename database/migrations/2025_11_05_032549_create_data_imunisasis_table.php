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
        Schema::create('data_imunisasis', function (Blueprint $table) {
            $table->id();

            // Informasi dasar imunisasi
            $table->string('kode_imunisasi', 20)->unique(); // contoh: BCG, HB-0, POLIO-1, DPT-3
            $table->string('nama_imunisasi', 100);          // contoh: Hepatitis B, DPT-HB-Hib, MR
            $table->string('jenis_vaksin', 100)->nullable(); // Hidup / Inaktif / Kombinasi
            $table->string('dosis', 50)->nullable();         // 0, 1, 2, 3, Booster
            $table->string('usia_anjuran', 50)->nullable();  // 0 bulan, 2 bulan, 9 bulan, dll
            $table->boolean('wajib')->default(true);         // imunisasi wajib atau tidak
            $table->string('interval_pemberian', 100)->nullable(); // contoh: “4 minggu setelah DPT-1”
            $table->text('deskripsi')->nullable();           // manfaat, catatan, atau penjelasan tambahan

            // Informasi administratif
            $table->string('sumber_program', 100)->nullable(); // contoh: Program Pemerintah, Mandiri, Booster
            $table->string('catatan_khusus', 150)->nullable(); // contoh: “Tidak diberikan jika anak demam tinggi”

            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_imunisasis');
    }
};
