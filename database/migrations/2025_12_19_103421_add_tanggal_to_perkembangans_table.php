<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perkembangans', function (Blueprint $table) {
            if (!Schema::hasColumn('perkembangans', 'tanggal')) {
                $table->date('tanggal')->after('anak_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('perkembangans', function (Blueprint $table) {
            if (Schema::hasColumn('perkembangans', 'tanggal')) {
                $table->dropColumn('tanggal');
            }
        });
    }
};
