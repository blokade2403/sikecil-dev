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
        Schema::table('accident_reports', function (Blueprint $table) {

            // Tambahan / penyesuaian field
            $table->char('reported_by', 36)->nullable()->after('unit_id');

            // Hapus kolom lama jika ada
            if (Schema::hasColumn('accident_reports', 'nama_korban')) {
                $table->dropColumn('nama_korban');
            }

            if (Schema::hasColumn('accident_reports', 'jumlah_korban')) {
                $table->dropColumn('jumlah_korban');
            }

            // Foreign key
            $table->foreign('unit_id')
                ->references('id')->on('units')
                ->onDelete('set null');

            $table->foreign('reported_by')
                ->references('id')->on('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accident_reports', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropForeign(['reported_by']);
            $table->dropColumn(['unit_id', 'reported_by']);
        });
    }
};
