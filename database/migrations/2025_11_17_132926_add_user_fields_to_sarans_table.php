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
        Schema::table('sarans', function (Blueprint $table) {
            // Tambah kolom user_id (relasi ke users), kalau belum ada
            if (!Schema::hasColumn('sarans', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete()
                    ->after('id');
            }

            // Tambah kolom nama, kalau belum ada
            if (!Schema::hasColumn('sarans', 'nama')) {
                $table->string('nama')
                    ->nullable()
                    ->after('user_id');
            }

            // Tambah kolom isi, kalau belum ada
            if (!Schema::hasColumn('sarans', 'isi')) {
                $table->text('isi')
                    ->after('nama');
            }

            // Tambah kolom status, kalau belum ada
            if (!Schema::hasColumn('sarans', 'status')) {
                $table->string('status')
                    ->default('baru')
                    ->after('isi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sarans', function (Blueprint $table) {
            if (Schema::hasColumn('sarans', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('sarans', 'isi')) {
                $table->dropColumn('isi');
            }
            if (Schema::hasColumn('sarans', 'nama')) {
                $table->dropColumn('nama');
            }
            if (Schema::hasColumn('sarans', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
