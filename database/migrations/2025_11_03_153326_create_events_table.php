<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'nama_kegiatan'))    $table->string('nama_kegiatan')->after('id');
            if (!Schema::hasColumn('events', 'deskripsi'))        $table->text('deskripsi')->nullable()->after('nama_kegiatan');
            if (!Schema::hasColumn('events', 'tanggal'))          $table->date('tanggal')->after('deskripsi');
            if (!Schema::hasColumn('events', 'waktu_mulai'))      $table->time('waktu_mulai')->nullable()->after('tanggal');
            if (!Schema::hasColumn('events', 'waktu_selesai'))    $table->time('waktu_selesai')->nullable()->after('waktu_mulai');
            if (!Schema::hasColumn('events', 'lokasi'))           $table->string('lokasi')->nullable()->after('waktu_selesai');
            if (!Schema::hasColumn('events', 'kategori'))         $table->string('kategori')->nullable()->after('lokasi'); // contoh: "Kelas", "Imunisasi", dsb.
            if (!Schema::hasColumn('events', 'sasaran'))          $table->string('sasaran')->nullable()->after('kategori'); // contoh: "Balita/Ortu"
            if (!Schema::hasColumn('events', 'kapasitas'))        $table->unsignedInteger('kapasitas')->nullable()->after('sasaran');
            if (!Schema::hasColumn('events', 'butuh_pendaftaran'))$table->boolean('butuh_pendaftaran')->default(false)->after('kapasitas');
            if (!Schema::hasColumn('events', 'status'))           $table->enum('status', ['planned','ongoing','done','cancelled'])->default('planned')->after('butuh_pendaftaran');
            if (!Schema::hasColumn('events', 'reminder_at'))      $table->dateTime('reminder_at')->nullable()->after('status');
            if (!Schema::hasColumn('events', 'foto'))        $table->string('foto')->nullable()->after('reminder_at');
            if (!Schema::hasColumn('events', 'created_by'))       $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->after('foto');

            // kalau kamu sudah pakai SoftDeletes di model:
            if (!Schema::hasColumn('events', 'deleted_at'))       $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Hapus kolom jika perlu rollback
            foreach ([
                'nama_kegiatan','deskripsi','tanggal','waktu_mulai','waktu_selesai','lokasi',
                'kategori','sasaran','kapasitas','butuh_pendaftaran','status','reminder_at',
                'foto','created_by','deleted_at'
            ] as $col) {
                if (Schema::hasColumn('events', $col)) {
                    if ($col === 'created_by') {
                        $table->dropConstrainedForeignId('created_by');
                    } elseif ($col === 'deleted_at') {
                        $table->dropSoftDeletes();
                    } else {
                        $table->dropColumn($col);
                    }
                }
            }
        });
    }
};
