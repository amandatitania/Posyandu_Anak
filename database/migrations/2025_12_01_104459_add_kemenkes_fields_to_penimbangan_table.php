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
        Schema::table('penimbangans', function (Blueprint $table) {

            // ===============================
            // WHO Z-SCORE (RESMI WHO)
            // ===============================
            $table->decimal('z_bb_u', 5, 2)->nullable()->after('lingkar_kepala'); // BB/U
            $table->decimal('z_tb_u', 5, 2)->nullable(); // TB/U
            $table->decimal('z_bb_tb', 5, 2)->nullable(); // BB/TB

            // ===============================
            // WHO CATEGORY KEMENKES
            // ===============================
            $table->string('bb_u')->nullable();   // Berat menurut umur
            $table->string('tb_u')->nullable();   // Tinggi menurut umur
            $table->string('bb_tb')->nullable();  // Berat menurut tinggi

            // ===============================
            // SDIDTK – PERKEMBANGAN ANAK
            // ===============================
            $table->string('motorik_kasar')->nullable();
            $table->string('motorik_halus')->nullable();
            $table->string('bahasa')->nullable();
            $table->string('sosial')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penimbangans', function (Blueprint $table) {
            $table->dropColumn([
                'z_bb_u',
                'z_tb_u',
                'z_bb_tb',
                'bb_u',
                'tb_u',
                'bb_tb',
                'motorik_kasar',
                'motorik_halus',
                'bahasa',
                'sosial',
            ]);
        });
    }
};
