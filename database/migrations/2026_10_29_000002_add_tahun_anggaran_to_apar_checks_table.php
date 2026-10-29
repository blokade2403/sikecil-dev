<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('apar_checks', 'tahun_anggaran')) {
            Schema::table('apar_checks', function (Blueprint $table) {
                $table->unsignedSmallInteger('tahun_anggaran')->nullable()->after('user_id')->index();
            });
        }

        DB::table('apar_checks')
            ->whereNull('tahun_anggaran')
            ->update(['tahun_anggaran' => DB::raw('YEAR(created_at)')]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('apar_checks', 'tahun_anggaran')) {
            Schema::table('apar_checks', function (Blueprint $table) {
                $table->dropIndex(['tahun_anggaran']);
                $table->dropColumn('tahun_anggaran');
            });
        }
    }
};
