<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->string('nama_kegiatan');
            $table->text('deskripsi')->nullable();

            $table->date('tanggal');
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();

            $table->string('lokasi')->nullable();
            $table->string('kategori')->nullable();
            $table->string('sasaran')->nullable();

            $table->unsignedInteger('kapasitas')->nullable();
            $table->boolean('butuh_pendaftaran')->default(false);

            $table->enum('status', ['planned','ongoing','done','cancelled'])
                ->default('planned');

            $table->dateTime('reminder_at')->nullable();

            $table->string('foto')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
