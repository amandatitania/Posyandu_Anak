<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perkembangans', function (Blueprint $table) {
            if (!Schema::hasColumn('perkembangans', 'anak_id')) {
                $table->foreignId('anak_id')
                    ->after('id')
                    ->constrained('anaks')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('perkembangans', function (Blueprint $table) {
            if (Schema::hasColumn('perkembangans', 'anak_id')) {
                $table->dropForeign(['anak_id']);
                $table->dropColumn('anak_id');
            }
        });
    }
};
