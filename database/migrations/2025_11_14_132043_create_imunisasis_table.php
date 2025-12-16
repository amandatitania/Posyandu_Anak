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
        Schema::table('imunisasis', function (Blueprint $table) {

            // Kolom anak_id (FK ke tabel anaks)
            if (!Schema::hasColumn('imunisasis', 'anak_id')) {
                $table->foreignId('anak_id')
                    ->constrained('anaks')
                    ->onDelete('cascade')
                    ->after('id');
            }

            // Kolom tanggal imunisasi
            if (!Schema::hasColumn('imunisasis', 'tanggal')) {
                $table->date('tanggal')->after('anak_id');
            }

            // Kolom jenis imunisasi (misal: DPT, Polio, BCG, dll)
            if (!Schema::hasColumn('imunisasis', 'jenis')) {
                $table->string('jenis', 100)->after('tanggal');
            }

            // Catatan tambahan opsional
            if (!Schema::hasColumn('imunisasis', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('jenis');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('imunisasis', function (Blueprint $table) {

            if (Schema::hasColumn('imunisasis', 'anak_id')) {
                $table->dropForeign(['anak_id']);
                $table->dropColumn('anak_id');
            }

            if (Schema::hasColumn('imunisasis', 'tanggal')) {
                $table->dropColumn('tanggal');
            }

            if (Schema::hasColumn('imunisasis', 'jenis')) {
                $table->dropColumn('jenis');
            }

            if (Schema::hasColumn('imunisasis', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
        });
    }
};
