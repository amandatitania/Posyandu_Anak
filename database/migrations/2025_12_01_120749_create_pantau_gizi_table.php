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
        Schema::create('pantau_gizi', function (Blueprint $table) {
            $table->id();

            // Relasi ke anak (WAJIB)
            $table->foreignId('anak_id')
                ->constrained('anaks')
                ->cascadeOnDelete();

            // Relasi ke penimbangan (OPTIONAL, kalau mau di-link)
            $table->foreignId('penimbangan_id')
                ->nullable()
                ->constrained('penimbangans')
                ->nullOnDelete();

            // Tanggal & usia pemantauan
            $table->date('tanggal'); // tanggal kunjungan / penimbangan
            $table->unsignedTinyInteger('usia_bulan')
                ->nullable(); // usia dalam bulan (0–59), hasil hitung dari tgl lahir

            // Data antropometri utama
            $table->decimal('bb', 5, 2)->nullable();  // berat badan (kg), contoh: 7.50
            $table->decimal('tb', 5, 2)->nullable();  // tinggi/panjang badan (cm), contoh: 68.5
            $table->decimal('lila', 4, 1)->nullable(); // lingkar lengan atas (cm)
            $table->decimal('lingkar_kepala', 4, 1)->nullable(); // lingkar kepala (cm)

            // Z-score (opsional, kalau nanti mau dipakai)
            $table->decimal('z_bbu', 4, 2)->nullable();  // BB menurut umur
            $table->decimal('z_tbu', 4, 2)->nullable();  // TB menurut umur
            $table->decimal('z_bbtb', 4, 2)->nullable(); // BB menurut TB/PB

            // Status pertumbuhan & gizi (kategori Kemenkes)
            $table->string('status_pertumbuhan', 20)
                ->nullable(); // "Naik" / "Tidak Naik"

            $table->string('status_bbu', 30)
                ->nullable(); // Gizi Buruk / Gizi Kurang / Gizi Baik / Gizi Lebih
            $table->string('status_tbu', 30)
                ->nullable(); // Sangat Pendek / Pendek / Normal / Tinggi
            $table->string('status_bbtb', 30)
                ->nullable(); // Sangat Kurus / Kurus / Normal / Gemuk / Gizi Lebih

            // Faktor risiko & riwayat singkat
            $table->enum('asi_eksklusif', ['Ya', 'Tidak', 'Tidak Diketahui'])
                ->nullable(); // status ASI eksklusif
            $table->boolean('kontak_tb')
                ->nullable(); // kontak dengan penderita TB (true/false/null)

            $table->text('kejadian_sakit')->nullable(); // misal: diare, ISPA, demam
            $table->text('catatan')->nullable();        // catatan tambahan kader/bidan

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pantau_gizi');
    }
};
