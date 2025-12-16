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
        Schema::create('data_penimbangans', function (Blueprint $table) {
            $table->id();

            // Kode unik indikator penimbangan (mis. BBU, TBU, BBTB, IMT)
            $table->string('kode_penimbangan')->unique();

            // Nama lengkap indikator (mis. Berat Badan per Umur)
            $table->string('nama_penimbangan');

            // Kategori pengukuran (Gizi, Pertumbuhan, Perkembangan, dll)
            $table->string('kategori')->nullable();

            // Satuan hasil pengukuran (kg, cm, z-score, dll)
            $table->string('satuan', 20)->nullable();

            // Batas bawah & atas nilai normal (opsional)
            $table->float('batas_normal_min')->nullable();
            $table->float('batas_normal_max')->nullable();

            // Apakah indikator ini wajib diukur setiap posyandu
            $table->boolean('wajib')->default(true);

            // Deskripsi / catatan tambahan
            $table->text('deskripsi')->nullable();

            // User pembuat data master
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_penimbangans');
    }
};
