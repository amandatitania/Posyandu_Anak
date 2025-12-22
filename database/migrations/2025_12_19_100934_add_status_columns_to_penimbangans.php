<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penimbangans', function (Blueprint $table) {

            if (!Schema::hasColumn('penimbangans', 'bb_u')) {
                $table->string('bb_u', 50)->nullable()->after('status_gizi');
            }

            if (!Schema::hasColumn('penimbangans', 'tb_u')) {
                $table->string('tb_u', 50)->nullable()->after('bb_u');
            }

            if (!Schema::hasColumn('penimbangans', 'bb_tb')) {
                $table->string('bb_tb', 50)->nullable()->after('tb_u');
            }

            if (!Schema::hasColumn('penimbangans', 'z_bb_u')) {
                $table->decimal('z_bb_u', 5, 2)->nullable()->after('bb_tb');
            }

            if (!Schema::hasColumn('penimbangans', 'z_tb_u')) {
                $table->decimal('z_tb_u', 5, 2)->nullable()->after('z_bb_u');
            }

            if (!Schema::hasColumn('penimbangans', 'z_bb_tb')) {
                $table->decimal('z_bb_tb', 5, 2)->nullable()->after('z_tb_u');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penimbangans', function (Blueprint $table) {
            foreach ([
                'bb_u', 'tb_u', 'bb_tb',
                'z_bb_u', 'z_tb_u', 'z_bb_tb'
            ] as $column) {
                if (Schema::hasColumn('penimbangans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
