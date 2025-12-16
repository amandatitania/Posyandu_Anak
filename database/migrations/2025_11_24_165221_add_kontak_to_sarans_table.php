<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sarans', function (Blueprint $table) {
            // Tambah kolom kontak kalau belum ada
            if (! Schema::hasColumn('sarans', 'kontak')) {
                $table->string('kontak', 100)
                    ->nullable()
                    ->after('nama');
            }

            // Tambah kolom is_public kalau belum ada
            if (! Schema::hasColumn('sarans', 'is_public')) {
                $table->boolean('is_public')
                    ->default(false)
                    ->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sarans', function (Blueprint $table) {
            if (Schema::hasColumn('sarans', 'kontak')) {
                $table->dropColumn('kontak');
            }

            if (Schema::hasColumn('sarans', 'is_public')) {
                $table->dropColumn('is_public');
            }
        });
    }
};
