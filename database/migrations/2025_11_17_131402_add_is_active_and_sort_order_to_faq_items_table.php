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
        Schema::table('faq_items', function (Blueprint $table) {
            // Tambah kolom pertanyaan (kalau belum ada)
            if (!Schema::hasColumn('faq_items', 'pertanyaan')) {
                $table->string('pertanyaan')
                    ->after('id');
            }

            // Tambah kolom jawaban (kalau belum ada)
            if (!Schema::hasColumn('faq_items', 'jawaban')) {
                $table->text('jawaban')
                    ->after('pertanyaan');
            }

            // Tambah kolom is_active (kalau belum ada)
            if (!Schema::hasColumn('faq_items', 'is_active')) {
                $table->boolean('is_active')
                    ->default(true)
                    ->after('jawaban');
            }

            // Tambah kolom sort_order (kalau belum ada)
            if (!Schema::hasColumn('faq_items', 'sort_order')) {
                $table->unsignedInteger('sort_order')
                    ->default(0)
                    ->after('is_active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('faq_items', function (Blueprint $table) {
            if (Schema::hasColumn('faq_items', 'sort_order')) {
                $table->dropColumn('sort_order');
            }

            if (Schema::hasColumn('faq_items', 'is_active')) {
                $table->dropColumn('is_active');
            }

            if (Schema::hasColumn('faq_items', 'jawaban')) {
                $table->dropColumn('jawaban');
            }

            if (Schema::hasColumn('faq_items', 'pertanyaan')) {
                $table->dropColumn('pertanyaan');
            }
        });
    }
};
