<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // jenis notifikasi: saran, pengumuman, galeri, anak, event, dll
            $table->string('type')->index();

            // judul singkat notif (mis: "Saran baru", "Pengumuman dipublish", dll)
            $table->string('title');

            // isi pesan utama
            $table->text('message');

            // link jika admin klik notifikasi (opsional)
            $table->string('url')->nullable();

            // sudah dibaca belum
            $table->boolean('is_read')->default(false);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};
