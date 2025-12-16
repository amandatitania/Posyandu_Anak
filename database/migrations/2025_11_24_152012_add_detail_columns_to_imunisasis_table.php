<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('imunisasis', function (Blueprint $table) {
            // relasi ke tabel data_imunisasis
            if (!Schema::hasColumn('imunisasis', 'data_imunisasi_id')) {
                $table->foreignId('data_imunisasi_id')
                    ->after('anak_id')
                    ->constrained('data_imunisasis')
                    ->onDelete('cascade');
            }

            // petugas imunisasi
            if (!Schema::hasColumn('imunisasis', 'petugas')) {
                $table->string('petugas', 100)
                      ->nullable()
                      ->after('tanggal');
            }

            // status imunisasi (diberikan / ditunda / batal, dll)
            if (!Schema::hasColumn('imunisasis', 'status')) {
                $table->string('status', 30)
                      ->default('diberikan')
                      ->after('petugas');
            }

            // foto bukti imunisasi
            if (!Schema::hasColumn('imunisasis', 'foto_bukti')) {
                $table->string('foto_bukti')
                      ->nullable()
                      ->after('keterangan');
            }

            // kalau kolom 'jenis' sudah tidak dipakai karena diganti data_imunisasi_id,
            // bisa di-drop supaya tidak mengganggu
            if (Schema::hasColumn('imunisasis', 'jenis')) {
                $table->dropColumn('jenis');
            }
        });
    }

    public function down(): void
    {
        Schema::table('imunisasis', function (Blueprint $table) {
            if (Schema::hasColumn('imunisasis', 'data_imunisasi_id')) {
                $table->dropForeign(['data_imunisasi_id']);
                $table->dropColumn('data_imunisasi_id');
            }

            if (Schema::hasColumn('imunisasis', 'petugas')) {
                $table->dropColumn('petugas');
            }

            if (Schema::hasColumn('imunisasis', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('imunisasis', 'foto_bukti')) {
                $table->dropColumn('foto_bukti');
            }

            // kembalikan kolom 'jenis' kalau di-rollback
            if (!Schema::hasColumn('imunisasis', 'jenis')) {
                $table->string('jenis', 100)->nullable();
            }
        });
    }
};
