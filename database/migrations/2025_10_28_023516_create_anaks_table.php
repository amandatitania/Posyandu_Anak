<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anaks', function (Blueprint $table) {
            $table->id();

            // Relasi ke user (orang tua)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('cascade');

            // Identitas anak
            $table->string('nik', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir');

            // Atribut demografis
            $table->string('umur', 30)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->unsignedTinyInteger('anak_ke')->nullable();

            // Orang tua
            $table->string('nama_ibu', 100);
            $table->string('nama_ayah', 100);

            $table->timestamps();

            $table->index('nama_lengkap');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anaks');
    }
};
