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
        Schema::create('employee_medical_checks', function (Blueprint $table) {
            $table->char('id', 36)->primary();

            $table->char('employee_id', 36);

            $table->date('tanggal_pemeriksaan');

            $table->enum('jenis_pemeriksaan', [
                'MCU Awal',
                'MCU Berkala',
                'MCU Khusus',
                'Vaksinasi',
                'Screening'
            ]);

            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('tekanan_darah_sistolik', 5, 2)->nullable();
            $table->decimal('tekanan_darah_diastolik', 5, 2)->nullable();

            $table->decimal('gula_darah', 5, 2)->nullable();
            $table->decimal('kolesterol', 5, 2)->nullable();
            $table->decimal('asam_urat', 5, 2)->nullable();

            $table->text('hasil_pemeriksaan')->nullable();

            $table->enum('status_kesehatan', [
                'Fit',
                'Fit Dengan Catatan',
                'Tidak Fit'
            ]);

            $table->text('rekomendasi')->nullable();

            $table->char('dokter_pemeriksa', 36)->nullable();

            $table->timestamps();

            $table->foreign('employee_id')
                ->references('id')
                ->on('employees')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_medical_checks');
    }
};
