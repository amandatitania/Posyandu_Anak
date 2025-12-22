<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('perkembangans', function (Blueprint $table) {
            $table->string('motorik_kasar', 50)->nullable()->after('tanggal');
            $table->string('motorik_halus', 50)->nullable()->after('motorik_kasar');
            $table->string('bahasa', 50)->nullable()->after('motorik_halus');
            $table->string('sosial', 50)->nullable()->after('bahasa');
            $table->text('catatan')->nullable()->after('sosial');
        });
    }

    public function down(): void
    {
        Schema::table('perkembangans', function (Blueprint $table) {
            $table->dropColumn([
                'motorik_kasar',
                'motorik_halus',
                'bahasa',
                'sosial',
                'catatan',
            ]);
        });
    }
};
