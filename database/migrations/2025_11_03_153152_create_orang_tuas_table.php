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
        Schema::create('orang_tuas', function (Blueprint $table) {
            $table->id();

            // Data Keluarga
            $table->string('no_kk')->unique();

            // Data Ibu
            $table->string('nik_ibu')->unique();
            $table->string('nama_ibu');
            $table->string('golongan_darah_ibu')->nullable();
            $table->string('tempat_lahir_ibu')->nullable();
            $table->date('tanggal_lahir_ibu')->nullable();

            // Data Ayah
            $table->string('nik_ayah')->unique();
            $table->string('nama_ayah');

            // Kontak & Alamat
            $table->text('alamat');
            $table->string('no_telp')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orang_tuas');
    }
};
