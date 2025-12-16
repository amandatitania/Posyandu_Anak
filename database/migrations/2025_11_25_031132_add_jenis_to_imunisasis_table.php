<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('imunisasis', function (Blueprint $table) {

            // Tambah kolom jenis kalau belum ada
            if (!Schema::hasColumn('imunisasis', 'jenis')) {
                $table->string('jenis', 100)->nullable()->after('tanggal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('imunisasis', function (Blueprint $table) {
            if (Schema::hasColumn('imunisasis', 'jenis')) {
                $table->dropColumn('jenis');
            }
        });
    }
};
