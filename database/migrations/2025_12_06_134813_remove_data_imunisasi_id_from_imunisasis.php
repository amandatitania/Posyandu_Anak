<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('imunisasis', function (Blueprint $table) {

            // Hapus foreign key kalau ada
            if (Schema::hasColumn('imunisasis', 'data_imunisasi_id')) {
                $table->dropForeign(['data_imunisasi_id']);
                $table->dropColumn('data_imunisasi_id');
            }

        });
    }

    public function down(): void
    {
        Schema::table('imunisasis', function (Blueprint $table) {
            $table->unsignedBigInteger('data_imunisasi_id')->nullable();
        });
    }
};
