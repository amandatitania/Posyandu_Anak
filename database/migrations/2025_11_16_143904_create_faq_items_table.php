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
        Schema::create('faq_items', function (Blueprint $table) {
            $table->id();

            // Pertanyaan FAQ
            $table->string('pertanyaan');

            // Jawaban / penjelasan FAQ
            $table->text('jawaban');

            // Urutan tampilan (semakin kecil, tampil lebih atas)
            $table->unsignedInteger('urutan')->default(0);

            // Status aktif/tidak (bisa nonaktif tanpa menghapus)
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faq_items');
    }
};
