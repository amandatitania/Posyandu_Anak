<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penimbangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anak_id')->constrained('anaks')->cascadeOnDelete();

            $table->date('tanggal');                         // Tanggal pemeriksaan
            $table->unsignedInteger('usia_bulan')->nullable(); // dihitung otomatis (opsional disimpan)

            $table->decimal('berat_badan', 5, 2)->nullable(); // kg
            $table->decimal('tinggi_badan', 5, 2)->nullable(); // cm
            $table->decimal('lingkar_kepala', 5, 2)->nullable(); // cm
            $table->decimal('lila', 5, 2)->nullable(); // Lingkar Lengan Atas (cm)
            $table->decimal('suhu_tubuh', 4, 1)->nullable(); // °C

            $table->string('status_gizi')->nullable(); // contoh: Stunting, Baik, Kurang, Buruk
            $table->string('petugas')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index(['tanggal']);
            $table->index(['status_gizi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penimbangan');
    }
};
